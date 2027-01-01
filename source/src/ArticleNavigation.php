<?php
/**
 * @package OurSpace
 * Related and adjacent article lookup for the site article override.
 * Database access is injected so the query contract can be tested without Joomla.
 */
defined('_JEXEC') or die;

require_once __DIR__ . '/DateTime.php';

final class OurSpaceArticleNavigation
{
    /**
     * Return same-category related articles and stable previous/next neighbours.
     * Only published, currently visible articles/categories in the active language
     * and authorised view levels are eligible.
     *
     * @return array{related:array,previous:?object,next:?object}
     */
    public static function fetch($db, int $articleId, int $categoryId, string $language, array $viewLevels, string $now, int $relatedLimit = 3, array $tagIds = []): array
    {
        $levels = array_values(array_unique(array_filter(array_map('intval', $viewLevels), static fn($v) => $v > 0)));
        if ($articleId < 1 || $categoryId < 1 || !$levels || !preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/i', $language)) {
            return ['related' => [], 'previous' => null, 'next' => null];
        }
        // Use Joomla's Date implementation for the one shared UTC SQL clock.
        $now = OurSpaceDateTime::normaliseClock($now);
        $relatedLimit = min(6, max(1, $relatedLimit));
        $tagIds = array_values(array_unique(array_filter(array_map('intval', $tagIds), static fn($id) => $id > 0)));
        $base = static function ($db) use ($levels, $language, $now) {
            $q = $db->getQuery(true)
                ->select(['a.id', 'a.title', 'a.alias', 'a.catid', 'a.created', 'a.language', 'a.introtext', 'a.images', 'c.title AS category_title'])
                ->from($db->quoteName('#__content', 'a'))
                ->join('INNER', $db->quoteName('#__categories', 'c') . ' ON c.id = a.catid')
                ->where('a.state = 1')
                ->where('c.published = 1')
                // Joomla's shared categories table also contains categories for
                // other extensions. Restrict article navigation to com_content.
                ->where('c.extension = ' . $db->quote('com_content'))
                ->where('a.access IN (' . implode(',', $levels) . ')')
                ->where('c.access IN (' . implode(',', $levels) . ')')
                ->where('(a.language = ' . $db->quote($language) . ' OR a.language = ' . $db->quote('*') . ')')
                ->where('(c.language = ' . $db->quote($language) . ' OR c.language = ' . $db->quote('*') . ')')
                ->where('(a.publish_up IS NULL OR a.publish_up = ' . $db->quote($db->getNullDate()) . ' OR a.publish_up <= ' . $db->quote($now) . ')')
                ->where('(a.publish_down IS NULL OR a.publish_down = ' . $db->quote($db->getNullDate()) . ' OR a.publish_down >= ' . $db->quote($now) . ')');
            return $q;
        };

        $relatedQuery = $base($db);
        if ($tagIds) {
            // Joomla's content-item tag map stores article tags independently of the article row.
            // Aggregate matches first so one article cannot appear multiple times.
            $tagMap = $db->quoteName('#__contentitem_tag_map');
            $tagMatches = '(SELECT content_item_id, COUNT(DISTINCT tag_id) AS tag_match_count FROM ' . $tagMap
                . ' WHERE type_alias = ' . $db->quote('com_content.article')
                . ' AND tag_id IN (' . implode(',', $tagIds) . ') GROUP BY content_item_id) AS tag_matches';
            $relatedQuery->join('LEFT', $tagMatches . ' ON tag_matches.content_item_id = a.id')
                ->select('COALESCE(tag_matches.tag_match_count, 0) AS tag_match_count');
        }
        $publicationDate = 'COALESCE(NULLIF(a.publish_up, ' . $db->quote($db->getNullDate()) . '), a.created)';
        $relatedQuery->where('a.catid = ' . $categoryId)
            ->where('a.id <> ' . $articleId)
            // Joomla DatabaseQuery::order() replaces the current ORDER BY by default.
            // Compose relevance and deterministic publication recency into one clause.
            ->order(($tagIds ? 'tag_match_count DESC, ' : '') . $publicationDate . ' DESC, a.id DESC');
        $db->setQuery($relatedQuery, 0, $relatedLimit);
        $related = (array) $db->loadObjectList();

        $currentPublicationDate = 'COALESCE(NULLIF(publish_up, ' . $db->quote($db->getNullDate()) . '), created)';
        $currentQuery = $db->getQuery(true)
            ->select([$currentPublicationDate . ' AS published_at'])
            ->from($db->quoteName('#__content'))
            ->where('id = ' . $articleId);
        $db->setQuery($currentQuery);
        $publishedAt = (string) $db->loadResult();
        // A malformed/zero effective publication timestamp cannot define a
        // reliable chronological neighbour. Do not compare arbitrary database text.
        if (!OurSpaceDateTime::isValidSqlDateTime($publishedAt, $db->getNullDate())) {
            return ['related' => $related, 'previous' => null, 'next' => null];
        }

        $previousPublicationDate = 'COALESCE(NULLIF(a.publish_up, ' . $db->quote($db->getNullDate()) . '), a.created)';
        $previousQuery = $base($db)
            ->where('a.catid = ' . $categoryId)
            ->where('(' . $previousPublicationDate . ' < ' . $db->quote($publishedAt) . ' OR (' . $previousPublicationDate . ' = ' . $db->quote($publishedAt) . ' AND a.id < ' . $articleId . '))')
            ->order($previousPublicationDate . ' DESC, a.id DESC');
        $db->setQuery($previousQuery, 0, 1);
        $previous = $db->loadObject();

        $nextPublicationDate = 'COALESCE(NULLIF(a.publish_up, ' . $db->quote($db->getNullDate()) . '), a.created)';
        $nextQuery = $base($db)
            ->where('a.catid = ' . $categoryId)
            ->where('(' . $nextPublicationDate . ' > ' . $db->quote($publishedAt) . ' OR (' . $nextPublicationDate . ' = ' . $db->quote($publishedAt) . ' AND a.id > ' . $articleId . '))')
            ->order($nextPublicationDate . ' ASC, a.id ASC');
        $db->setQuery($nextQuery, 0, 1);
        $next = $db->loadObject();

        return ['related' => $related, 'previous' => is_object($previous) ? $previous : null, 'next' => is_object($next) ? $next : null];
    }
}
