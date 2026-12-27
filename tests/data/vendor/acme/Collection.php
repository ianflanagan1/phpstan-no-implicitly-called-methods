<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoImplicitlyCalledMethods\Tests\data\Vendor;

use Countable;
use IteratorAggregate;

/**
 * @extends IteratorAggregate<int, string>
 */
interface Collection extends Countable, IteratorAggregate
{
}
