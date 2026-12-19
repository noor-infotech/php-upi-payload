<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload\Tests;

use NoorInfotech\UpiPayload\Exception\InvalidVpa;
use NoorInfotech\UpiPayload\Vpa;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class VpaTest extends TestCase
{
    #[DataProvider('validVpas')]
    public function testValidVpas(string $input, string $expected): void
    {
        self::assertSame($expected, (new Vpa($input))->value());
        self::assertTrue(Vpa::isValid($input));
    }

    public static function validVpas(): array
    {
        return [
            'bank handle' => ['schoolfees@okhdfcbank', 'schoolfees@okhdfcbank'],
            'paytm' => ['9876543210@paytm', '9876543210@paytm'],
            'dots and hyphens' => ['cafe.corner-1@ybl', 'cafe.corner-1@ybl'],
            'handle lowercased' => ['shop@OKAXIS', 'shop@okaxis'],
            'surrounding spaces trimmed' => ['  shop@upi  ', 'shop@upi'],
        ];
    }

    #[DataProvider('invalidVpas')]
    public function testInvalidVpas(string $input): void
    {
        self::assertFalse(Vpa::isValid($input));
        $this->expectException(InvalidVpa::class);
        new Vpa($input);
    }

    public static function invalidVpas(): array
    {
        return [
            'missing at' => ['schoolfees'],
            'missing handle' => ['schoolfees@'],
            'missing local' => ['@okaxis'],
            'space inside' => ['school fees@okaxis'],
            'two ats' => ['a@b@okaxis'],
            'one char local' => ['a@okaxis'],
            'one char handle' => ['shop@o'],
            'empty' => [''],
        ];
    }
}
