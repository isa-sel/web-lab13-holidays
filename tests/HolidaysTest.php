<?php

declare(strict_types=1);

namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

/** The answers of the API are written by hand: a test never calls the real API. */
final class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [[
            'date' => '2027-03-01', 'localName' => 'Dan nezavisnosti', 'name' => 'Independence day',
            'countryCode' => 'BA', 'fixed' => false, 'global' => false, 'counties' => ['BA-BIH'], 'types' => ['Public'],
        ]];

        $this->assertSame([[
            'date' => '2027-03-01', 'weekday' => 'Monday', 'name' => 'Independence day',
            'local_name' => 'Dan nezavisnosti', 'whole_country' => false,
        ]], Holidays::summarize($raw));
    }

    public function test_summarize_sorts_by_date(): void
    {
        $holidays = Holidays::summarize([
            ['date' => '2027-05-01', 'name' => 'May Day'],
            ['date' => '2027-01-01', 'name' => 'New Year'],
        ]);

        $this->assertSame(['New Year', 'May Day'], array_column($holidays, 'name'));
    }

    public function test_summarize_survives_missing_fields_and_an_empty_answer(): void
    {
        $holidays = Holidays::summarize([['date' => '2027-01-01', 'name' => 'New Year'], ['name' => 'No date']]);

        $this->assertCount(1, $holidays);
        $this->assertSame('New Year', $holidays[0]['local_name']);
        $this->assertSame([], Holidays::summarize([]));
    }

    public function test_next_finds_the_first_holiday_from_today(): void
    {
        $holidays = Holidays::summarize([
            ['date' => '2027-01-01', 'name' => 'New Year'],
            ['date' => '2027-05-01', 'name' => 'May Day'],
        ]);

        $next = Holidays::next($holidays, '2027-04-29');
        $this->assertSame('May Day', $next['name']);
        $this->assertSame(2, $next['days_left']);
        $this->assertSame(0, Holidays::next($holidays, '2027-05-01')['days_left']);
    }

    public function test_next_is_null_when_the_year_has_no_more_holidays(): void
    {
        $holidays = Holidays::summarize([['date' => '2027-01-01', 'name' => 'New Year']]);

        $this->assertNull(Holidays::next($holidays, '2027-12-31'));
    }

    public function test_count_weekend(): void
    {
        $holidays = Holidays::summarize([
            ['date' => '2027-05-01', 'name' => 'Saturday'],
            ['date' => '2027-05-02', 'name' => 'Sunday'],
            ['date' => '2027-05-03', 'name' => 'Monday'],
        ]);

        $this->assertSame(3, Holidays::countWeekend($holidays));
    }

    public function test_validate_accepts_good_input_and_refuses_the_rest(): void
    {
        $this->assertNull(Holidays::validate('BA', '2027'));
        $this->assertSame('Unknown country.', Holidays::validate('XX', '2027'));
        $this->assertSame('The year must be from 2020 to 2030.', Holidays::validate('BA', '1900'));
        $this->assertSame('The year must be from 2020 to 2030.', Holidays::validate('BA', 'abc'));
    }
}
