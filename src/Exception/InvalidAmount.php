<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload\Exception;

use InvalidArgumentException;

/** Thrown when an amount is zero, negative, or not an exact paise value. */
final class InvalidAmount extends InvalidArgumentException
{
}
