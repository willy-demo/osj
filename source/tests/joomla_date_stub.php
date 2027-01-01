<?php
/** Minimal Joomla Date factory stand-in for isolated source tests only. */
namespace Joomla\CMS;

final class TestDate extends \DateTimeImmutable
{
    public function toSql(): string
    {
        return $this->format('Y-m-d H:i:s');
    }
}

final class TestDateDatabase
{
    public function getNullDate(): string { return '1900-01-01 00:00:00'; }
}

final class Factory
{
    public static function getDbo(): TestDateDatabase { return new TestDateDatabase(); }

    public static function getDate($time = 'now', $tz = null): TestDate
    {
        return new TestDate((string) $time, new \DateTimeZone($tz ?: 'UTC'));
    }
}
