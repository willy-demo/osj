<?php
/**
 * Homepage article data provider for the Our Space Cassiopeia child template.
 *
 * Queries Joomla's content/category tables using the active language and the
 * current user's authorised view levels. No Joomla runtime is required merely
 * to load this file; database access happens only when fetch() is called.
 */
defined('_JEXEC') or die;

require_once __DIR__ . '/DateTime.php';
require_once __DIR__ . '/ArticleRoutes.php';

use Joomla\CMS\Router\Route;
use Joomla\Component\Content\Site\Helper\RouteHelper as ContentRouteHelper;

final class OurSpaceHomepageContent
{
    /** The six editorial sections and their template positions. */
    public static function definitions(?array $positions = null): array
    {
        $definitions = [
            ['key' => 'MARKETS', 'alias' => 'markets', 'position' => 'home-01', 'limit' => 4],
            ['key' => 'INVESTING', 'alias' => 'investing', 'position' => 'home-02', 'limit' => 4],
            ['key' => 'ECONOMY', 'alias' => 'economy', 'position' => 'home-03', 'limit' => 3],
            ['key' => 'COMPANIES', 'alias' => 'companies', 'position' => 'home-04', 'limit' => 3],
            ['key' => 'TECHNOLOGY', 'alias' => 'technology', 'position' => 'home-05', 'limit' => 3],
            ['key' => 'INSIGHTS', 'alias' => 'insights', 'position' => 'home-06', 'limit' => 4],
        ];

        if ($positions === null) {
            return $definitions;
        }

        $positions = array_values(array_unique(array_filter(
            $positions,
            static fn ($position): bool => is_string($position)
                && preg_match('/^home-0[1-6]$/', $position) === 1
        )));

        return array_values(array_filter(
            $definitions,
            static fn (array $definition): bool => in_array($definition['position'], $positions, true)
        ));
    }

    /**
     * Fetch only the requested configured sections; null preserves the full
     * six-section behaviour for callers that need the complete editorial set.
     *
     * @param object $db Joomla database driver.
     * @param string $language Active content language (for example en-GB).
     * @param int[] $viewLevels Authorised view levels for the current user.
     * @param int $defaultLimit Hard upper bound for per-section result count.
     * @param string[]|null $positions Exact data-driven positions to retrieve; null means all.
     * @return array<int, array{key:string,alias:string,position:string,articles:array}>
     */
    public static function fetch($db, string $language, array $viewLevels, int $defaultLimit = 4, ?string $now = null, ?array $positions = null): array
    {
        $levels = array_values(array_unique(array_filter(array_map('intval', $viewLevels), static function ($level) {
            return $level > 0;
        })));

        $definitions = self::definitions($positions);
        if (!$levels || !$definitions || !preg_match('/^[a-z]{2}-[A-Z]{2}$/', $language)) {
            return [];
        }
        // All clock generation and validation is delegated to Joomla's Date
        // implementation through the shared OurSpaceDateTime boundary.
        // Read the sentinel from this exact database connection first, then
        // use it for both clock validation and SQL publication-window checks.
        // This avoids consulting Factory::getDbo() when a different driver is
        // supplied (for example during isolated integration tests).
        $nullDate = (string) $db->getNullDate();
        $now = OurSpaceDateTime::normaliseClock($now, $nullDate);
        $quotedNow = $db->quote($now);
        $quotedNullDate = $db->quote($nullDate);

        $sections = [];
        foreach ($definitions as $definition) {
            $limit = min(12, max(1, (int) ($definition['limit'] ?: $defaultLimit)));
            // Resolve the translated category independently of article results.
            // A valid category must still have a working "View all" route when
            // it is temporarily empty; deriving its ID from the first article
            // silently removed that route for empty sections.
            $categoryId = self::resolveCategoryId($db, $definition['alias'], $language, $levels);
            $categoryUrl = '';
            if ($categoryId > 0) {
                $categoryRoute = ContentRouteHelper::getCategoryRoute($categoryId, $language);
                $categoryUrl = Route::_($categoryRoute);
            } else {
                // A missing/unpublished/inaccessible category cannot produce
                // article rows. Preserve the section contract without issuing
                // a guaranteed-empty content query.
                $sections[] = [
                    'key' => $definition['key'],
                    'alias' => $definition['alias'],
                    'position' => $definition['position'],
                    'category_id' => 0,
                    'category_url' => '',
                    'articles' => [],
                ];
                continue;
            }

            $query = $db->getQuery(true)
                ->select([
                    $db->quoteName('a.id'), $db->quoteName('a.title'), $db->quoteName('a.alias'),
                    $db->quoteName('a.catid'), $db->quoteName('a.introtext'), $db->quoteName('a.fulltext'),
                    $db->quoteName('a.images'), $db->quoteName('a.created'), $db->quoteName('a.created_by'),
                    $db->quoteName('a.publish_up'), $db->quoteName('a.language'),
                    $db->quoteName('c.id', 'category_id'), $db->quoteName('c.alias', 'category_alias'), $db->quoteName('c.title', 'category_title'),
                    $db->quoteName('u.name', 'author_name'),
                ])
                ->from($db->quoteName('#__content', 'a'))
                ->join('INNER', $db->quoteName('#__categories', 'c') . ' ON ' . $db->quoteName('c.id') . ' = ' . $db->quoteName('a.catid'))
                ->join('LEFT', $db->quoteName('#__users', 'u') . ' ON ' . $db->quoteName('u.id') . ' = ' . $db->quoteName('a.created_by'))
                ->where($db->quoteName('a.state') . ' = 1')
                ->where($db->quoteName('c.published') . ' = 1')
                ->where($db->quoteName('c.extension') . ' = ' . $db->quote('com_content'))
                // Bind article retrieval to the exact category row already
                // resolved for the section. Re-running the alias/association
                // predicate here could mix rows from duplicate alias groups
                // while the View all link points at only one category.
                ->where($db->quoteName('c.id') . ' = ' . (int) $categoryId)
                ->where($db->quoteName('a.access') . ' IN (' . implode(',', $levels) . ')')
                ->where($db->quoteName('c.access') . ' IN (' . implode(',', $levels) . ')')
                ->where($db->quoteName('a.language') . ' IN (' . $db->quote($language) . ', ' . $db->quote('*') . ')')
                ->where($db->quoteName('c.language') . ' IN (' . $db->quote($language) . ', ' . $db->quote('*') . ')')
                ->where('(' . $db->quoteName('a.publish_up') . ' IS NULL OR ' . $db->quoteName('a.publish_up') . ' <= ' . $quotedNow . ')')
                ->where('(' . $db->quoteName('a.publish_down') . ' IS NULL OR ' . $db->quoteName('a.publish_down') . ' = ' . $quotedNullDate . ' OR ' . $db->quoteName('a.publish_down') . ' >= ' . $quotedNow . ')')
                ->order('COALESCE(NULLIF(' . $db->quoteName('a.publish_up') . ', ' . $quotedNullDate . '), ' . $db->quoteName('a.created') . ') DESC, ' . $db->quoteName('a.id') . ' DESC');

            $db->setQuery($query, 0, $limit);
            $rows = $db->loadAssocList() ?: [];
            $articles = [];

            foreach ($rows as $row) {
                $article = self::normaliseArticle($row, $nullDate);
                if (!$article) {
                    continue;
                }
                $route = OurSpaceArticleRoutes::articleRoute(
                    $article,
                    static function (string $idAlias, int $catid, string $language): string {
                        return ContentRouteHelper::getArticleRoute($idAlias, $catid, $language);
                    }
                );
                $article['url'] = $route !== '' ? Route::_($route) : '';
                $articles[] = $article;
            }

            $sections[] = [
                'key' => $definition['key'],
                'alias' => $definition['alias'],
                'position' => $definition['position'],
                'category_id' => $categoryId,
                'category_url' => $categoryUrl,
                'articles' => $articles,
            ];
        }

        return $sections;
    }

    /**
     * Resolve the category row for the active language via Joomla associations.
     * This is deliberately independent of article rows, so empty categories
     * still receive a category route. Published state, extension, access and
     * language are checked on the resolved category itself.
     */
    public static function resolveCategoryId($db, string $canonicalAlias, string $language, array $viewLevels): int
    {
        $levels = array_values(array_unique(array_filter(array_map('intval', $viewLevels), static function ($level) {
            return $level > 0;
        })));
        if (!$levels || !preg_match('/^[a-z]{2}-[A-Z]{2}$/', $language)) {
            return 0;
        }

        $query = $db->getQuery(true)
            ->select([$db->quoteName('c.id')])
            ->from($db->quoteName('#__categories', 'c'))
            ->where($db->quoteName('c.published') . ' = 1')
            ->where($db->quoteName('c.extension') . ' = ' . $db->quote('com_content'))
            ->where($db->quoteName('c.access') . ' IN (' . implode(',', $levels) . ')')
            ->where($db->quoteName('c.language') . ' IN (' . $db->quote($language) . ', ' . $db->quote('*') . ')')
            ->where(self::categoryAssociationFilter($db, $canonicalAlias))
            // Prefer the exact language over an all-language fallback; if both
            // are present, prefer the category carrying the canonical alias.
            ->order('CASE WHEN ' . $db->quoteName('c.language') . ' = ' . $db->quote($language)
                . ' THEN 0 ELSE 1 END, CASE WHEN ' . $db->quoteName('c.alias') . ' = '
                . $db->quote(trim($canonicalAlias)) . ' THEN 0 ELSE 1 END, ' . $db->quoteName('c.id') . ' ASC');

        $db->setQuery($query, 0, 1);
        return max(0, (int) $db->loadResult());
    }

    /**
     * Match the editorial section's canonical category alias and any category
     * explicitly associated with it by Joomla's multilingual category system.
     * The association context is Joomla's com_categories.item context; the
     * normal category language/access/published predicates remain on the outer
     * query, so an associated category is never made visible by association
     * alone.
     */
    public static function categoryAssociationFilter($db, string $canonicalAlias): string
    {
        $canonicalAlias = trim($canonicalAlias);
        if ($canonicalAlias === '' || !preg_match('/^[a-z0-9][a-z0-9-]*$/', $canonicalAlias)) {
            return '1 = 0';
        }

        $alias = $db->quote($canonicalAlias);
        $context = $db->quote('com_categories.item');

        // Resolve exactly one canonical anchor before expanding its association
        // group. Matching every row with the same alias would merge unrelated
        // multilingual groups when duplicate aliases exist.
        $anchor = '('
            . 'SELECT ' . $db->quoteName('canonical_anchor.id')
            . ' FROM ' . $db->quoteName('#__categories', 'canonical_anchor')
            . ' WHERE ' . $db->quoteName('canonical_anchor.alias') . ' = ' . $alias
            . ' AND ' . $db->quoteName('canonical_anchor.extension') . ' = ' . $db->quote('com_content')
            . ' AND ' . $db->quoteName('canonical_anchor.language') . ' IN (' . $db->quote('en-GB') . ', ' . $db->quote('*') . ')'
            . ' ORDER BY CASE WHEN ' . $db->quoteName('canonical_anchor.language') . ' = ' . $db->quote('en-GB')
            . ' THEN 0 ELSE 1 END, ' . $db->quoteName('canonical_anchor.id') . ' ASC LIMIT 1)';

        return '(' . $db->quoteName('c.id') . ' = ' . $anchor
            . ' OR ' . $db->quoteName('c.id') . ' IN ('
            . 'SELECT ' . $db->quoteName('associated.id')
            . ' FROM ' . $db->quoteName('#__associations', 'associated')
            . ' WHERE ' . $db->quoteName('associated.context') . ' = ' . $context
            // Joomla normally stores one association key per item/context.
            // If damaged or manually edited data gives the canonical anchor
            // multiple distinct keys, do not union unrelated translation
            // groups: accept only a single unambiguous key.
            . ' AND ' . $db->quoteName('associated.key') . ' = ('
            . 'SELECT MIN(' . $db->quoteName('base_assoc.key') . ')'
            . ' FROM ' . $db->quoteName('#__associations', 'base_assoc')
            . ' WHERE ' . $db->quoteName('base_assoc.context') . ' = ' . $context
            . ' AND ' . $db->quoteName('base_assoc.id') . ' = ' . $anchor
            . ' HAVING COUNT(DISTINCT ' . $db->quoteName('base_assoc.key') . ') = 1)'
            . '))';
    }

    /**
     * Accept only local media paths and reject traversal after up to eight
     * bounded URL-decoding passes, including encoded separators.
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

    /** Return only valid Joomla SQL datetimes; hide null/zero/malformed dates. */
    public static function safeDateTime($value, ?string $nullDate = null): string
    {
        return OurSpaceDateTime::displaySqlDateTime($value, $nullDate);
    }

    /** Convert a database row to a safe, presentation-ready article record. */
    public static function normaliseArticle(array $row, ?string $nullDate = null): ?array
    {
        $id = (int) ($row['id'] ?? 0);
        $catid = (int) ($row['catid'] ?? 0);
        $title = trim((string) ($row['title'] ?? ''));
        $alias = trim((string) ($row['alias'] ?? ''));
        if ($id < 1 || $catid < 1 || $title === '' || $alias === '') {
            return null;
        }

        $images = json_decode((string) ($row['images'] ?? '{}'), true);
        if (!is_array($images)) {
            $images = [];
        }
        $image = self::safeMediaPath((string) ($images['image_intro'] ?? ''));

        $sourceText = trim((string) ($row['introtext'] ?? ''));
        if ($sourceText === '') {
            $sourceText = (string) ($row['fulltext'] ?? '');
        }
        // Strip non-visible executable/embedded content before converting the
        // article body to a plain-text card excerpt. strip_tags() alone leaves
        // script/style text behind and can expose it in the homepage summary.
        $withoutHidden = preg_replace('~<(script|style|noscript|template)\\b[^>]*>.*?</\\1>~isu', ' ', $sourceText);
        $plainText = strip_tags(is_string($withoutHidden) ? $withoutHidden : $sourceText);
        $text = html_entity_decode($plainText, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim((string) preg_replace('/\\s+/u', ' ', $text));
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > 190) {
            $text = mb_substr($text, 0, 187, 'UTF-8') . '…';
        } elseif (strlen($text) > 380) {
            $characters = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
            if (is_array($characters)) {
                $text = implode('', array_slice($characters, 0, 187)) . '…';
            } else {
                $text = substr($text, 0, 377) . '…';
            }
        }

        return [
            'id' => $id,
            'catid' => $catid,
            'title' => $title,
            'alias' => $alias,
            'language' => (string) ($row['language'] ?? '*'),
            'category_id' => (int) ($row['category_id'] ?? 0),
            'category_title' => (string) ($row['category_title'] ?? ''),
            'author_name' => (string) ($row['author_name'] ?? ''),
            'published' => self::safeDateTime($row['publish_up'] ?? '', $nullDate) ?: self::safeDateTime($row['created'] ?? '', $nullDate),
            'introtext' => $text,
            'image' => $image,
            'image_alt' => trim((string) ($images['image_intro_alt'] ?? '')),
        ];
    }

    /** Escape a value for HTML text or attribute context. */
    public static function escape($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
