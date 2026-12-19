<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload\Exception;

use InvalidArgumentException;

/** Thrown when a payee VPA (UPI ID) fails format validation. */
final class InvalidVpa extends InvalidArgumentException
{
}
