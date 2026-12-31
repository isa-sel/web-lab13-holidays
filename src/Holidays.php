<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

/**
 * Pure functions: no network, no database, no clock. "Today" is always passed in,
 * so every function can be tested with a fake answer and a fixed date.
 */
final class Holidays
{
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'ME' => 'Montenegro',
        'SI' => 'Slovenia',
        'MK' => 'North Macedonia',
        'AT' => 'Austria',
        'DE' => 'Germany',
        'IT' => 'Italy',
        'TR' => 'Turkey',
    ];

    public const MIN_YEAR = 2020;
    public const MAX_YEAR = 2030;

    /** An error message for the user, or null when the input is fine. */
    public static function validate(string $country, string $year): ?string
    {
        if (!isset(self::COUNTRIES[$country])) {
            return 'Unknown country.';
        }
        if (!ctype_digit($year) || (int) $year < self::MIN_YEAR || (int) $year > self::MAX_YEAR) {
            return 'The year must be from ' . self::MIN_YEAR . ' to ' . self::MAX_YEAR . '.';
        }

        return null;
    }

    /** Keep only what the page needs, sorted by date. Entries without a date are skipped. */
    public static function summarize(array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            if (empty($item['date'])) {
                continue;
            }
            $name = $item['name'] ?? 'Unknown holiday';
            $holidays[] = [
                'date' => $item['date'],
                'weekday' => (new DateTimeImmutable($item['date']))->format('l'),
                'name' => $name,
                'local_name' => $item['localName'] ?? $name,
                'whole_country' => $item['global'] ?? true,
            ];
        }
        usort($holidays, static fn (array $a, array $b): int => $a['date'] <=> $b['date']);

        return $holidays;
    }

    /** The first holiday that is today or later, with the number of days left. Null when there is none. */
    public static function next(array $holidays, string $today): ?array
    {
        foreach ($holidays as $holiday) {
            if ($holiday['date'] >= $today) {
                $days = (new DateTimeImmutable($today))->diff(new DateTimeImmutable($holiday['date']))->days;

                return $holiday + ['days_left' => $days];
            }
        }

        return null;
    }

    /** How many holidays fall on a Saturday or Sunday. */
    public static function countWeekend(array $holidays): int
    {
        return count(array_filter(
            $holidays,
            static fn (array $holiday): bool => in_array($holiday['weekday'], ['Saturday', 'Sunday'], true)
        ));
    }
}
