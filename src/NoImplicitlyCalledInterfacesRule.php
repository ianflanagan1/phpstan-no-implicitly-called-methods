<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoImplicitlyCalledMethods;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports a class, enum or interface that takes on one of PHP's interfaces whose methods PHP runs
 * with no call that names them. One that gets it from a class or interface above it is left alone:
 * where that is the project's own, it is reported there, and where it is a package's, the package
 * decided on it.
 *
 * @implements Rule<InClassNode>
 */
final readonly class NoImplicitlyCalledInterfacesRule implements Rule
{
    private const string LOOP = 'Give the class a method that returns a list, or a generator where the items are too many to hold at once, and loop over what it returns.';

    /**
     * What makes PHP run each interface's methods, and what to do instead
     */
    private const array INTERFACES = [
        'ArrayAccess' => ['`$object[…]`', 'Give the class methods with names of their own, such as `get($key)`, and call those.'],
        'Countable' => ['`count()`', 'Give the class a method with a name of its own, such as `size()`, and call that.'],
        'Iterator' => ['`foreach`', self::LOOP],
        'IteratorAggregate' => ['`foreach`', self::LOOP],
        'JsonSerializable' => ['`json_encode()`', 'Build an array of the values where they are written out, and encode that.'],
        'Serializable' => ['`serialize()` or `unserialize()`', 'Build an array of the values where they are written out, and pass the values read back to a factory method.'],
    ];

    #[Override]
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $class = $node->getClassReflection();
        $declaration = $node->getOriginalNode();
        $errors = [];

        foreach (self::INTERFACES as $interface => [$trigger, $fix]) {
            if (! self::has($class, $interface) || self::isInherited($class, $interface)) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message(sprintf('`%s` lets %s run the class\'s code, with no call that names it.', $interface, $trigger))
                ->identifier('noImplicitlyCalledMethods.interface')
                ->line($declaration->name?->getStartLine() ?? $declaration->getStartLine())
                ->tip($fix)
                ->build();
        }

        return $errors;
    }

    /**
     * Whether a parent class, or an interface that isn't PHP's own, already has the interface.
     * One of PHP's that extends it, such as SeekableIterator, is as much the class's choice.
     */
    private static function isInherited(ClassReflection $class, string $interface): bool
    {
        foreach ($class->getParents() as $parent) {
            if (self::has($parent, $interface)) {
                return true;
            }
        }

        foreach ($class->getInterfaces() as $above) {
            if (! $above->isBuiltin() && self::has($above, $interface)) {
                return true;
            }
        }

        return false;
    }

    private static function has(ClassReflection $class, string $interface): bool
    {
        return array_key_exists($interface, $class->getInterfaces());
    }
}
