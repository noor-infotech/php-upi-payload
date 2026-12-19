<?php

declare(strict_types=1);

// Render a payload as a QR PNG. QR rendering is NOT part of this library —
// this example needs the suggested endroid/qr-code package:
//   composer require endroid/qr-code
// Run: php examples/qr-image.php

require __DIR__ . '/../vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use NoorInfotech\UpiPayload\UpiPayload;

$payload = UpiPayload::make()
    ->payeeVpa('examplecafe@okaxis')
    ->payeeName('Example Cafe')
    ->amount('499.50')
    ->note('Table 7')
    ->build();

$result = (new PngWriter())->write(new QrCode($payload->toUri()));
file_put_contents(__DIR__ . '/fee-qr.png', $result->getString());
echo 'Wrote fee-qr.png for ', $payload->toUri(), PHP_EOL;
