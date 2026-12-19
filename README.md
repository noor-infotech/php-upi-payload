# php-upi-payload

Build and parse validated **UPI payment payloads** (`upi://pay?...`) in plain
PHP — VPA validation, paise-exact amounts, correct encoding, zero
dependencies, no framework required.

By [Noor Infotech & Software Solutions](https://noorinfotech.co.in),
Malegaon, India. Pairs naturally with
[php-gst-invoice](https://github.com/noor-infotech/php-gst-invoice):
calculate the invoice, then collect it via UPI.

## Install

```bash
composer require noor-infotech/php-upi-payload
```

Requires PHP 8.2+.

## 30-second example

```php
use NoorInfotech\UpiPayload\UpiPayload;

$payload = UpiPayload::make()
    ->payeeVpa('example.school@okhdfcbank')
    ->payeeName('Example Public School')
    ->amountPaise(1250000)              // ₹12,500.00 — paise, never floats
    ->note('Term 2 fees - Class 8')
    ->reference('ADM2027-1042')         // your reconciliation reference
    ->build();

echo $payload->toUri();
// upi://pay?pa=example.school%40okhdfcbank&pn=Example%20Public%20School&am=12500.00&cu=INR&tn=Term%202%20fees%20-%20Class%208&tr=ADM2027-1042
```

Turn that string into a QR code with any QR library, or use it directly as a
tappable link on mobile. QR rendering is intentionally **not** built in —
the core stays dependency-free. With
[endroid/qr-code](https://github.com/endroid/qr-code) (suggested, not required):

```php
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

$result = (new PngWriter())->write(new QrCode($payload->toUri()));
file_put_contents('fee-qr.png', $result->getString());
```

## More examples

Café table payment (amount as an exact decimal string):

```php
$payload = UpiPayload::make()
    ->payeeVpa('examplecafe@okaxis')
    ->payeeName('Example Cafe')
    ->amount('499.50')
    ->note('Table 7')
    ->build();
```

Invoice payment (reference = invoice number):

```php
$payload = UpiPayload::make()
    ->payeeVpa('example.traders@okicici')
    ->payeeName('Example Traders')
    ->amount('1180.00')
    ->note('Invoice payment')
    ->reference('INV-2027-001')
    ->merchantCode('5411')
    ->build();
```

Parsing an existing payload back (strict — unknown parameters are rejected,
never silently dropped):

```php
$parsed = UpiPayload::parse($uri);
$parsed->payeeVpa()->value();   // 'example.school@okhdfcbank'
$parsed->amount()?->paise();    // 1250000
```

Runnable versions are in [`examples/`](examples/).

## Parameters

| Field | Builder method | Meaning |
|---|---|---|
| `pa` | `payeeVpa()` | Payee VPA (UPI ID), format-validated. Required. |
| `pn` | `payeeName()` | Payee name shown to the payer. Required when building. |
| `am` | `amountPaise()` / `amount()` | Amount. Paise int, or exact decimal string. |
| `cu` | — | Currency, always `INR`, emitted whenever an amount is set. |
| `tn` | `note()` | Transaction note, max 80 characters. |
| `tr` | `reference()` | Your transaction reference, max 35 chars. Make it unique. |
| `mc` | `merchantCode()` | Merchant category code, 4 digits, if you have one. |
| `mode` | `mode()` | Initiation mode, 2 digits, merchant-optional. |
| `purpose` | `purpose()` | Purpose code, 2 digits, merchant-optional. |

## Validation rules

- **Amounts are integer paise internally.** `amount('10.005')`, zero,
  negative and comma-formatted amounts are rejected — money is never
  silently rounded, and floats never touch it.
- **VPA format** is checked (`name@handle`); the handle is lowercased so
  payloads are stable. Format only — this cannot confirm a VPA exists.
- **Encoding** is RFC 3986 (`rawurlencode`) with a fixed parameter order,
  so the same input always produces the same payload string. Hindi/Urdu
  payee names and notes encode correctly.
- Invalid input throws typed exceptions: `InvalidVpa`, `InvalidAmount`,
  `InvalidPayload` (all extend `InvalidArgumentException`).

## What this does not do

- **No payment gateway, no payment confirmation, no webhooks, no refunds,
  no collect requests.** A payload asks the payer's UPI app to pay; it
  cannot tell you whether they did. If you need confirmation, use a
  payment aggregator or reconcile against your bank statement using the
  `tr` reference.
- **Not affiliated with NPCI**, any bank, or any UPI app. "UPI" is used
  descriptively for the public payload format.
- Never trust an amount or reference that came from the browser — build
  payloads server-side from your own records. Do not use this library to
  impersonate another business; payee name and VPA must be your own.

## Roadmap

- v0.2: WhatsApp share link helper for a payload; Laravel validation rule
  for VPAs (separate optional package if it grows).

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Security reports:
[SECURITY.md](SECURITY.md).

## Licence

MIT — see [LICENSE](LICENSE).

Built by Noor Infotech, Malegaon — school ERP, custom software and web
platforms since 2010. Questions about a project?
[Book a free consultation](https://noorinfotech.co.in).
