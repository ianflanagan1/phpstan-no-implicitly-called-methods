<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests\data;

use IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests\data\Vendor\Handler;
use IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests\data\Vendor\Uri;
use Override;

final readonly class PlainUri implements Uri
{
    public function __construct(private string $text)
    {
    }

    #[Override]
    public function __toString(): string
    {
        return $this->text;
    }

    public function toString(): string
    {
        return $this->text;
    }

    public function get(): string
    {
        return $this->text;
    }
}

final class SendMail extends Handler
{
    #[Override]
    public function __invoke(string $message): void
    {
    }
}
