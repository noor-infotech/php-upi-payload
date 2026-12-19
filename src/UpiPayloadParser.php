<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload;

use NoorInfotech\UpiPayload\Exception\InvalidAmount;
use NoorInfotech\UpiPayload\Exception\InvalidPayload;
use NoorInfotech\UpiPayload\Exception\InvalidVpa;

/**
 * Parses an existing `upi://pay?...` URI back into a validated UpiPayload.
 *
 * Strict on purpose: unknown parameters are rejected rather than silently
 * dropped, because rebuilding a payload without a parameter you did not
 * understand (a signature, say) can change what the payer is asked to do.
 */
final class UpiPayloadParser
{
    private const KNOWN = ['pa', 'pn', 'am', 'cu', 'tn', 'tr', 'mc', 'mode', 'purpose'];

    public static function parse(string $uri): UpiPayload
    {
        $parts = parse_url(trim($uri));

        if ($parts === false
            || strtolower($parts['scheme'] ?? '') !== 'upi'
            || strtolower($parts['host'] ?? '') !== 'pay'
            || !isset($parts['query'])
        ) {
            throw new InvalidPayload('Not a UPI payment URI: expected "upi://pay?pa=...".');
        }

        $params = [];
        foreach (explode('&', $parts['query']) as $pair) {
            if ($pair === '') {
                continue;
            }
            [$key, $value] = array_pad(explode('=', $pair, 2), 2, '');
            $key = strtolower(rawurldecode($key));
            if (isset($params[$key])) {
                throw new InvalidPayload("Duplicate parameter \"{$key}\" in UPI payload.");
            }
            $params[$key] = rawurldecode($value);
        }

        $unknown = array_diff(array_keys($params), self::KNOWN);
        if ($unknown !== []) {
            throw new InvalidPayload(
                'Unknown UPI parameter(s): ' . implode(', ', $unknown) . '. Refusing to drop them silently.'
            );
        }

        if (!isset($params['pa']) || $params['pa'] === '') {
            throw new InvalidPayload('UPI payload is missing the payee VPA ("pa").');
        }

        try {
            $vpa = new Vpa($params['pa']);
        } catch (InvalidVpa $e) {
            throw new InvalidPayload($e->getMessage(), previous: $e);
        }

        $amount = null;
        if (isset($params['am'])) {
            try {
                $amount = Amount::fromRupees($params['am']);
            } catch (InvalidAmount $e) {
                throw new InvalidPayload($e->getMessage(), previous: $e);
            }
        }

        if (isset($params['cu']) && strtoupper($params['cu']) !== UpiPayload::CURRENCY) {
            throw new InvalidPayload('Only INR (cu=INR) payloads are supported.');
        }
        if ($amount !== null && !isset($params['cu'])) {
            throw new InvalidPayload('Payload has an amount ("am") but no currency ("cu").');
        }

        // Reuse builder validation for the optional fields. Payee name is
        // required when building, but real-world payloads sometimes omit
        // it, so parse tolerantly and construct directly.
        $builder = UpiPayload::make()->payeeVpa($vpa)->payeeName($params['pn'] ?? 'Payee');
        if ($amount !== null) {
            $builder->amountPaise($amount->paise());
        }
        if (isset($params['tn'])) {
            $builder->note($params['tn']);
        }
        if (isset($params['tr'])) {
            $builder->reference($params['tr']);
        }
        if (isset($params['mc'])) {
            $builder->merchantCode($params['mc']);
        }
        if (isset($params['mode'])) {
            $builder->mode($params['mode']);
        }
        if (isset($params['purpose'])) {
            $builder->purpose($params['purpose']);
        }
        $built = $builder->build();

        return new UpiPayload(
            payeeVpa: $built->payeeVpa(),
            payeeName: $params['pn'] ?? null,
            amount: $built->amount(),
            note: $built->note(),
            reference: $built->reference(),
            merchantCode: $built->merchantCode(),
            mode: $built->mode(),
            purpose: $built->purpose(),
        );
    }
}
