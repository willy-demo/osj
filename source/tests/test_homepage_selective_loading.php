<?php
/** Regression tests for selective homepage section loading. */
define('_JEXEC', 1);
require_once __DIR__ . '/../src/HomepageContent.php';

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
};

$all = OurSpaceHomepageContent::definitions();
$assert(array_column($all, 'position') === [
    'home-01', 'home-02', 'home-03', 'home-04', 'home-05', 'home-06',
], 'default definitions preserve all six editorial positions in canonical order');

$selected = OurSpaceHomepageContent::definitions(['home-04', 'home-02', 'home-04', 'home-07', 'invalid']);
$assert(array_column($selected, 'position') === ['home-02', 'home-04'], 'requested positions are deduplicated, validated and returned in canonical order');

$assert(OurSpaceHomepageContent::definitions([]) === [], 'an empty requested set produces no section queries');
$noQueryDb = new class {
    public function getNullDate() { throw new RuntimeException('An empty section selection must return before database access.'); }
};
$assert(
    OurSpaceHomepageContent::fetch($noQueryDb, 'en-GB', [1], 4, '2027-01-01 00:00:00', []) === [],
    'an empty requested set returns before reading the database null-date sentinel or executing queries'
);
$assert(OurSpaceHomepageContent::definitions(['home-07', 'home-08', '', 7]) === [], 'module-only and invalid positions cannot trigger database-backed sections');

echo "Homepage selective-loading tests: {$assertions} assertions passed.\n";
