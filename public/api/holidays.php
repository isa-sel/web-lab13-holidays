<?php

declare(strict_types=1);

/*
 * GET api/holidays.php?country=BA&year=2027 -> JSON
 * The page calls this endpoint, and this endpoint calls the public API.
 */
require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\NagerDateClient;

date_default_timezone_set('Europe/Sarajevo');
header('Content-Type: application/json; charset=utf-8');

$country = is_string($_GET['country'] ?? null) ? strtoupper(trim($_GET['country'])) : 'BA';
$year = is_string($_GET['year'] ?? null) ? trim($_GET['year']) : date('Y');

$error = Holidays::validate($country, $year);
if ($error !== null) {
    http_response_code(400);
    echo json_encode(['error' => $error]);
    exit;
}

try {
    $holidays = Holidays::summarize((new NagerDateClient())->publicHolidays($country, (int) $year));
} catch (RuntimeException $e) {
    error_log($e->getMessage()); // the details go to the server log, not to the visitor
    http_response_code(502);
    echo json_encode(['error' => 'The holiday service is not available at the moment. Please try again later.']);
    exit;
}

echo json_encode([
    'country' => ['code' => $country, 'name' => Holidays::COUNTRIES[$country]],
    'year' => (int) $year,
    'total' => count($holidays),
    'on_weekend' => Holidays::countWeekend($holidays),
    'next' => Holidays::next($holidays, date('Y-m-d')),
    'holidays' => $holidays,
], JSON_UNESCAPED_UNICODE);
