<?php

declare(strict_types=1);

/* GET api/countries.php -> the countries and years the page can offer (our own data) */
require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;

date_default_timezone_set('Europe/Sarajevo');
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'countries' => Holidays::COUNTRIES,
    'min_year' => Holidays::MIN_YEAR,
    'max_year' => Holidays::MAX_YEAR,
    'current_year' => (int) date('Y'),
], JSON_UNESCAPED_UNICODE);
