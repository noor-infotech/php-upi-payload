<?php

declare(strict_types=1);

// Café table payment payload. Fictional data.
// Run: php examples/cafe-table.php

require __DIR__ . '/../vendor/autoload.php';

use NoorInfotech\UpiPayload\UpiPayload;

$payload = UpiPayload::make()
    ->payeeVpa('examplecafe@okaxis')
    ->payeeName('Example Cafe')
    ->amount('499.50')
    ->note('Table 7')
    ->build();

echo $payload->toUri(), PHP_EOL;
