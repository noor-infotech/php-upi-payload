<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload\Tests;

use NoorInfotech\UpiPayload\Exception\InvalidPayload;
use NoorInfotech\UpiPayload\UpiPayload;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ParserTest extends TestCase
{
    public function testRoundTrip(): void
    {
        $original = UpiPayload::make()
            ->payeeVpa('example.school@okhdfcbank')
            ->payeeName('Example Public School')
            ->amountPaise(1250000)
            ->note('Term 2 fees')
            ->reference('ADM2027-1042')
            ->merchantCode('8299')
            ->build();

        $parsed = UpiPayload::parse($original->toUri());

        self::assertSame($original->toUri(), $parsed->toUri());
        self::assertSame('example.school@okhdfcbank', $parsed->payeeVpa()->value());
        self::assertSame(1250000, $parsed->amount()?->paise());
        self::assertSame('ADM2027-1042', $parsed->reference());
    }

    public function testParseUnencodedAtSign(): void
    {
        $parsed = UpiPayload::parse('upi://pay?pa=shop@okaxis&pn=Shop&am=10.00&cu=INR');
        self::assertSame('shop@okaxis', $parsed->payeeVpa()->value());
        self::assertSame(1000, $parsed->amount()?->paise());
    }

    public function testParseWithoutPayeeName(): void
    {
        $parsed = UpiPayload::parse('upi://pay?pa=shop@okaxis');
        self::assertNull($parsed->payeeName());
        self::assertSame('upi://pay?pa=shop%40okaxis', $parsed->toUri());
    }

    #[DataProvider('invalidUris')]
    public function testParseRejects(string $uri): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::parse($uri);
    }

    public static function invalidUris(): array
    {
        return [
            'not upi scheme' => ['https://example.com/pay?pa=shop@okaxis'],
            'not pay host' => ['upi://collect?pa=shop@okaxis'],
            'missing pa' => ['upi://pay?pn=Shop'],
            'invalid pa' => ['upi://pay?pa=not-a-vpa'],
            'amount without currency' => ['upi://pay?pa=shop@okaxis&am=10.00'],
            'non-inr currency' => ['upi://pay?pa=shop@okaxis&am=10.00&cu=USD'],
            'bad amount' => ['upi://pay?pa=shop@okaxis&am=10.005&cu=INR'],
            'unknown parameter' => ['upi://pay?pa=shop@okaxis&sign=abc123'],
            'duplicate parameter' => ['upi://pay?pa=shop@okaxis&pa=other@okaxis'],
            'empty string' => [''],
        ];
    }
}
