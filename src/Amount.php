<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload;

use NoorInfotech\UpiPayload\Exception\InvalidAmount;

/**
 * A UPI amount, stored as integer paise.
 *
 * Money is never handled as a float here: 0.1 + 0.2 style bugs are how
 * payment payloads end up asking for the wrong amount. Build an Amount
 * from paise (preferred) or from an exact decimal string like "499.50".
 */
final class Amount
{
    private function __construct(private readonly int $paise)
    {
        if ($paise <= 0) {
            throw new InvalidAmount('Amount must be greater than zero paise.');
        }
    }

    public static function fromPaise(int $paise): self
    {
        return new self($paise);
    }

    /**
     * Parse an exact decimal string in rupees: "499", "499.5" or "499.50".
     * More than two decimal places, signs, commas and junk are rejected —
     * silently rounding money is never the right default.
     */
    public static function fromRupees(string $rupees): self
    {
        $rupees = trim($rupees);

        if (!preg_match('/^(\d{1,13})(?:\.(\d{1,2}))?$/', $rupees, $m)) {
            throw new InvalidAmount(
                "Amount must be a positive decimal string with at most two decimal places, got \"{$rupees}\"."
            );
        }

        $paise = ((int) $m[1]) * 100 + (int) str_pad($m[2] ?? '', 2, '0');

        return new self($paise);
    }

    public function paise(): int
    {
        return $this->paise;
    }

    /** Formatted for the `am` parameter: exactly two decimals, e.g. "499.50". */
    public function format(): string
    {
        return intdiv($this->paise, 100) . '.' . str_pad((string) ($this->paise % 100), 2, '0', STR_PAD_LEFT);
    }

    public function __toString(): string
    {
        return $this->format();
    }
}
