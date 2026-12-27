<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests\data;

interface Sized
{
    public int $size { get; }
}

abstract class Shape
{
    abstract public string $label { get; set; }
}

final class Box implements Sized
{
    public int $size {
        get => $this->width * 2; // reported
    }

    public string $name = '' {
        get { // reported
            return strtoupper($this->name);
        }
        set(string $value) => trim($value); // reported
    }

    public function __construct(
        public int $width,
        public string $code {
            set => strtolower($value); // reported
        },
    ) {
    }
}

final readonly class Plain implements Sized
{
    public function __construct(public int $size)
    {
    }
}
