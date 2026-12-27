<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each magic method but the constructor. PHP runs one with no call that names it, so a
 * reader of the code that sets it off can't see that it runs. One that a package's interface or
 * class declares is left alone, since the package decided on it.
 *
 * @implements Rule<InClassMethodNode>
 */
final readonly class NoMagicMethodsRule implements Rule
{
    private const string NAMED_METHOD = 'Give the class a method with a name of its own, and call that.';

    private const string DECLARED_MEMBERS = 'Declare each property and method the class has.';

    private const string PLAIN_DATA = 'Build an array of the values where they are written out, and pass the values read back to a factory method.';

    /**
     * What makes PHP run each method, and what to do instead, by its name in lower case
     */
    private const array MAGIC = [
        '__call' => ['a call of a method that isn\'t declared', self::DECLARED_MEMBERS],
        '__callstatic' => ['a static call of a method that isn\'t declared', self::DECLARED_MEMBERS],
        '__clone' => ['`clone`', 'Return the changed copy from a method with a name of its own, which builds a new object.'],
        '__debuginfo' => ['`var_dump()`', self::NAMED_METHOD],
        '__destruct' => ['the last reference to the object going away', 'Do the work in a method with a name of its own, and call it where the object is finished with.'],
        '__get' => ['reading a property that isn\'t accessible', self::DECLARED_MEMBERS],
        '__invoke' => ['calling the object as a function', self::NAMED_METHOD],
        '__isset' => ['`isset()` or `empty()` on a property that isn\'t accessible', self::DECLARED_MEMBERS],
        '__serialize' => ['`serialize()`', self::PLAIN_DATA],
        '__set' => ['writing a property that isn\'t accessible', self::DECLARED_MEMBERS],
        '__set_state' => ['the code `var_export()` writes', self::PLAIN_DATA],
        '__sleep' => ['`serialize()`', self::PLAIN_DATA],
        '__tostring' => ['using the object as a string', self::NAMED_METHOD],
        '__unserialize' => ['`unserialize()`', self::PLAIN_DATA],
        '__unset' => ['`unset()` on a property that isn\'t accessible', self::DECLARED_MEMBERS],
        '__wakeup' => ['`unserialize()`', self::PLAIN_DATA],
    ];

    #[Override]
    public function getNodeType(): string
    {
        return InClassMethodNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $name = $node->getOriginalNode()->name->toString();
        $magic = self::MAGIC[strtolower($name)] ?? null;

        if ($magic === null || self::isDeclaredByAPackage($node->getClassReflection(), $name)) {
            return [];
        }

        [$trigger, $fix] = $magic;

        return [
            RuleErrorBuilder::message(sprintf('`%s()` is a magic method: %s runs it, with no call that names it.', $name, $trigger))
                ->identifier('noMagicMethodsOrPropertyHooks.magicMethod')
                ->line($node->getOriginalNode()->name->getStartLine())
                ->tip($fix)
                ->build(),
        ];
    }

    /**
     * Whether a package's class or interface above this one asks for the method: it declares it, or
     * inherits it from an interface such as Stringable. One it inherits from a class of PHP's, such as
     * Exception, doesn't count. Nor does a polyfill package's copy of Stringable, which PHPStan 2.4.0
     * reads in place of PHP's.
     */
    private static function isDeclaredByAPackage(ClassReflection $class, string $method): bool
    {
        foreach ([...$class->getParents(), ...array_values($class->getInterfaces())] as $ancestor) {
            if ($ancestor->isBuiltin() || $ancestor->getName() === 'Stringable' || ! $ancestor->hasNativeMethod($method)) {
                continue;
            }

            if (! str_contains(str_replace('\\', '/', $ancestor->getFileName() ?? ''), '/vendor/')) {
                continue;
            }

            $declaring = $ancestor->getNativeMethod($method)->getDeclaringClass();

            if ($declaring->isInterface() || ! $declaring->isBuiltin()) {
                return true;
            }
        }

        return false;
    }
}
