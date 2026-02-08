<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Tests\Fixtures;

use Exception;
use Throwable;

class TestSetupException extends Exception
{
    public static function wrap(Throwable $throwable, ?string $message = null): self
    {
        /** @var self $exception */
        $exception = match ($throwable::class) {
            static::class => $throwable,
            default => new self(
                $message ?? $throwable->getMessage(),
                is_int($code = $throwable->getCode()) ? $code : 0,
                $throwable
            ),
        };

        return $exception;
    }
}
