<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload;

use NoorInfotech\UpiPayload\Exception\InvalidVpa;

/**
 * A payee Virtual Payment Address (UPI ID), e.g. "schoolfees@okhdfcbank".
 *
 * This validates the *format only*. It cannot confirm that the VPA exists
 * or belongs to a particular person or business — only the payer's UPI app
 * and the banking system can do that, at payment time.
 */
final class Vpa
{
    private readonly string $value;

    public function __construct(string $vpa)
    {
        $vpa = trim($vpa);

        // local part: letters, digits, dot, underscore, hyphen (2-64 chars)
        // handle: the PSP/bank suffix, letters and digits (2-64 chars)
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]{1,63}@[A-Za-z][A-Za-z0-9]{1,63}$/', $vpa)) {
            throw new InvalidVpa("Invalid VPA format: \"{$vpa}\". Expected something like \"name@okbank\".");
        }

        [$local, $handle] = explode('@', $vpa, 2);

        // Handles are case-insensitive; normalise so payloads are stable.
        $this->value = $local . '@' . strtolower($handle);
    }

    public static function isValid(string $vpa): bool
    {
        try {
            new self($vpa);
            return true;
        } catch (InvalidVpa) {
            return false;
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
