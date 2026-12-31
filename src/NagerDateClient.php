<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/**
 * The only class that talks to the public API (https://date.nager.at, no key needed).
 * It does the network request and nothing else, so it is not unit tested.
 */
final class NagerDateClient
{
    private const BASE_URL = 'https://date.nager.at/api/v3';
    private const TIMEOUT_SECONDS = 8;

    /** The raw answer of the API: a list of holidays with many fields we do not need. */
    public function publicHolidays(string $country, int $year): array
    {
        $curl = curl_init(self::BASE_URL . "/PublicHolidays/$year/$country");
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => self::TIMEOUT_SECONDS,
            CURLOPT_TIMEOUT => self::TIMEOUT_SECONDS,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $body = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($body === false) {
            throw new RuntimeException("Nager.Date did not answer: $error");
        }
        $data = json_decode((string) $body, true);
        if ($status !== 200 || !is_array($data)) {
            throw new RuntimeException("Nager.Date answered $status");
        }

        return $data;
    }
}
