<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload\Tests;

use NoorInfotech\UpiPayload\Exception\InvalidPayload;
use NoorInfotech\UpiPayload\UpiPayload;
use PHPUnit\Framework\TestCase;

final class UpiPayloadTest extends TestCase
{
    public function testMinimalPayload(): void
    {
        $uri = UpiPayload::make()
            ->payeeVpa('schoolfees@okhdfcbank')
            ->payeeName('Example Public School')
            ->build()
            ->toUri();

        self::assertSame(
            'upi://pay?pa=schoolfees%40okhdfcbank&pn=Example%20Public%20School',
            $uri,
        );
    }

    public function testSchoolFeeExample(): void
    {
        $uri = UpiPayload::make()
            ->payeeVpa('example.school@okhdfcbank')
            ->payeeName('Example Public School')
            ->amountPaise(1250000)
            ->note('Term 2 fees - Class 8')
            ->reference('ADM2027-1042')
            ->build()
            ->toUri();

        self::assertSame(
            'upi://pay?pa=example.school%40okhdfcbank&pn=Example%20Public%20School'
            . '&am=12500.00&cu=INR&tn=Term%202%20fees%20-%20Class%208&tr=ADM2027-1042',
            $uri,
        );
    }

    public function testCafeExampleWithDecimalAmount(): void
    {
        $payload = UpiPayload::make()
            ->payeeVpa('examplecafe@okaxis')
            ->payeeName('Example Cafe')
            ->amount('499.50')
            ->note('Table 7')
            ->build();

        self::assertSame(49950, $payload->amount()?->paise());
        self::assertStringContainsString('am=499.50&cu=INR', $payload->toUri());
    }

    public function testFullPayloadParameterOrder(): void
    {
        $uri = UpiPayload::make()
            ->purpose('01')
            ->mode('04')
            ->merchantCode('5411')
            ->reference('INV-2027-001')
            ->note('Invoice payment')
            ->amount('1180.00')
            ->payeeName('Example Traders')
            ->payeeVpa('example.traders@okicici')
            ->build()
            ->toUri();

        self::assertSame(
            'upi://pay?pa=example.traders%40okicici&pn=Example%20Traders&am=1180.00&cu=INR'
            . '&tn=Invoice%20payment&tr=INV-2027-001&mc=5411&mode=04&purpose=01',
            $uri,
        );
    }

    public function testEncodingOfAmpersandAndPlus(): void
    {
        $uri = UpiPayload::make()
            ->payeeVpa('shop@okaxis')
            ->payeeName('A & B Stores')
            ->note('Tea + snacks')
            ->build()
            ->toUri();

        self::assertStringContainsString('pn=A%20%26%20B%20Stores', $uri);
        self::assertStringContainsString('tn=Tea%20%2B%20snacks', $uri);
    }

    public function testHindiPayeeNameEncoding(): void
    {
        $uri = UpiPayload::make()
            ->payeeVpa('shop@okaxis')
            ->payeeName('उदाहरण दुकान')
            ->build()
            ->toUri();

        self::assertStringContainsString('pn=' . rawurlencode('उदाहरण दुकान'), $uri);
    }

    public function testNoAmountMeansNoCurrency(): void
    {
        $uri = UpiPayload::make()
            ->payeeVpa('shop@okaxis')
            ->payeeName('Shop')
            ->build()
            ->toUri();

        self::assertStringNotContainsString('cu=', $uri);
        self::assertStringNotContainsString('am=', $uri);
    }

    public function testBuildRequiresVpa(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->payeeName('Shop')->build();
    }

    public function testBuildRequiresPayeeName(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->payeeVpa('shop@okaxis')->build();
    }

    public function testNoteTooLongRejected(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->note(str_repeat('a', 81));
    }

    public function testReferenceWithSpacesRejected(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->reference('INV 001');
    }

    public function testReferenceTooLongRejected(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->reference(str_repeat('A', 36));
    }

    public function testMerchantCodeMustBeFourDigits(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->merchantCode('541');
    }

    public function testModeMustBeTwoDigits(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->mode('4');
    }

    public function testPurposeMustBeTwoDigits(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->purpose('abc');
    }

    public function testEmptyPayeeNameRejected(): void
    {
        $this->expectException(InvalidPayload::class);
        UpiPayload::make()->payeeName('   ');
    }

    public function testStringCast(): void
    {
        $payload = UpiPayload::make()
            ->payeeVpa('shop@okaxis')
            ->payeeName('Shop')
            ->build();

        self::assertSame($payload->toUri(), (string) $payload);
    }
}
