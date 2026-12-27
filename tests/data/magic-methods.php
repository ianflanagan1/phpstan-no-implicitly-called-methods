<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests\data;

use IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests\data\Vendor\Failure;
use Override;
use RuntimeException;
use Stringable;

final class Everything
{
    public function __construct(public string $name)
    {
    }

    public function __destruct() // reported
    {
    }

    /**
     * @param array<mixed> $arguments
     */
    public function __call(string $name, array $arguments): mixed // reported
    {
        return null;
    }

    /**
     * @param array<mixed> $arguments
     */
    public static function __callStatic(string $name, array $arguments): mixed // reported
    {
        return null;
    }

    public function __get(string $name): mixed // reported
    {
        return null;
    }

    public function __set(string $name, mixed $value): void // reported
    {
    }

    public function __isset(string $name): bool // reported
    {
        return false;
    }

    public function __unset(string $name): void // reported
    {
    }

    /**
     * @return list<string>
     */
    public function __sleep(): array // reported
    {
        return [];
    }

    public function __wakeup(): void // reported
    {
    }

    /**
     * @return array<mixed>
     */
    public function __serialize(): array // reported
    {
        return [];
    }

    /**
     * @param array<mixed> $data
     */
    public function __unserialize(array $data): void // reported
    {
    }

    public function __TOSTRING(): string // reported
    {
        return '';
    }

    public function __invoke(): void // reported
    {
    }

    /**
     * @param array<mixed> $properties
     */
    public static function __set_state(array $properties): object // reported
    {
        return new self('');
    }

    public function __clone(): void // reported
    {
    }

    /**
     * @return array<mixed>
     */
    public function __debugInfo(): array // reported
    {
        return [];
    }
}

interface Named extends Stringable
{
}

final readonly class ByPhpsInterfaceThroughOurs implements Named
{
    #[Override]
    public function __toString(): string // reported
    {
        return '';
    }
}

final class NotFound extends RuntimeException
{
    #[Override]
    public function __toString(): string // reported
    {
        return '';
    }
}

interface Handles
{
    public function __invoke(): void; // reported
}

final class SendFailure extends Failure
{
    #[Override]
    public function __toString(): string // reported
    {
        return '';
    }
}
