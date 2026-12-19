<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload;

/**
 * An immutable, validated UPI payment payload (`upi://pay?...`).
 *
 * Build one with UpiPayload::make(), turn it into a QR code or a tappable
 * link with toUri(), and read an existing payload back with parse().
 *
 * This library only *builds and parses payload strings*. It does not move
 * money, confirm payments, or talk to any bank, gateway or NPCI system.
 */
final class UpiPayload
{
    public const CURRENCY = 'INR';

    public function __construct(
        private readonly Vpa $payeeVpa,
        private readonly ?string $payeeName = null,
        private readonly ?Amount $amount = null,
        private readonly ?string $note = null,
        private readonly ?string $reference = null,
        private readonly ?string $merchantCode = null,
        private readonly ?string $mode = null,
        private readonly ?string $purpose = null,
    ) {
    }

    public static function make(): UpiPayloadBuilder
    {
        return new UpiPayloadBuilder();
    }

    /** Parse an existing `upi://pay?...` URI back into a validated payload. */
    public static function parse(string $uri): self
    {
        return UpiPayloadParser::parse($uri);
    }

    public function payeeVpa(): Vpa
    {
        return $this->payeeVpa;
    }

    public function payeeName(): ?string
    {
        return $this->payeeName;
    }

    public function amount(): ?Amount
    {
        return $this->amount;
    }

    public function note(): ?string
    {
        return $this->note;
    }

    public function reference(): ?string
    {
        return $this->reference;
    }

    public function merchantCode(): ?string
    {
        return $this->merchantCode;
    }

    public function mode(): ?string
    {
        return $this->mode;
    }

    public function purpose(): ?string
    {
        return $this->purpose;
    }

    /**
     * The payload as a URI, parameters in a fixed order and RFC 3986
     * encoded, so the same input always produces the same string.
     * `cu=INR` is emitted whenever an amount is present, as the UPI
     * specification requires.
     */
    public function toUri(): string
    {
        $params = ['pa' => $this->payeeVpa->value()];

        if ($this->payeeName !== null) {
            $params['pn'] = $this->payeeName;
        }
        if ($this->amount !== null) {
            $params['am'] = $this->amount->format();
            $params['cu'] = self::CURRENCY;
        }
        if ($this->note !== null) {
            $params['tn'] = $this->note;
        }
        if ($this->reference !== null) {
            $params['tr'] = $this->reference;
        }
        if ($this->merchantCode !== null) {
            $params['mc'] = $this->merchantCode;
        }
        if ($this->mode !== null) {
            $params['mode'] = $this->mode;
        }
        if ($this->purpose !== null) {
            $params['purpose'] = $this->purpose;
        }

        $query = implode('&', array_map(
            static fn (string $key, string $value): string => $key . '=' . rawurlencode($value),
            array_keys($params),
            array_values($params),
        ));

        return 'upi://pay?' . $query;
    }

    public function __toString(): string
    {
        return $this->toUri();
    }
}
