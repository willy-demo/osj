<?php
namespace Joomla\Component\Content\Site\Helper {
    class RouteHelper
    {
        public static function getArticleRoute($id, $catid, $language)
        {
            return 'index.php?option=com_content&view=article&id=' . $id . '&catid=' . $catid . '&lang=' . $language;
        }
        public static function getCategoryRoute($id, $language = '')
        {
            return 'index.php?option=com_content&view=category&id=' . $id . '&lang=' . $language;
        }
    }
}
namespace Joomla\CMS\Router {
    class Route
    {
        public static function _($route)
        {
            return '/' . ltrim($route, '/');
        }
    }
}
namespace {
    define('_JEXEC', 1);
    require __DIR__ . '/joomla_date_stub.php';
    require dirname(__DIR__) . '/src/HomepageContent.php';

    final class FakeQuery
    {
        public $parts = [];
        public function select($value) { $this->parts[] = 'SELECT ' . implode(', ', (array) $value); return $this; }
        public function from($value) { $this->parts[] = 'FROM ' . $value; return $this; }
        public function join($type, $value) { $this->parts[] = $type . ' JOIN ' . $value; return $this; }
        public function where($value)
        {
            $hasWhere = false;
            foreach ($this->parts as $part) {
                if (strpos($part, 'WHERE ') === 0 || strpos($part, 'AND ') === 0 || strpos($part, 'OR ') === 0) {
                    $hasWhere = true;
                    break;
                }
            }
            $this->parts[] = ($hasWhere ? 'AND ' : 'WHERE ') . $value;
            return $this;
        }
        public function order($value) { $this->parts[] = 'ORDER BY ' . $value; return $this; }
        public function __toString() { return implode(' ', $this->parts); }
    }
    final class FakeDatabase
    {
        public $query;
        public $executions = [];
        public $activeSql = '';
        public $categoryResult = 4;
        public $articleRows = null;
        public function getNullDate() { return '1900-01-01 00:00:00'; }
        public function getQuery($new) { return $this->query = new FakeQuery(); }
        public function quoteName($name, $alias = null) { return '`' . str_replace('.', '`.`', $name) . '`' . ($alias ? ' AS `' . $alias . '`' : ''); }
        public function quote($value) { return "'" . addslashes($value) . "'"; }
        public function setQuery($query, $offset, $limit) { $this->activeSql = (string) $query; $this->executions[] = ['sql' => $this->activeSql, 'limit' => $limit]; }
        public function loadResult() { return strpos($this->activeSql, '`c`.`published`') !== false && strpos($this->activeSql, '1 = 0') === false ? $this->categoryResult : 0; }
        public function loadAssocList() {
            if (is_array($this->articleRows)) return $this->articleRows;
            $categoryId = (int) $this->categoryResult;
            return [[
                'id' => 19, 'catid' => $categoryId, 'title' => 'Market <Update>', 'alias' => 'market-update',
                'language' => 'en-GB', 'category_id' => $categoryId, 'category_title' => 'Markets',
                'author_name' => 'Editor', 'created' => '2026-12-27 10:00:00',
                'introtext' => '<p>Short <strong>market</strong> summary.</p>', 'fulltext' => '',
                'images' => json_encode(['image_intro' => 'images/markets/chart.jpg', 'image_intro_alt' => 'Market chart']),
            ]];
        }
    }

    $assertions = 0;
    $assert = static function ($condition, $message) use (&$assertions) {
        $assertions++;
        if (!$condition) {
            fwrite(STDERR, "FAIL: {$message}\n");
            exit(1);
        }
    };

    $definitions = OurSpaceHomepageContent::definitions();
    $template = file_get_contents(dirname(__DIR__) . '/html/layouts/ourspace/homepage-sections.php');
    $assert(strpos($template, '$article[\'published\']') !== false, 'homepage renderer reads the normalised published date field');
    $assert(strpos($template, '$article[\'created\']') === false, 'homepage renderer does not reference the removed created date field');
    $assert(strpos($template, "OurSpaceDateTime::displayIso8601Utc(\$article['published'])") !== false, 'homepage time datetime attribute uses valid ISO-8601 UTC rather than a SQL datetime literal');
    $assert(strpos($template, "HTMLHelper::_('date', \$article['published']") !== false, 'homepage visible date text remains formatted through Joomla HTMLHelper');

    $assert(count($definitions) === 6, 'six editorial sections defined');
    $assert(array_column($definitions, 'position') === ['home-01','home-02','home-03','home-04','home-05','home-06'], 'six sections map to home-01..home-06');
    $assert(array_column($definitions, 'alias') === ['markets','investing','economy','companies','technology','insights'], 'section aliases are stable');

    $valid = OurSpaceHomepageContent::normaliseArticle([
        'id' => 19, 'catid' => 4, 'title' => 'Market <Update>', 'alias' => 'market-update',
        'language' => 'en-GB', 'category_id' => 4, 'category_title' => 'Markets',
        'author_name' => 'Editor', 'created' => '2026-12-27 10:00:00',
        'introtext' => '<p>Short <strong>market</strong> summary.</p>', 'fulltext' => '',
        'images' => json_encode(['image_intro' => 'images/markets/chart.jpg', 'image_intro_alt' => 'Market chart']),
    ]);
    $assert(is_array($valid), 'valid article row normalises');
    $assert($valid['id'] === 19 && $valid['catid'] === 4, 'numeric identifiers are cast');
    $assert($valid['introtext'] === 'Short market summary.', 'summary is reduced to plain text');
    $hiddenMarkupArticle = OurSpaceHomepageContent::normaliseArticle(['id'=>34,'catid'=>4,'title'=>'Clean excerpt','alias'=>'clean-excerpt','introtext'=>'<p>Rates &amp; credit</p><script>secretToken()</script><style>.private{display:none}</style><noscript>fallback tracker</noscript>']);
    $assert($hiddenMarkupArticle['introtext'] === 'Rates & credit', 'homepage excerpt decodes entities and excludes script/style/noscript content');
    $assert($valid['image'] === 'images/markets/chart.jpg', 'safe relative image path is retained');
    $assert($valid['image_alt'] === 'Market chart', 'image alternative text is retained');
    $assert($valid['category_id'] === 4, 'category id is available to category link renderer');
    $publishedDateArticle = OurSpaceHomepageContent::normaliseArticle(['id'=>32,'catid'=>4,'title'=>'Published date','alias'=>'published-date','created'=>'2026-12-20 08:00:00','publish_up'=>'2026-12-27 10:00:00']);
    $assert($publishedDateArticle['published'] === '2026-12-27 10:00:00', 'Homepage card date prefers the actual publication timestamp over row creation time');
    $nullPublishDateArticle = OurSpaceHomepageContent::normaliseArticle(['id'=>33,'catid'=>4,'title'=>'Fallback date','alias'=>'fallback-date','created'=>'2026-12-20 08:00:00','publish_up'=>'1900-01-01 00:00:00']);
    $assert($nullPublishDateArticle['published'] === '2026-12-20 08:00:00', 'Homepage card date falls back to creation time when publish_up is Joomla null date');
    $customNullDateArticle = OurSpaceHomepageContent::normaliseArticle(['id'=>35,'catid'=>4,'title'=>'Custom null date','alias'=>'custom-null-date','created'=>'2026-12-19 08:00:00','publish_up'=>'1980-01-01 00:00:00'], '1980-01-01 00:00:00');
    $assert($customNullDateArticle['published'] === '2026-12-19 08:00:00', 'Homepage normalisation receives and rejects the active database driver null-date sentinel');
    $assert(OurSpaceHomepageContent::safeDateTime('1980-01-01 00:00:00', '1980-01-01 00:00:00') === '', 'Homepage date boundary rejects a caller-supplied driver null-date sentinel');
    $homepageSource = file_get_contents(dirname(__DIR__) . '/src/HomepageContent.php');
    $nullDateRead = strpos($homepageSource, '$nullDate = (string) $db->getNullDate();');
    $clockValidation = strpos($homepageSource, 'OurSpaceDateTime::normaliseClock($now, $nullDate)');
    $assert($nullDateRead !== false && $clockValidation !== false && $nullDateRead < $clockValidation, 'Homepage validates its clock against the null-date sentinel read from the same database connection before building publication SQL');

    foreach (['https://evil.example/tracker.jpg', 'javascript:alert(1)', '../private/file.jpg'] as $unsafePath) {
        $unsafe = OurSpaceHomepageContent::normaliseArticle([
            'id' => 20, 'catid' => 4, 'title' => 'Unsafe image', 'alias' => 'unsafe-image',
            'images' => json_encode(['image_intro' => $unsafePath]),
        ]);
        $assert($unsafe['image'] === '', 'unsafe image path is rejected: ' . $unsafePath);
    }
    $assert(OurSpaceHomepageContent::normaliseArticle(['id' => 0, 'catid' => 1, 'title' => 'x', 'alias' => 'x']) === null, 'invalid id is rejected');
    $assert(OurSpaceHomepageContent::normaliseArticle(['id' => 1, 'catid' => 0, 'title' => 'x', 'alias' => 'x']) === null, 'invalid category id is rejected');
    $assert(OurSpaceHomepageContent::normaliseArticle(['id' => 1, 'catid' => 1, 'title' => '', 'alias' => 'x']) === null, 'empty title is rejected');
    $assert(OurSpaceHomepageContent::escape('"<script>') === '&quot;&lt;script&gt;', 'HTML escaping is applied');

    $db = new FakeDatabase();
    $sections = OurSpaceHomepageContent::fetch($db, 'en-GB', [1, 2, 2, 0], 4, '2026-12-27 12:00:00');
    $assert(count($sections) === 6, 'fetch returns six section records');
    $assert($sections[0]['category_id'] === 4, 'section exposes its resolved category id');
    $assert($sections[0]['category_url'] !== '', 'section category link uses Joomla category route helper');
    $assert(count($db->executions) === 12, 'fetch performs separate category-resolution and bounded article queries per section');
    $assert($db->executions[1]['limit'] === 4, 'article query applies the section result limit');
    $assert(strpos($db->executions[1]['sql'], '`c`.`id` = 4') !== false, 'article query is bound to the exact resolved category row');
    $assert(strpos($db->executions[1]['sql'], '#__associations') === false, 'article query does not re-resolve or broaden the category association group');
    $assert(strpos($db->executions[0]['sql'], '#__associations') !== false, 'category resolver uses explicit multilingual category associations');
    $assert(strpos($db->executions[0]['sql'], "'com_categories.item'") !== false, 'category resolver uses Joomla category association context');
    $assert(strpos($db->executions[0]['sql'], "`c`.`language` IN ('en-GB', '*')") !== false, 'resolved category must match active language or all-language fallback');
    $assert(strpos($db->executions[0]['sql'], '`c`.`published` = 1') !== false, 'category resolver excludes unpublished categories');
    $assert(strpos($db->executions[0]['sql'], "`c`.`extension` = 'com_content'") !== false, 'category resolver is restricted to com_content');
    $assert(strpos($db->executions[0]['sql'], '`c`.`access` IN (1,2)') !== false, 'category resolver enforces authorised view levels');
    $assert(strpos($db->executions[0]['sql'], "`canonical_anchor`.`language` IN ('en-GB', '*')") !== false, 'association anchor is restricted to canonical English or wildcard taxonomy');
    $assert(strpos($db->executions[0]['sql'], "ORDER BY CASE WHEN `canonical_anchor`.`language` = 'en-GB' THEN 0 ELSE 1 END, `canonical_anchor`.`id` ASC LIMIT 1") !== false, 'duplicate canonical aliases resolve deterministically to one anchor');
    $assert(strpos($db->executions[0]['sql'], 'CASE WHEN') !== false, 'category resolver prefers exact language before wildcard fallback');
    $assert(OurSpaceHomepageContent::categoryAssociationFilter($db, '../bad') === '1 = 0', 'invalid canonical category alias fails closed');
    $assert(strpos($db->executions[1]['sql'], "'en-GB'") !== false && strpos($db->executions[1]['sql'], "'*'") !== false, 'article query filters current and all-language content');
    $assert(strpos($db->executions[1]['sql'], '`a`.`access` IN (1,2)') !== false, 'article query filters authorised article view levels');
    $assert(strpos($db->executions[1]['sql'], '`c`.`access` IN (1,2)') !== false, 'article query filters authorised category view levels');
    $assert(strpos($db->executions[1]['sql'], 'publish_down') !== false, 'article query excludes expired content');
    $assert(strpos($db->executions[1]['sql'], "'1900-01-01 00:00:00'") !== false, 'Homepage uses the active database driver null-date sentinel');
    $assert(strpos($db->executions[1]['sql'], "'0000-00-00 00:00:00'") === false, 'Homepage does not hard-code the MySQL zero-date sentinel');
    $assert(strpos($db->executions[1]['sql'], "'2026-12-27 12:00:00'") !== false, 'publication window uses the supplied UTC application clock');
    $assert(strpos($db->executions[1]['sql'], 'COALESCE(NULLIF') !== false, 'Homepage ordering falls back to article creation date when publish_up is null/zero');
    $assert(strpos($db->executions[1]['sql'], 'CURRENT_TIMESTAMP') === false, 'publication window does not depend on database server timezone');
    $assert(OurSpaceDateTime::normaliseClock('2026-12-27 12:00:00') === '2026-12-27 12:00:00', 'Homepage accepts a real UTC SQL datetime');
    foreach (['2026-02-30 12:00:00', '2026-13-01 00:00:00', '2026-12-27 25:00:00', '0000-00-00 00:00:00', 'not-a-date'] as $invalidClock) {
        $normalisedClock = OurSpaceDateTime::normaliseClock($invalidClock);
        $assert((bool) preg_match('/^(?!0000)\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $normalisedClock), 'Homepage replaces invalid publication clock with a valid UTC datetime: ' . $invalidClock);
        $clockDb = new FakeDatabase();
        OurSpaceHomepageContent::fetch($clockDb, 'en-GB', [1], 4, $invalidClock);
        $assert(strpos($clockDb->executions[1]['sql'], "'" . $normalisedClock . "'") !== false, 'Homepage query uses the validated fallback clock: ' . $invalidClock);
    }
    $assert($sections[0]['articles'][0]['url'] !== '', 'article route helper is used to build links');

    $zhDb = new FakeDatabase();
    $zhDb->categoryResult = 44; // associated zh-CN category has a different alias and its own ID
    $zhSections = OurSpaceHomepageContent::fetch($zhDb, 'zh-CN', [1], 4, '2026-12-27 12:00:00');
    $assert($zhSections[0]['category_id'] === 44, 'Chinese homepage category route uses the associated category ID, not the English ID');
    $assert(strpos($zhSections[0]['category_url'], 'id=44') !== false, 'Chinese category route targets the associated category row');
    $assert($zhSections[0]['articles'][0]['category_id'] === 44 && strpos($zhSections[0]['articles'][0]['url'], 'catid=44') !== false, 'Chinese article cards also route with their actual translated category ID');
    $assert(strpos($zhDb->executions[0]['sql'], "'zh-CN'") !== false, 'Chinese resolver queries the active language');
    $assert(strpos($zhDb->executions[0]['sql'], "'markets'") !== false, 'Chinese resolver locates the canonical category through its association group');
    $assert(strpos($zhDb->executions[1]['sql'], '`c`.`id` = 44') !== false, 'Chinese article query is restricted to the exact translated category used by its route');

    $emptyCategoryDb = new FakeDatabase();
    $emptyCategoryDb->articleRows = [];
    $emptyCategorySections = OurSpaceHomepageContent::fetch($emptyCategoryDb, 'zh-CN', [1], 4, '2026-12-27 12:00:00');
    $assert($emptyCategorySections[0]['articles'] === [], 'empty translated category returns no article cards');
    $assert($emptyCategorySections[0]['category_id'] === 4 && $emptyCategorySections[0]['category_url'] !== '', 'empty category still has a valid category route');

    $unavailableCategoryDb = new FakeDatabase();
    $unavailableCategoryDb->categoryResult = 0; // unpublished, inaccessible, wrong extension, or no valid association
    $unavailableSections = OurSpaceHomepageContent::fetch($unavailableCategoryDb, 'zh-CN', [1], 4, '2026-12-27 12:00:00');
    $assert($unavailableSections[0]['category_id'] === 0 && $unavailableSections[0]['category_url'] === '', 'unpublished/inaccessible/unassociated category fails closed without a route');

    $assert(OurSpaceHomepageContent::resolveCategoryId($db, '../bad', 'en-GB', [1]) === 0, 'invalid canonical alias resolves to no category');
    $assert(OurSpaceHomepageContent::resolveCategoryId($db, 'markets', 'invalid', [1]) === 0, 'invalid active language resolves to no category');
    $assert(OurSpaceHomepageContent::fetch($db, 'invalid', [1]) === [], 'invalid language fails closed');
    $assert(OurSpaceHomepageContent::fetch($db, 'en-GB', []) === [], 'empty authorised view levels fail closed');

    $longUnicode = OurSpaceHomepageContent::normaliseArticle(['id'=>30,'catid'=>4,'title'=>'Unicode','alias'=>'unicode','introtext'=>str_repeat('中', 220)]);
    $assert(is_array($longUnicode) && preg_match('//u', $longUnicode['introtext']) === 1, 'Homepage excerpt truncation preserves valid UTF-8');

    $assert(OurSpaceHomepageContent::safeDateTime('2026-12-27 09:30:00') === '2026-12-27 09:30:00', 'Homepage retains valid SQL dates');
    $assert(OurSpaceHomepageContent::safeDateTime('0000-00-00 00:00:00') === '', 'Homepage hides Joomla zero dates');
    $assert(OurSpaceHomepageContent::safeDateTime('1900-01-01 00:00:00') === '', 'Homepage hides the configured database null-date sentinel');
    $assert(OurSpaceHomepageContent::safeDateTime('2026-02-30 12:00:00') === '', 'Homepage rejects impossible dates');
    $zeroDateArticle = OurSpaceHomepageContent::normaliseArticle(['id'=>31,'catid'=>4,'title'=>'No date','alias'=>'no-date','created'=>'0000-00-00 00:00:00']);
    $assert($zeroDateArticle['published'] === '', 'Homepage article normalisation removes invalid visible date values');

    $assert(OurSpaceHomepageContent::safeMediaPath('images/market.jpg') === 'images/market.jpg', 'Homepage media path accepts ordinary local paths');
    $assert(OurSpaceHomepageContent::safeMediaPath('/images/market.jpg') === 'images/market.jpg', 'Homepage media path normalises root-relative paths');
    $assert(OurSpaceHomepageContent::safeMediaPath('../private.jpg') === '', 'Homepage media path rejects literal traversal');
    $assert(OurSpaceHomepageContent::safeMediaPath('images/%2e%2e/private.jpg') === '', 'Homepage media path rejects encoded traversal');
    $assert(OurSpaceHomepageContent::safeMediaPath('images/%252e%252e/private.jpg') === '', 'Homepage media path rejects double-encoded traversal');
    $assert(OurSpaceHomepageContent::safeMediaPath('images/%25252e%25252e/private.jpg') === '', 'Homepage media path rejects triple-encoded traversal');
$assert(OurSpaceHomepageContent::safeMediaPath('images/%25252525252525252e%25252525252525252e/private.jpg') === '', 'Homepage media path rejects deeply encoded traversal beyond the decode bound');
    $assert(OurSpaceHomepageContent::safeMediaPath('images/%2fprivate.jpg') === '', 'Homepage media path rejects encoded slash');
    $assert(OurSpaceHomepageContent::safeMediaPath('images/%5cprivate.jpg') === '', 'Homepage media path rejects encoded backslash');
    $assert(OurSpaceHomepageContent::safeMediaPath('https://cdn.example.com/a.jpg') === '', 'Homepage media path rejects external schemes');
    $assert(OurSpaceHomepageContent::safeMediaPath('//cdn.example.com/a.jpg') === '', 'Homepage media path rejects protocol-relative URLs');
    $assert(OurSpaceHomepageContent::safeMediaPath("images/\x01bad.jpg") === '', 'Homepage media path rejects control characters');

    // Execute the real Joomla-generated category resolver SQL against SQLite.
    // Fake query assertions cannot prove association joins or access filtering.
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        throw new RuntimeException('PDO SQLite is required for multilingual category association integration tests.');
    }
    $sqlite = new PDO('sqlite::memory:');
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sqlite->exec("CREATE TABLE jos_categories (id INTEGER PRIMARY KEY, title TEXT NOT NULL DEFAULT '', alias TEXT NOT NULL, extension TEXT NOT NULL, language TEXT NOT NULL, published INTEGER NOT NULL, access INTEGER NOT NULL)");
    $sqlite->exec('CREATE TABLE jos_associations (id INTEGER NOT NULL, context TEXT NOT NULL, key TEXT NOT NULL)');
    $categoryRows = [
        [10, 'markets', 'com_content', 'en-GB', 1, 1],
        // Duplicate canonical alias in a second group must not leak its translation.
        [11, 'markets', 'com_content', 'en-GB', 1, 1],
        [20, 'markets-zh', 'com_content', 'zh-CN', 1, 1],
        [25, 'markets-zh-duplicate-group', 'com_content', 'zh-CN', 1, 1],
        [21, 'markets-hidden', 'com_content', 'zh-CN', 0, 1],
        [22, 'markets-private', 'com_content', 'zh-CN', 1, 5],
        [23, 'markets-wrong-extension', 'com_weblinks', 'zh-CN', 1, 1],
        [24, 'markets-wrong-language', 'com_content', 'fr-FR', 1, 1],
        [30, 'unrelated-category', 'com_content', 'zh-CN', 1, 1],
    ];
    $insertCategory = $sqlite->prepare('INSERT INTO jos_categories (id, alias, extension, language, published, access) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($categoryRows as $categoryRow) {
        $insertCategory->execute($categoryRow);
    }
    $associationRows = [
        [10, 'com_categories.item', 'markets-group'],
        [20, 'com_categories.item', 'markets-group'],
        [11, 'com_categories.item', 'duplicate-markets-group'],
        [25, 'com_categories.item', 'duplicate-markets-group'],
        [21, 'com_categories.item', 'markets-group'],
        [22, 'com_categories.item', 'markets-group'],
        [23, 'com_categories.item', 'markets-group'],
        [24, 'com_categories.item', 'markets-group'],
        // A matching hash is insufficient: Joomla's association context must match.
        [30, 'com_content.item', 'markets-group'],
    ];
    $insertAssociation = $sqlite->prepare('INSERT INTO jos_associations (id, context, key) VALUES (?, ?, ?)');
    foreach ($associationRows as $associationRow) {
        $insertAssociation->execute($associationRow);
    }

    $resolverDb = new FakeDatabase();
    OurSpaceHomepageContent::resolveCategoryId($resolverDb, 'markets', 'zh-CN', [1]);
    $resolverSql = str_replace(['#__categories', '#__associations'], ['jos_categories', 'jos_associations'], $resolverDb->activeSql) . ' LIMIT 1';
    $resolvedIds = $sqlite->query($resolverSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert(array_map('intval', $resolvedIds) === [20], 'real SQL selects one deterministic canonical anchor and does not merge duplicate-alias association groups');

    $englishDb = new FakeDatabase();
    OurSpaceHomepageContent::resolveCategoryId($englishDb, 'markets', 'en-GB', [1]);
    $englishSql = str_replace(['#__categories', '#__associations'], ['jos_categories', 'jos_associations'], $englishDb->activeSql) . ' LIMIT 1';
    $englishIds = $sqlite->query($englishSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert(array_map('intval', $englishIds) === [10], 'real SQL resolves the canonical English category directly');

    $restrictedDb = new FakeDatabase();
    OurSpaceHomepageContent::resolveCategoryId($restrictedDb, 'markets', 'zh-CN', [5]);
    $restrictedSql = str_replace(['#__categories', '#__associations'], ['jos_categories', 'jos_associations'], $restrictedDb->activeSql) . ' LIMIT 1';
    $restrictedIds = $sqlite->query($restrictedSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert(array_map('intval', $restrictedIds) === [22], 'real SQL respects the authorised view-level set');

    // A wildcard-language category is a valid canonical anchor only when no
    // en-GB canonical category exists for the section alias.
    $sqlite->exec("INSERT INTO jos_categories (id, alias, extension, language, published, access) VALUES (50, 'wildcard-markets', 'com_content', '*', 1, 1), (51, 'wildcard-markets-zh', 'com_content', 'zh-CN', 1, 1)");
    $sqlite->exec("INSERT INTO jos_associations (id, context, key) VALUES (50, 'com_categories.item', 'wildcard-markets-group'), (51, 'com_categories.item', 'wildcard-markets-group')");
    $wildcardDb = new FakeDatabase();
    OurSpaceHomepageContent::resolveCategoryId($wildcardDb, 'wildcard-markets', 'zh-CN', [1]);
    $wildcardSql = str_replace(['#__categories', '#__associations'], ['jos_categories', 'jos_associations'], $wildcardDb->activeSql) . ' LIMIT 1';
    $wildcardIds = $sqlite->query($wildcardSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert(array_map('intval', $wildcardIds) === [51], 'real SQL uses the wildcard canonical anchor when no English anchor exists');

    $orphanDb = new FakeDatabase();
    OurSpaceHomepageContent::resolveCategoryId($orphanDb, 'missing-canonical', 'zh-CN', [1]);
    $orphanSql = str_replace(['#__categories', '#__associations'], ['jos_categories', 'jos_associations'], $orphanDb->activeSql) . ' LIMIT 1';
    $orphanIds = $sqlite->query($orphanSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert($orphanIds === [], 'real SQL fails closed when no canonical English or wildcard anchor exists');

    // When both canonical languages exist, en-GB must win over a wildcard
    // anchor even if the wildcard row has a lower category ID.
    $sqlite->exec("INSERT INTO jos_categories (id, alias, extension, language, published, access) VALUES (52, 'wildcard-markets', 'com_content', 'en-GB', 1, 1), (53, 'wildcard-markets-zh-en', 'com_content', 'zh-CN', 1, 1)");
    $sqlite->exec("INSERT INTO jos_associations (id, context, key) VALUES (52, 'com_categories.item', 'wildcard-markets-en-group'), (53, 'com_categories.item', 'wildcard-markets-en-group')");
    $englishPreferredDb = new FakeDatabase();
    OurSpaceHomepageContent::resolveCategoryId($englishPreferredDb, 'wildcard-markets', 'zh-CN', [1]);
    $englishPreferredSql = str_replace(['#__categories', '#__associations'], ['jos_categories', 'jos_associations'], $englishPreferredDb->activeSql) . ' LIMIT 1';
    $englishPreferredIds = $sqlite->query($englishPreferredSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert(array_map('intval', $englishPreferredIds) === [53], 'real SQL prefers the en-GB canonical anchor over a lower-ID wildcard anchor');

    // Duplicate wildcard aliases are deterministic too: only the lowest-ID
    // wildcard anchor's own association group may supply the translation.
    $sqlite->exec("INSERT INTO jos_categories (id, alias, extension, language, published, access) VALUES (54, 'duplicate-wildcard', 'com_content', '*', 1, 1), (55, 'duplicate-wildcard', 'com_content', '*', 1, 1), (56, 'duplicate-wildcard-zh-a', 'com_content', 'zh-CN', 1, 1), (57, 'duplicate-wildcard-zh-b', 'com_content', 'zh-CN', 1, 1)");
    $sqlite->exec("INSERT INTO jos_associations (id, context, key) VALUES (54, 'com_categories.item', 'duplicate-wildcard-a'), (56, 'com_categories.item', 'duplicate-wildcard-a'), (55, 'com_categories.item', 'duplicate-wildcard-b'), (57, 'com_categories.item', 'duplicate-wildcard-b')");
    $duplicateWildcardDb = new FakeDatabase();
    OurSpaceHomepageContent::resolveCategoryId($duplicateWildcardDb, 'duplicate-wildcard', 'zh-CN', [1]);
    $duplicateWildcardSql = str_replace(['#__categories', '#__associations'], ['jos_categories', 'jos_associations'], $duplicateWildcardDb->activeSql) . ' LIMIT 1';
    $duplicateWildcardIds = $sqlite->query($duplicateWildcardSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert(array_map('intval', $duplicateWildcardIds) === [56], 'real SQL chooses one deterministic wildcard anchor and excludes the other alias group');

    // Corrupt anchor data with multiple distinct association keys must fail
    // closed rather than merge both groups into a false multilingual set.
    $sqlite->exec("INSERT INTO jos_categories (id, alias, extension, language, published, access) VALUES (60, 'ambiguous-market', 'com_content', 'en-GB', 1, 1), (61, 'ambiguous-market-zh-a', 'com_content', 'zh-CN', 1, 1), (62, 'ambiguous-market-zh-b', 'com_content', 'zh-CN', 1, 1)");
    $sqlite->exec("INSERT INTO jos_associations (id, context, key) VALUES (60, 'com_categories.item', 'ambiguous-group-a'), (60, 'com_categories.item', 'ambiguous-group-b'), (61, 'com_categories.item', 'ambiguous-group-a'), (62, 'com_categories.item', 'ambiguous-group-b')");
    $ambiguousDb = new FakeDatabase();
    OurSpaceHomepageContent::resolveCategoryId($ambiguousDb, 'ambiguous-market', 'zh-CN', [1]);
    $ambiguousSql = str_replace(['#__categories', '#__associations'], ['jos_categories', 'jos_associations'], $ambiguousDb->activeSql) . ' LIMIT 1';
    $ambiguousIds = $sqlite->query($ambiguousSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert($ambiguousIds === [], 'real SQL fails closed when a canonical anchor has multiple distinct association keys');



    // Execute the generated article query against real SQLite tables as well.
    // This verifies that category binding, language, access and publication
    // windows work together in SQL rather than only appearing in a string.
    $sqlite->exec('CREATE TABLE jos_content (id INTEGER PRIMARY KEY, title TEXT, alias TEXT, catid INTEGER, introtext TEXT, fulltext TEXT, images TEXT, created TEXT, created_by INTEGER, publish_up TEXT, publish_down TEXT, language TEXT, state INTEGER, access INTEGER)');
    $sqlite->exec('CREATE TABLE jos_users (id INTEGER PRIMARY KEY, name TEXT)');
    $sqlite->exec("INSERT INTO jos_users (id, name) VALUES (7, 'Editor')");
    $sqlite->exec("INSERT INTO jos_categories (id, alias, extension, language, published, access) VALUES (40, 'other-markets', 'com_content', 'zh-CN', 1, 1)");
    $articleRows = [
        [101, 'Valid translated', 'valid-translated', 20, '2026-12-27 09:00:00', '2026-12-27 12:00:00', 'zh-CN', 1, 1],
        [102, 'Wrong category', 'wrong-category', 40, '2026-12-27 09:00:00', '2026-12-27 12:00:00', 'zh-CN', 1, 1],
        [103, 'Wrong language', 'wrong-language', 20, '2026-12-27 09:00:00', '2026-12-27 12:00:00', 'fr-FR', 1, 1],
        [104, 'Unpublished', 'unpublished', 20, '2026-12-27 09:00:00', '2026-12-27 12:00:00', 'zh-CN', 0, 1],
        [105, 'Private', 'private', 20, '2026-12-27 09:00:00', '2026-12-27 12:00:00', 'zh-CN', 1, 5],
        [106, 'Future', 'future', 20, '2026-12-27 13:00:00', '2026-12-27 14:00:00', 'zh-CN', 1, 1],
        [107, 'Expired', 'expired', 20, '2026-12-27 08:00:00', '2026-12-27 11:00:00', 'zh-CN', 1, 1],
    ];
    $insertArticle = $sqlite->prepare('INSERT INTO jos_content (id, title, alias, catid, introtext, fulltext, images, created, created_by, publish_up, publish_down, language, state, access) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 7, ?, ?, ?, ?, ?)');
    foreach ($articleRows as $articleRow) {
        [$id, $title, $alias, $catid, $publishUp, $publishDown, $language, $state, $access] = $articleRow;
        $insertArticle->execute([$id, $title, $alias, $catid, '<p>Summary</p>', '', '{}', '2026-12-27 08:00:00', $publishUp, $publishDown, $language, $state, $access]);
    }
    $articleSqlDb = new FakeDatabase();
    $articleSqlDb->categoryResult = 20;
    OurSpaceHomepageContent::fetch($articleSqlDb, 'zh-CN', [1], 4, '2026-12-27 12:00:00');
    $articleSql = str_replace(
        ['#__content', '#__categories', '#__users'],
        ['jos_content', 'jos_categories', 'jos_users'],
        $articleSqlDb->executions[1]['sql']
    ) . ' LIMIT 4';
    $actualArticleIds = $sqlite->query($articleSql)->fetchAll(PDO::FETCH_COLUMN);
    $assert(array_map('intval', $actualArticleIds) === [101], 'real article SQL returns only published, accessible, in-window articles from the exact translated category');

    // A module-backed homepage must query only the editorial sections whose
    // positions are not supplied by modules. One section means one resolver
    // query plus one article query, not twelve queries for all six sections.
    $selectiveDb = new FakeDatabase();
    $selectiveSections = OurSpaceHomepageContent::fetch(
        $selectiveDb,
        'en-GB',
        [1],
        4,
        '2026-12-27 12:00:00',
        ['home-03']
    );
    $assert(count($selectiveDb->executions) === 2, 'selective homepage retrieval executes exactly one category resolver and one article query for one missing position');
    $assert(count($selectiveSections) === 1 && $selectiveSections[0]['position'] === 'home-03', 'selective homepage retrieval returns only the requested section');
    $assert(strpos($selectiveDb->executions[0]['sql'], "'economy'") !== false && strpos($selectiveDb->executions[0]['sql'], "'markets'") === false, 'selective homepage retrieval resolves only the requested section category');

    // If the category cannot be resolved (unpublished, inaccessible, or
    // missing), querying articles with c.id = 0 is guaranteed to return none.
    // The provider must preserve the empty section contract and stop after
    // the resolver query.
    $missingCategoryDb = new FakeDatabase();
    $missingCategoryDb->categoryResult = 0;
    $missingCategorySections = OurSpaceHomepageContent::fetch(
        $missingCategoryDb,
        'en-GB',
        [1],
        4,
        '2026-12-27 12:00:00',
        ['home-03']
    );
    $assert(count($missingCategoryDb->executions) === 1, 'unresolved homepage category skips the guaranteed-empty article query');
    $assert(
        count($missingCategorySections) === 1
            && $missingCategorySections[0]['category_id'] === 0
            && $missingCategorySections[0]['category_url'] === ''
            && $missingCategorySections[0]['articles'] === [],
        'unresolved category preserves the complete empty-section data contract'
    );

    echo "Homepage content tests: {$assertions} assertions passed.\n";
}
