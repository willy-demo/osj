<?php
define('_JEXEC', 1);
require_once __DIR__ . '/joomla_date_stub.php';
require_once dirname(__DIR__) . '/src/ArticleNavigation.php';

final class FakeNavigationQuery
{
    public array $selects = [];
    public string $from = '';
    public array $joins = [];
    public array $wheres = [];
    public array $orders = [];
    public function select($value): self { $this->selects = array_merge($this->selects, (array) $value); return $this; }
    public function from($value): self { $this->from = $value; return $this; }
    public function join($type, $value): self { $this->joins[] = [$type, $value]; return $this; }
    public function where($value): self { $this->wheres[] = $value; return $this; }
    public function order($value, bool $append = false): self { $this->orders = $append ? array_merge($this->orders, (array) $value) : (array) $value; return $this; }
}

final class FakeNavigationDatabase
{
    public array $queries = [];
    public string $currentPublishedAt = '2026-12-01 10:00:00';
    private FakeNavigationQuery $current;
    public function getQuery($new = true): FakeNavigationQuery { $this->current = new FakeNavigationQuery(); return $this->current; }
    public function quoteName(string $name, ?string $alias = null): string { return $alias === null ? $name : $name . ' AS ' . $alias; }
    public function quote(string $value): string { return "'" . str_replace("'", "''", $value) . "'"; }
    public function getNullDate(): string { return '0000-00-00 00:00:00'; }
    public function setQuery($query, $offset = 0, $limit = 0): self { $this->queries[] = ['query' => $query, 'offset' => $offset, 'limit' => $limit]; return $this; }
    public function loadObjectList(): array { return [(object) ['id' => 31, 'title' => 'Related']]; }
    public function loadResult(): string { return $this->currentPublishedAt; }
    public function loadObject(): object { return (object) ['id' => 30, 'title' => 'Neighbour']; }
}

$checks = 0;
$assert = static function (bool $condition, string $message) use (&$checks): void {
    $checks++;
    if (!$condition) { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
};

$invalid = OurSpaceArticleNavigation::fetch(new stdClass(), 0, 4, 'en-GB', [1], '2026-12-27 12:00:00');
$assert($invalid === ['related' => [], 'previous' => null, 'next' => null], 'Invalid article identity fails closed without database access');
$invalidLanguage = OurSpaceArticleNavigation::fetch(new stdClass(), 4, 4, '*', [1], '2026-12-27 12:00:00');
$assert($invalidLanguage['related'] === [], 'Invalid language tag fails closed');
foreach (['zh-Hans', 'sr-Latn-RS', 'es-419', 'en-GB'] as $languageTag) {
    $languageDb = new FakeNavigationDatabase();
    OurSpaceArticleNavigation::fetch($languageDb, 4, 4, $languageTag, [1], '2026-12-27 12:00:00');
    $languageConditions = implode(' AND ', $languageDb->queries[0]['query']->wheres);
    $assert(str_contains($languageConditions, "a.language = '" . $languageTag . "'"), 'BCP-47 language tag is preserved in navigation query: ' . $languageTag);
    $assert(str_contains($languageConditions, "c.language = '" . $languageTag . "'"), 'BCP-47 language tag is preserved in category query: ' . $languageTag);
}
foreach (['en--GB', 'en GB', 'javascript:alert(1)', 'en-GB<script>'] as $malformedLanguage) {
    $malformedDb = new FakeNavigationDatabase();
    $malformedResult = OurSpaceArticleNavigation::fetch($malformedDb, 4, 4, $malformedLanguage, [1], '2026-12-27 12:00:00');
    $assert($malformedDb->queries === [] && $malformedResult['related'] === [], 'Malformed language tag fails closed without database access: ' . $malformedLanguage);
}
$invalidLevels = OurSpaceArticleNavigation::fetch(new stdClass(), 4, 4, 'en-GB', [0, -1], '2026-12-27 12:00:00');
$assert($invalidLevels['related'] === [], 'No authorised view levels fails closed');

$db = new FakeNavigationDatabase();
$result = OurSpaceArticleNavigation::fetch($db, 25, 7, 'en-GB', [1, '2', 2, 0], '2026-12-27 12:00:00', 99, [8, '9', 8, 0]);
$assert(count($db->queries) === 4, 'Valid lookup performs related, current-date, previous, and next queries');
$assert($db->queries[0]['limit'] === 6, 'Related result limit is capped at six');
$assert(count($result['related']) === 1 && $result['related'][0]->id === 31, 'Related records are returned');
$assert($result['previous'] instanceof stdClass && $result['next'] instanceof stdClass, 'Previous and next records are returned');
$relatedQuery = $db->queries[0]['query'];
$conditions = implode(' AND ', $relatedQuery->wheres);
$assert(str_contains($conditions, "c.extension = 'com_content'"), 'Only Joomla com_content categories are eligible');
$assert(str_contains($conditions, 'a.access IN (1,2)'), 'Access levels are integer-normalised and deduplicated');
$assert(str_contains($conditions, "a.language = 'en-GB'") && str_contains($conditions, "a.language = '*'") , 'Active and language-neutral articles are eligible');
$assert(str_contains($conditions, 'a.publish_up') && str_contains($conditions, 'a.publish_down'), 'Publication windows are applied');
$assert(str_contains($conditions, 'a.catid = 7') && str_contains($conditions, 'a.id <> 25'), 'Related results are same-category and exclude current article');
$assert(in_array('a.images', $relatedQuery->selects, true), 'Related query fetches image metadata for card presentation');
$assert(in_array('COALESCE(tag_matches.tag_match_count, 0) AS tag_match_count', $relatedQuery->selects, true), 'Related query selects aggregate tag relevance');
$assert(count($relatedQuery->joins) === 2 && str_contains($relatedQuery->joins[1][1], 'tag_id IN (8,9)'), 'Related query joins deduplicated current-article tag matches');
$assert(str_contains($relatedQuery->orders[0], 'tag_match_count DESC, COALESCE(NULLIF(a.publish_up,') && str_ends_with($relatedQuery->orders[0], '), a.created) DESC, a.id DESC'), 'Related results preserve tag relevance before effective publication recency in one Joomla ORDER BY clause');

$noTagDb = new FakeNavigationDatabase();
OurSpaceArticleNavigation::fetch($noTagDb, 25, 7, 'en-GB', [1], '2026-12-27 12:00:00', 3, []);
$noTagRelatedQuery = $noTagDb->queries[0]['query'];
$assert(count($noTagRelatedQuery->joins) === 1, 'No-tag articles do not add an unnecessary tag-map join');
$assert(count($noTagRelatedQuery->orders) === 1 && str_contains($noTagRelatedQuery->orders[0], 'COALESCE(NULLIF(a.publish_up,') && str_ends_with($noTagRelatedQuery->orders[0], '), a.created) DESC, a.id DESC'), 'No-tag fallback preserves deterministic effective publication recency order');
$previousConditions = implode(' AND ', $db->queries[2]['query']->wheres);
$assert(str_contains($previousConditions, 'COALESCE(NULLIF(a.publish_up,') && str_contains($previousConditions, '), a.created) <') && str_contains($previousConditions, 'a.id < 25'), 'Previous navigation compares effective publication date and ID tuple');
$assert(str_contains($db->queries[3]['query']->orders[0], 'COALESCE(NULLIF(a.publish_up,') && str_ends_with($db->queries[3]['query']->orders[0], '), a.created) ASC, a.id ASC'), 'Next navigation uses ascending effective publication date and ID ordering');
$assert(str_contains($db->queries[1]['query']->selects[0], 'COALESCE(NULLIF(publish_up,') && str_ends_with($db->queries[1]['query']->selects[0], '), created) AS published_at'), 'Current article boundary reads the same publish_up-first effective date');

$invalidClockDb = new FakeNavigationDatabase();
OurSpaceArticleNavigation::fetch($invalidClockDb, 25, 7, 'en-GB', [1], '2026-02-31 25:61:61');
$invalidClockConditions = implode(' AND ', $invalidClockDb->queries[0]['query']->wheres);
$assert((bool) preg_match("/a\.publish_up <= '[0-9]{4}-[0-9]{2}-[0-9]{2} [0-9]{2}:[0-9]{2}:[0-9]{2}'/", $invalidClockConditions), 'Impossible caller clock is replaced with a valid UTC SQL datetime');

$badCurrentDateDb = new FakeNavigationDatabase();
$badCurrentDateDb->currentPublishedAt = '2026-02-30 10:00:00';
$badCurrentDateResult = OurSpaceArticleNavigation::fetch($badCurrentDateDb, 25, 7, 'en-GB', [1], '2026-12-27 12:00:00');
$assert(count($badCurrentDateDb->queries) === 2, 'Invalid current creation date stops before previous/next queries');
$assert($badCurrentDateResult['previous'] === null && $badCurrentDateResult['next'] === null, 'Invalid current creation date suppresses unreliable chronological neighbours');

$zeroCurrentDateDb = new FakeNavigationDatabase();
$zeroCurrentDateDb->currentPublishedAt = '0000-00-00 00:00:00';
$zeroCurrentDateResult = OurSpaceArticleNavigation::fetch($zeroCurrentDateDb, 25, 7, 'en-GB', [1], '2026-12-27 12:00:00');
$assert($zeroCurrentDateResult['previous'] === null && $zeroCurrentDateResult['next'] === null, 'Zero current creation date suppresses chronological neighbours');

echo "Article navigation: {$checks} assertions passed.\n";
