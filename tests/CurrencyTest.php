<?php
namespace Tests;

use App\Currency;
use PHPUnit\Framework\TestCase;

class CurrencyTest extends TestCase
{
    public function test_summarize_converts_the_amount(): void
    {
        $raw = ['amount' => 1.0, 'base' => 'EUR', 'date' => '2026-12-29', 'rates' => ['USD' => 1.25]];

        $this->assertSame(
            ['amount' => 100.0, 'from' => 'EUR', 'to' => 'USD', 'rate' => 1.25, 'result' => 125.0, 'date' => '2026-12-29'],
            Currency::summarize(100, 'EUR', 'USD', $raw)
        );
    }

    public function test_summarize_rounds_to_two_decimals(): void
    {
        $raw = ['date' => '2026-12-29', 'rates' => ['GBP' => 0.87654]];

        $this->assertSame(8.77, Currency::summarize(10, 'EUR', 'GBP', $raw)['result']);
    }

    public function test_summarize_rejects_an_answer_without_the_rate(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Currency::summarize(100, 'EUR', 'USD', ['message' => 'not found']);
    }

    public function test_check_accepts_good_input(): void
    {
        $this->assertNull(Currency::check('100', 'EUR', 'USD'));
    }

    public function test_check_rejects_bad_input(): void
    {
        $this->assertNotNull(Currency::check('-5', 'EUR', 'USD'));
        $this->assertNotNull(Currency::check('abc', 'EUR', 'USD'));
        $this->assertNotNull(Currency::check('100', 'EUR', 'XXX'));
        $this->assertNotNull(Currency::check('100', 'EUR', 'EUR'));
    }
}
