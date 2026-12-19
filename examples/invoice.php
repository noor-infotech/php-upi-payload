<?php

declare(strict_types=1);

// Invoice payment payload, reference = invoice number. Fictional data.
// Run: php examples/invoice.php

require __DIR__ . '/../vendor/autoload.php';

use NoorInfotech\UpiPayload\UpiPayload;

$payload = UpiPayload::make()
    ->payeeVpa('example.traders@okicici')
    ->payeeName('Example Traders')
    ->amount('1180.00')
    ->note('Invoice payment')
    ->reference('INV-2027-001')
    ->merchantCode('5411')
    ->build();

echo $payload->toUri(), PHP_EOL;

// And back again:
$parsed = UpiPayload::parse($payload->toUri());
echo 'Reference: ', $parsed->reference(), ' Amount (paise): ', $parsed->amount()?->paise(), PHP_EOL;
