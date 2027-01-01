<?php
/**
 * @package OurSpace
 * Article presentation helpers backed by the shared Joomla Date boundary.
 */
require_once __DIR__ . '/DateTime.php';

final class OurSpaceArticlePresentation
{
    /**
     * Add stable IDs to H2/H3 headings and return a compact table of contents.
     * Existing author-provided IDs are preserved; generated IDs are unique.
     *
     * @return array{html:string,items:array<int,array{id:string,title:string,level:int}>}
     */
    public static function buildTableOfContents(string $html): array
    {
        $items = [];
        // IDs outside headings share the same document namespace. Reserve them
        // before generating TOC anchors to avoid collisions with body content.
        $withoutHeadings = preg_replace('~<h[23]\\b[^>]*>.*?</h[23]>~isu', ' ', $html);
        $used = [];
        if (is_string($withoutHeadings)
            && preg_match_all("/(?<![A-Za-z0-9_:-])id\\s*=\\s*(?:\"([^\"]*)\"|'([^']*)'|([^\\s\"'=<>\\x60]+))/i", $withoutHeadings, $reservedIds)) {
            foreach ($reservedIds[0] as $index => $reservedMatch) {
                $reservedId = $reservedIds[1][$index] !== '' ? $reservedIds[1][$index] : ($reservedIds[2][$index] !== '' ? $reservedIds[2][$index] : $reservedIds[3][$index]);
                $reservedId = trim(html_entity_decode($reservedId, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if ($reservedId !== '') {
                    $used[$reservedId] = true;
                }
            }
        }
        $updated = preg_replace_callback(
            '~<(h[23])\b([^>]*)>(.*?)</\1>~isu',
            static function (array $match) use (&$items, &$used): string {
                $tag = strtolower($match[1]);
                $attributes = $match[2];
                $inner = $match[3];
                $plain = html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $title = trim((string) preg_replace('/\s+/u', ' ', $plain));
                if ($title === '') {
                    return $match[0];
                }

                $id = '';
                if (preg_match("/(?<![A-Za-z0-9_:-])id\\s*=\\s*(?:\"([^\"]*)\"|'([^']*)'|([^\\s\"'=<>\\x60]+))/i", $attributes, $idMatch)) {
                    $rawId = $idMatch[1] !== '' ? $idMatch[1] : ($idMatch[2] !== '' ? $idMatch[2] : ($idMatch[3] ?? ''));
                    $id = trim(html_entity_decode($rawId, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }
                if ($id === '') {
                    $slug = strtolower(trim((string) preg_replace('/[^\pL\pN]+/u', '-', $title), '-'));
                    $id = $slug !== '' ? $slug : 'section';
                }
                $base = $id;
                $suffix = 2;
                while (isset($used[$id])) {
                    $id = $base . '-' . $suffix++;
                }
                $used[$id] = true;

                if (preg_match('/(?<![A-Za-z0-9_:-])id\s*=/i', $attributes)) {
                    $attributes = preg_replace("/(?<![A-Za-z0-9_:-])id\\s*=\\s*(?:\"[^\"]*\"|'[^']*'|[^\\s\"'=<>\\x60]+)/i", 'id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"', $attributes, 1);
                } else {
                    $attributes .= ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"';
                }

                $items[] = ['id' => $id, 'title' => $title, 'level' => $tag === 'h2' ? 2 : 3];
                return '<' . $tag . $attributes . '>' . $inner . '</' . $tag . '>';
            },
            $html
        );

        return ['html' => is_string($updated) ? $updated : $html, 'items' => $items];
    }

    /**
     * Accept an absolute canonical URL only when it remains on the site's
     * origin and inside its configured installation path. Query strings are
     * preserved for Joomla non-SEF routes; fragments are always discarded.
     */
    public static function safeCanonicalUrl(string $candidate, string $siteRoot): string
    {
        $candidate = trim($candidate);
        if ($candidate === '' || preg_match('/[\x00-\x20\x7F\\\\]/', $candidate)) {
            return '';
        }
        $root = parse_url($siteRoot);
        $parts = parse_url($candidate);
        if (!is_array($root) || !is_array($parts) || empty($root['scheme']) || empty($root['host']) || empty($parts['scheme']) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return '';
        }
        $rootScheme = strtolower($root['scheme']);
        $candidateScheme = strtolower($parts['scheme']);
        $rootPort = (int) ($root['port'] ?? ($rootScheme === 'https' ? 443 : 80));
        $candidatePort = (int) ($parts['port'] ?? ($candidateScheme === 'https' ? 443 : 80));
        $rootPath = rtrim((string) ($root['path'] ?? ''), '/');
        $candidatePath = (string) ($parts['path'] ?? '');
        $unsafePath = false;
        foreach (explode('/', $candidatePath) as $segment) {
            $decoded = $segment;
            for ($pass = 0; $pass < 8; $pass++) {
                $next = rawurldecode($decoded);
                if ($next === $decoded) { break; }
                $decoded = $next;
            }
            if ($decoded === '.' || $decoded === '..' || str_contains($decoded, '/') || str_contains($decoded, '\\') || preg_match('/[\x00-\x1F\x7F]/', $decoded) || preg_match('/%(?:2e|2f|5c|0[0-9a-f]|1[0-9a-f]|7f)/i', $decoded)) {
                $unsafePath = true;
                break;
            }
        }
        if ($unsafePath || !in_array($candidateScheme, ['http', 'https'], true) || $candidateScheme !== $rootScheme || strtolower($parts['host']) !== strtolower($root['host']) || $candidatePort !== $rootPort || ($rootPath !== '' && !($candidatePath === $rootPath || str_starts_with($candidatePath, $rootPath . '/')))) {
            return '';
        }
        $url = $candidateScheme . '://' . $parts['host'];
        if (isset($parts['port'])) {
            $url .= ':' . (int) $parts['port'];
        }
        $url .= $candidatePath;
        if (isset($parts['query']) && $parts['query'] !== '') {
            $url .= '?' . $parts['query'];
        }
        return $url;
    }

    /** Return a valid Joomla SQL datetime or an empty string for presentation. */
    public static function safeDateTime($value): string
    {
        return OurSpaceDateTime::displaySqlDateTime($value);
    }

    public static function readingTime(string $html, int $wordsPerMinute = 220): int
    {
        if ($wordsPerMinute < 100 || $wordsPerMinute > 600) {
            $wordsPerMinute = 220;
        }
        $withoutHidden = preg_replace('~<(script|style|noscript)\b[^>]*>.*?</\1>~isu', ' ', $html);
        $plain = html_entity_decode(strip_tags(is_string($withoutHidden) ? $withoutHidden : $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        preg_match_all('/(?:[\p{Han}\p{Hiragana}\p{Katakana}\p{Hangul}]|[\pL\pN]+(?:[\x{2019}\'][\pL\pN]+)*)/u', $plain, $matches);
        return max(1, (int) ceil(count($matches[0]) / $wordsPerMinute));
    }

    /**
     * Accept a site-relative media path only. Reject schemes, protocol-relative
     * paths, backslashes, control bytes and traversal (including encoded dots).
     * The returned value has no leading slash and can be prefixed with Uri::root().
     */
    public static function safeMediaPath(string $path): string
    {
        $path = trim($path);
        if ($path === '' || preg_match('/[\x00-\x1F\x7F]/', $path) || str_contains($path, '\\') || str_starts_with($path, '//') || preg_match('/^[a-z][a-z0-9+.-]*:/i', $path)) {
            return '';
        }
        $path = ltrim($path, '/');
        if ($path === '') {
            return '';
        }
        foreach (explode('/', $path) as $segment) {
            $decoded = $segment;
            for ($pass = 0; $pass < 8; $pass++) {
                $next = rawurldecode($decoded);
                if ($next === $decoded) {
                    break;
                }
                $decoded = $next;
            }
            if ($decoded === '.' || $decoded === '..' || str_contains($decoded, '/') || str_contains($decoded, '\\') || preg_match('/[\x00-\x1F\x7F]/', $decoded) || preg_match('/%(?:2e|2f|5c|0[0-9a-f]|1[0-9a-f]|7f)/i', $decoded)) {
                return '';
            }
        }
        return $path;
    }

    /** Only absolute HTTP(S) URLs are accepted. */
    public static function safeHttpUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '' || preg_match('/[\x00-\x20\\\\]/', $url) || str_starts_with($url, '//')) {
            return '';
        }
        $parts = parse_url($url);
        if (!is_array($parts) || !isset($parts['scheme'], $parts['host']) || !in_array(strtolower($parts['scheme']), ['http', 'https'], true) || isset($parts['user']) || isset($parts['pass'])) {
            return '';
        }

        $host = (string) $parts['host'];
        $isIpv6 = str_starts_with($host, '[') && str_ends_with($host, ']')
            && filter_var(substr($host, 1, -1), FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false;
        $hostname = rtrim($host, '.');
        $isHostname = $hostname !== '' && strlen($hostname) <= 253
            && (bool) preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)(?:\.(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?))*$/i', $hostname);
        $isIpv4 = filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false;
        if (!$isIpv6 && !$isIpv4 && !$isHostname) {
            return '';
        }
        if (isset($parts['port']) && ((int) $parts['port'] < 1 || (int) $parts['port'] > 65535)) {
            return '';
        }

        return $url;
    }

    public static function excerpt(string $html, int $limit = 300): string
    {
        // Hidden executable, styling and fallback blocks are not article copy.
        // strip_tags() removes their tags but otherwise leaks their contents.
        $withoutHidden = preg_replace('~<(script|style|noscript|template)\\b[^>]*>.*?</\\1>~isu', ' ', $html);
        $plain = html_entity_decode(strip_tags(is_string($withoutHidden) ? $withoutHidden : $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = trim((string) preg_replace('/\s+/u', ' ', $plain));
        if ($limit < 40) {
            $limit = 40;
        }
        if (function_exists('mb_strlen') && mb_strlen($plain, 'UTF-8') > $limit) {
            return rtrim(mb_substr($plain, 0, $limit - 1, 'UTF-8')) . '…';
        }
        if (!function_exists('mb_strlen') && strlen($plain) > $limit) {
            $characters = preg_split('//u', $plain, -1, PREG_SPLIT_NO_EMPTY);
            if (is_array($characters)) {
                return rtrim(implode('', array_slice($characters, 0, $limit - 1))) . '…';
            }
            return rtrim(substr($plain, 0, $limit - 1)) . '…';
        }
        return $plain;
    }
}
