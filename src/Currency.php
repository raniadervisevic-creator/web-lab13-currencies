<?php
namespace App;

/** Pure functions: no network, no database - easy to test. */
class Currency
{
    /** The currencies the page offers. */
    public const NAMES = [
        'EUR' => 'Euro',
        'USD' => 'US dollar',
        'GBP' => 'British pound',
        'CHF' => 'Swiss franc',
        'TRY' => 'Turkish lira',
    ];

    /** Checks what the user sent. Returns an error message, or null when everything is fine. */
    public static function check(mixed $amount, mixed $from, mixed $to): ?string
    {
        if (!is_numeric($amount) || $amount <= 0 || $amount > 1000000) {
            return 'The amount must be a number between 0 and 1000000.';
        }
        if (!is_string($from) || !is_string($to) || !isset(self::NAMES[$from], self::NAMES[$to])) {
            return 'Unknown currency. Use one of: ' . implode(', ', array_keys(self::NAMES));
        }
        if ($from === $to) {
            return 'Choose two different currencies.';
        }
        return null;
    }

    /** The raw Frankfurter answer -> only what the page needs. */
    public static function summarize(float $amount, string $from, string $to, array $raw): array
    {
        if (!isset($raw['rates'][$to])) {
            throw new \InvalidArgumentException('The API answer has no rate for ' . $to . '.');
        }
        $rate = (float) $raw['rates'][$to];
        return [
            'amount' => $amount,
            'from'   => $from,
            'to'     => $to,
            'rate'   => $rate,
            'result' => round($amount * $rate, 2),
            'date'   => $raw['date'] ?? 'unknown',
        ];
    }
}
