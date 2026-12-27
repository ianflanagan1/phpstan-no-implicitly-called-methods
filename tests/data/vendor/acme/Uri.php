<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests\data\Vendor;

use RuntimeException;
use Stringable;

interface Uri extends Stringable
{
}

abstract class Handler
{
    abstract public function __invoke(string $message): void;
}

abstract class Failure extends RuntimeException
{
}
