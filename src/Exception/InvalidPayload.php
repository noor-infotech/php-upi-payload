<?php

declare(strict_types=1);

namespace NoorInfotech\UpiPayload\Exception;

use InvalidArgumentException;

/** Thrown when a payload field or a parsed URI is invalid. */
final class InvalidPayload extends InvalidArgumentException
{
}
