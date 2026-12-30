<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    #[DataProvider('values')]
    public function test_converts_reais_to_cents(?string $input, ?int $expected): void
    {
        $this->assertSame($expected, Money::toCents($input));
    }

    /** @return list<array{?string, ?int}> */
    public static function values(): array
    {
        return [
            ['R$ 66.369,00', 6636900],
            ['1.250,90', 125090],
            ['1250,9', 125090],
            ['150', 15000],
            ['1.500', 150000],
            ['99.90', 9990],
            ['0', 0],
            ['1.250.90', null],
            ['-10', null],
            ['caro', null],
            ['', null],
            [null, null],
        ];
    }
}
