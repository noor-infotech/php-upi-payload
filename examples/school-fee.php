<?php

declare(strict_types=1);

// School fee payment payload. Fictional data.
// Run: php examples/school-fee.php

require __DIR__ . '/../vendor/autoload.php';

use NoorInfotech\UpiPayload\UpiPayload;

$payload = UpiPayload::make()
    ->payeeVpa('example.school@okhdfcbank')
    ->payeeName('Example Public School')
    ->amountPaise(1250000) // ₹12,500.00
    ->note('Term 2 fees - Class 8')
    ->reference('ADM2027-1042')
    ->build();

echo $payload->toUri(), PHP_EOL;
