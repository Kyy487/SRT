<?php

namespace App\Support;

class CsvSanitizer
{
    /**
     * Neutralize spreadsheet formula prefixes (=, +, -, @, tab, CR) on string values.
     */
    public static function escape(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        if (in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }

    /**
     * @param  array<int, mixed>  $row
     * @return array<int, mixed>
     */
    public static function escapeRow(array $row): array
    {
        return array_map([self::class, 'escape'], $row);
    }
}
