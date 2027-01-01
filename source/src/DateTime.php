<?php
/**
 * @package OurSpace
 * Single date/time boundary for the Cassiopeia child template.
 * Uses Joomla's Date factory for parsing and clock generation; database values
 * remain Joomla's native UTC SQL datetime representation.
 */
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

final class OurSpaceDateTime
{
    /** Return Joomla's current UTC time in its native SQL representation. */
    public static function nowSql(): string
    {
        return Factory::getDate('now', 'UTC')->toSql();
    }

    /**
     * Validate a stored Joomla SQL datetime using Joomla's Date implementation.
     * The database driver's null-date sentinel is rejected when supplied.
     */
    public static function isValidSqlDateTime($value, ?string $nullDate = null): bool
    {
        if (!is_string($value) && !is_numeric($value)) {
            return false;
        }

        $value = trim((string) $value);
        $nullDate = $nullDate ?? self::databaseNullDate();
        if ($value === '' || ($nullDate !== null && $value === $nullDate)
            || $value === '0000-00-00 00:00:00'
            || !preg_match('/^(?!0000)\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $value)) {
            return false;
        }

        try {
            $date = Factory::getDate($value, 'UTC');
            return $date->format('Y-m-d H:i:s') === $value;
        } catch (\Throwable $exception) {
            return false;
        }
    }

    /** Read the active database driver's configured empty-date sentinel. */
    private static function databaseNullDate(): ?string
    {
        try {
            if (method_exists(Factory::class, 'getDbo')) {
                $db = Factory::getDbo();
                if (is_object($db) && method_exists($db, 'getNullDate')) {
                    return (string) $db->getNullDate();
                }
            }
        } catch (\Throwable $exception) {
            // Date validation remains available when no database has been bootstrapped.
        }

        return null;
    }

    /** Use a valid supplied UTC SQL datetime, otherwise Joomla's current UTC time. */
    public static function normaliseClock($value, ?string $nullDate = null): string
    {
        return self::isValidSqlDateTime($value, $nullDate) ? trim((string) $value) : self::nowSql();
    }

    /** Return a valid stored UTC SQL datetime as an ISO-8601 UTC timestamp. */
    public static function displayIso8601Utc($value, ?string $nullDate = null): string
    {
        $sql = self::displaySqlDateTime($value, $nullDate);
        if ($sql === '') {
            return '';
        }

        try {
            return Factory::getDate($sql, 'UTC')->format('Y-m-d\\TH:i:s\\Z');
        } catch (\Throwable $exception) {
            return '';
        }
    }

    /** Return a valid SQL datetime or an empty string for display/metadata. */
    public static function displaySqlDateTime($value, ?string $nullDate = null): string
    {
        if (!self::isValidSqlDateTime($value, $nullDate)) {
            return '';
        }

        return trim((string) $value);
    }
}
