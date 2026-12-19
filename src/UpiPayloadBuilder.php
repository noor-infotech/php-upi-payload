<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload;

use NoorInfotech\UpiPayload\Exception\InvalidPayload;

/**
 * Fluent builder for UpiPayload. Payee VPA and payee name are required —
 * a payment screen that cannot show who is being paid is a support ticket
 * (and a phishing risk) waiting to happen.
 */
final class UpiPayloadBuilder
{
    private ?Vpa $payeeVpa = null;
    private ?string $payeeName = null;
    private ?Amount $amount = null;
    private ?string $note = null;
    private ?string $reference = null;
    private ?string $merchantCode = null;
    private ?string $mode = null;
    private ?string $purpose = null;

    public function payeeVpa(string|Vpa $vpa): self
    {
        $this->payeeVpa = $vpa instanceof Vpa ? $vpa : new Vpa($vpa);
        return $this;
    }

    public function payeeName(string $name): self
    {
        $name = trim($name);
        if ($name === '' || mb_strlen($name) > 99) {
            throw new InvalidPayload('Payee name must be 1-99 characters.');
        }
        $this->payeeName = $name;
        return $this;
    }

    /** Amount in paise — the float-proof way: ₹499.50 is 49950. */
    public function amountPaise(int $paise): self
    {
        $this->amount = Amount::fromPaise($paise);
        return $this;
    }

    /** Amount as an exact decimal string in rupees, e.g. "499.50". */
    public function amount(string $rupees): self
    {
        $this->amount = Amount::fromRupees($rupees);
        return $this;
    }

    /** Transaction note shown to the payer (`tn`, max 80 characters). */
    public function note(string $note): self
    {
        $note = trim($note);
        if ($note === '' || mb_strlen($note) > 80) {
            throw new InvalidPayload('Transaction note must be 1-80 characters.');
        }
        $this->note = $note;
        return $this;
    }

    /**
     * Your transaction reference (`tr`, max 35 chars: letters, digits,
     * dot, underscore, hyphen) — e.g. an invoice or admission number.
     * This is how you reconcile a payment later, so make it unique.
     */
    public function reference(string $reference): self
    {
        if (!preg_match('/^[A-Za-z0-9._-]{1,35}$/', $reference)) {
            throw new InvalidPayload(
                'Transaction reference must be 1-35 characters of letters, digits, dot, underscore or hyphen.'
            );
        }
        $this->reference = $reference;
        return $this;
    }

    /** Merchant category code (`mc`, exactly 4 digits), if you have one. */
    public function merchantCode(string $code): self
    {
        if (!preg_match('/^\d{4}$/', $code)) {
            throw new InvalidPayload('Merchant code must be exactly 4 digits.');
        }
        $this->merchantCode = $code;
        return $this;
    }

    /** Initiation mode (`mode`, 2 digits) — merchant-optional, see NPCI spec. */
    public function mode(string $mode): self
    {
        if (!preg_match('/^\d{2}$/', $mode)) {
            throw new InvalidPayload('Mode must be exactly 2 digits.');
        }
        $this->mode = $mode;
        return $this;
    }

    /** Purpose code (`purpose`, 2 digits) — merchant-optional, see NPCI spec. */
    public function purpose(string $purpose): self
    {
        if (!preg_match('/^\d{2}$/', $purpose)) {
            throw new InvalidPayload('Purpose must be exactly 2 digits.');
        }
        $this->purpose = $purpose;
        return $this;
    }

    public function build(): UpiPayload
    {
        if ($this->payeeVpa === null) {
            throw new InvalidPayload('Payee VPA is required: call payeeVpa() before build().');
        }
        if ($this->payeeName === null) {
            throw new InvalidPayload('Payee name is required: call payeeName() before build().');
        }

        return new UpiPayload(
            payeeVpa: $this->payeeVpa,
            payeeName: $this->payeeName,
            amount: $this->amount,
            note: $this->note,
            reference: $this->reference,
            merchantCode: $this->merchantCode,
            mode: $this->mode,
            purpose: $this->purpose,
        );
    }
}
