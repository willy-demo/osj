<?php
define('_JEXEC', 1);
require_once __DIR__ . '/joomla_date_stub.php';
require_once dirname(__DIR__) . '/src/DateTime.php';

$checks = 0;
$assert = static function (bool $condition, string $message) use (&$checks): void {
    $checks++;
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
};

$assert(OurSpaceDateTime::nowSql() === \Joomla\CMS\Factory::getDate('now', 'UTC')->toSql(), 'Current SQL clock comes directly from Joomla Factory Date');
$assert(OurSpaceDateTime::isValidSqlDateTime('2024-02-29 23:59:59'), 'Valid leap-day SQL datetime is accepted');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-02-29 12:00:00'), 'Impossible leap-day SQL datetime is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-02-30 12:00:00'), 'Impossible calendar day is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-12-27 25:00:00'), 'Out-of-range hour is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime('1900-01-01 00:00:00'), 'Database driver null-date sentinel is rejected');
$assert(OurSpaceDateTime::displaySqlDateTime('2026-12-27 09:30:00') === '2026-12-27 09:30:00', 'Valid native SQL date remains unchanged for metadata');
$assert(OurSpaceDateTime::displaySqlDateTime('0000-00-00 00:00:00') === '', 'Zero date is omitted from presentation');
$assert(OurSpaceDateTime::displayIso8601Utc('2026-12-27 09:30:00') === '2026-12-27T09:30:00Z', 'Valid UTC SQL datetime is rendered as ISO-8601 UTC for structured metadata');
$assert(OurSpaceDateTime::displayIso8601Utc('0000-00-00 00:00:00') === '', 'Invalid SQL datetime is omitted from ISO-8601 metadata');
$assert(!OurSpaceDateTime::isValidSqlDateTime(null), 'Null database value is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime(false), 'Boolean database value is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime([]), 'Array database value is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-13-01 00:00:00'), 'Out-of-range month is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-01-01 24:00:00'), 'Out-of-range hour is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-01-01 12:60:00'), 'Out-of-range minute is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-01-01 12:00:60'), 'Out-of-range second is rejected');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-01-01T12:00:00Z'), 'ISO-8601 values are not mistaken for native SQL datetimes');
$assert(!OurSpaceDateTime::isValidSqlDateTime('2026-01-01 12:00:00', '2026-01-01 12:00:00'), 'Explicit driver null-date sentinel is rejected');
$assert(OurSpaceDateTime::displaySqlDateTime('2026-01-01 12:00:00', '2026-01-01 12:00:00') === '', 'Explicit null-date sentinel is omitted from presentation');
$assert(OurSpaceDateTime::normaliseClock(' 2026-12-27 09:30:00 ') === '2026-12-27 09:30:00', 'Valid supplied clock is trimmed without changing its SQL value');
$assert(OurSpaceDateTime::normaliseClock('2026-12-27 09:30:00', '1980-01-01 00:00:00') === '2026-12-27 09:30:00', 'Clock validation accepts a real date when the caller supplies the active database null-date sentinel');
$assert(OurSpaceDateTime::normaliseClock('1980-01-01 00:00:00', '1980-01-01 00:00:00') !== '1980-01-01 00:00:00', 'Clock validation rejects the null-date sentinel from the caller database connection');
$assert((bool) preg_match('/^\\d{4}-\\d{2}-\\d{2} \\d{2}:\\d{2}:\\d{2}$/', OurSpaceDateTime::normaliseClock('invalid')), 'Invalid supplied clock falls back to Joomla SQL clock');

echo "Joomla date boundary: {$checks} assertions passed.\n";
