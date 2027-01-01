<?php
/**
 * @package OurSpace
 * Strict hreflang candidate filtering. Joomla association lookup and route
 * generation remain in the Joomla adapter (article override).
 */
final class OurSpaceArticleLanguageAlternates
{
    /**
     * Validate a generated URL against the configured site origin and
     * installation path. Encoded traversal/separators are rejected after
     * bounded decoding; fragments are omitted from hreflang destinations.
     */
    private static function safeSameSiteUrl(string $candidate, string $siteRoot): string
    {
        $candidate = trim($candidate);
        if ($candidate === '' || preg_match('/[\x00-\x20\x7F\\\\]/', $candidate)) {
            return '';
        }

        $root = parse_url($siteRoot);
        $parts = parse_url($candidate);
        if (!is_array($root) || !is_array($parts)
            || empty($root['scheme']) || empty($root['host'])
            || empty($parts['scheme']) || empty($parts['host'])
            || isset($parts['user']) || isset($parts['pass'])
        ) {
            return '';
        }

        $rootScheme = strtolower((string) $root['scheme']);
        $candidateScheme = strtolower((string) $parts['scheme']);
        if (!in_array($rootScheme, ['http', 'https'], true) || $candidateScheme !== $rootScheme) {
            return '';
        }

        $rootPort = (int) ($root['port'] ?? ($rootScheme === 'https' ? 443 : 80));
        $candidatePort = (int) ($parts['port'] ?? ($candidateScheme === 'https' ? 443 : 80));
        $rootPath = rtrim((string) ($root['path'] ?? ''), '/');
        $candidatePath = (string) ($parts['path'] ?? '');
        if (strtolower((string) $parts['host']) !== strtolower((string) $root['host'])
            || $candidatePort !== $rootPort
            || ($rootPath !== '' && !($candidatePath === $rootPath || str_starts_with($candidatePath, $rootPath . '/')))
        ) {
            return '';
        }

        foreach (explode('/', $candidatePath) as $segment) {
            $decoded = $segment;
            for ($pass = 0; $pass < 8; $pass++) {
                $next = rawurldecode($decoded);
                if ($next === $decoded) {
                    break;
                }
                $decoded = $next;
            }
            if ($decoded === '.' || $decoded === '..' || str_contains($decoded, '/')
                || str_contains($decoded, '\\') || preg_match('/[\x00-\x1F\x7F]/', $decoded)
                || preg_match('/%(?:2e|2f|5c|0[0-9a-f]|1[0-9a-f]|7f)/i', $decoded)
            ) {
                return '';
            }
        }

        $url = $candidateScheme . '://' . (string) $parts['host'];
        if (isset($parts['port'])) {
            $url .= ':' . (int) $parts['port'];
        }
        $url .= $candidatePath;
        if (isset($parts['query']) && $parts['query'] !== '') {
            $url .= '?' . $parts['query'];
        }
        return $url;
    }

    /**
     * Convert Joomla's native association-helper route map into validated
     * absolute same-site hreflang URLs. Joomla's helper performs publication,
     * date-window and view-level filtering before returning these routes.
     *
     * @param array<string,string> $routes language tag => Joomla route
     * @param callable(string):string $urlBuilder converts a Joomla route to an absolute URL
     * @return array<string,string>
     */
    public static function buildFromRoutes(array $routes, string $currentLanguage, callable $urlBuilder, string $siteRoot): array
    {
        $currentLanguage = strtolower(trim($currentLanguage));
        if ($currentLanguage === '' || $currentLanguage === '*' || !preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/i', $currentLanguage)) {
            return [];
        }

        $result = [];
        foreach ($routes as $language => $route) {
            $tag = trim((string) $language);
            $normalised = strtolower($tag);
            if ($tag === '' || $normalised === '*' || !preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/i', $tag)
                || $normalised === $currentLanguage || isset($result[$normalised])
                || !is_string($route) || trim($route) === ''
            ) {
                continue;
            }
            try {
                $url = self::safeSameSiteUrl((string) $urlBuilder($route), $siteRoot);
            } catch (\Throwable $exception) {
                continue;
            }
            if ($url !== '') {
                $result[$normalised] = $url;
            }
        }
        return $result;
    }

    /**
     * @param array<int,object|array> $candidates Joomla association article rows
     * @param array<int,int> $authorisedViewLevels Current user's view levels
     * @param callable(object):string $routeBuilder Must return a same-site URL
     * @return array<string,string> language tag => absolute URL
     */
    public static function build(object $current, array $candidates, array $authorisedViewLevels, callable $routeBuilder, string $siteRoot): array
    {
        $currentId = (int) ($current->id ?? 0);
        $currentLanguage = strtolower(trim((string) ($current->language ?? '')));
        if ($currentId < 1 || $currentLanguage === '' || $currentLanguage === '*'
            || !preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/i', $currentLanguage)
        ) {
            return [];
        }

        $allowed = array_fill_keys(array_map('intval', $authorisedViewLevels), true);
        $links = [];
        foreach ($candidates as $candidate) {
            $row = is_object($candidate) ? $candidate : (object) $candidate;
            $id = (int) ($row->id ?? 0);
            $language = strtolower(trim((string) ($row->language ?? '')));
            $state = (int) ($row->state ?? 0);
            $access = (int) ($row->access ?? -1);
            if ($id < 1 || $id === $currentId || $language === '' || $language === '*'
                || !preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/i', $language)
                || $language === $currentLanguage || isset($links[$language])
                || $state !== 1 || !isset($allowed[$access])
            ) {
                continue;
            }
            try {
                $url = self::safeSameSiteUrl((string) $routeBuilder($row), $siteRoot);
            } catch (\Throwable $exception) {
                continue;
            }
            if ($url !== '') {
                $links[$language] = $url;
            }
        }
        return $links;
    }
}
