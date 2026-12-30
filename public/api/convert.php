<?php
// GET /api/convert.php?amount=100&from=EUR&to=USD  ->  {"amount":100,"from":"EUR","to":"USD",...}
require __DIR__ . '/../../vendor/autoload.php';

use App\Currency;
use App\FrankfurterClient;

header('Content-Type: application/json');

$amount = $_GET['amount'] ?? '1';
$from = $_GET['from'] ?? 'EUR';
$to = $_GET['to'] ?? 'USD';

$error = Currency::check($amount, $from, $to);
if ($error !== null) {
    http_response_code(400);                       // 400: the user sent something wrong
    echo json_encode(['error' => $error]);
    exit;
}

try {
    $raw = (new FrankfurterClient())->rate($from, $to);
    echo json_encode(Currency::summarize((float) $amount, $from, $to, $raw));
} catch (Throwable $e) {
    http_response_code(502);                       // 502 Bad Gateway: the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
