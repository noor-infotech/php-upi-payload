<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload\Tests;

use NoorInfotech\UpiPayload\Amount;
use NoorInfotech\UpiPayload\Exception\InvalidAmount;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AmountTest extends TestCase
{
    public function testFromPaiseFormatsTwoDecimals(): void
    {
        self::assertSame('499.50', Amount::fromPaise(49950)->format());
        self::assertSame(49950, Amount::fromPaise(49950)->paise());
    }

    public function testOnePaisa(): void
    {
        self::assertSame('0.01', Amount::fromPaise(1)->format());
    }

    public function testWholeRupees(): void
    {
        self::assertSame('100.00', Amount::fromPaise(10000)->format());
    }

    public function testLargeAmount(): void
    {
        self::assertSame('100000.00', Amount::fromPaise(10000000)->format());
    }

    #[DataProvider('validRupees')]
    public function testFromRupees(string $input, int $paise, string $formatted): void
    {
        $amount = Amount::fromRupees($input);
        self::assertSame($paise, $amount->paise());
        self::assertSame($formatted, $amount->format());
    }

    public static function validRupees(): array
    {
        return [
            'integer string' => ['499', 49900, '499.00'],
            'one decimal' => ['499.5', 49950, '499.50'],
            'two decimals' => ['499.50', 49950, '499.50'],
            'one paisa' => ['0.01', 1, '0.01'],
            'surrounding spaces' => ['  250.25  ', 25025, '250.25'],
        ];
    }

    #[DataProvider('invalidRupees')]
    public function testFromRupeesRejects(string $input): void
    {
        $this->expectException(InvalidAmount::class);
        Amount::fromRupees($input);
    }

    public static function invalidRupees(): array
    {
        return [
            'zero' => ['0'],
            'zero decimal' => ['0.00'],
            'negative' => ['-10.00'],
            'three decimals' => ['10.005'],
            'comma separator' => ['1,000.00'],
            'junk' => ['abc'],
            'empty' => [''],
            'float artefact' => ['0.30000000000000004'],
        ];
    }

    public function testFromPaiseRejectsZero(): void
    {
        $this->expectException(InvalidAmount::class);
        Amount::fromPaise(0);
    }

    public function testFromPaiseRejectsNegative(): void
    {
        $this->expectException(InvalidAmount::class);
        Amount::fromPaise(-100);
    }
}
