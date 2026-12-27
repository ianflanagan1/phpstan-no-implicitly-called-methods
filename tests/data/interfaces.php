<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoImplicitlyCalledMethods\Tests\data;

use ArrayAccess;
use ArrayIterator;
use Countable;
use Generator;
use IanFlanagan\PhpstanRules\NoImplicitlyCalledMethods\Tests\data\Vendor\Collection;
use Iterator;
use IteratorAggregate;
use JsonSerializable;
use Override;
use SeekableIterator;
use Serializable;
use Stringable;

abstract class Json implements JsonSerializable // reported
{
}

final class JsonBelow extends Json
{
    #[Override]
    public function jsonSerialize(): string
    {
        return '';
    }
}

abstract class Bag implements ArrayAccess, Countable, IteratorAggregate // reported, three times
{
}

abstract class Cursor implements Iterator // reported
{
}

abstract class Seekable implements SeekableIterator // reported
{
}

enum Suit implements JsonSerializable // reported
{
    case Hearts;

    #[Override]
    public function jsonSerialize(): string
    {
        return $this->name;
    }
}

interface Sized extends Countable // reported
{
}

abstract class SizedBelow implements Sized
{
}

$anonymous = new class implements Countable { // reported
    #[Override]
    public function count(): int
    {
        return 0;
    }
};

abstract class PackageCollection implements Collection
{
}

abstract class PackageCollectionAndMore implements Collection, JsonSerializable // reported, once
{
}

abstract class Plain implements Stringable
{
    public function size(): int
    {
        return count([]);
    }

    /**
     * @return Generator<int, int>
     */
    public function items(): Generator
    {
        yield from new ArrayIterator([1]);
    }
}

abstract class Old implements Serializable // reported
{
}
