<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests;

use IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\NoMagicMethodsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoMagicMethodsRule>
 */
final class NoMagicMethodsRuleTest extends RuleTestCase
{
    private const string NAMED_METHOD = 'Give the class a method with a name of its own, and call that.';

    private const string DECLARED_MEMBERS = 'Declare each property and method the class has.';

    private const string PLAIN_DATA = 'Build an array of the values where they are written out, and pass the values read back to a factory method.';

    public function test_each_magic_method_but_the_constructor_is_reported_with_what_runs_it_and_what_to_do_instead(): void
    {
        $this->analyse([__DIR__ . '/data/magic-methods.php'], [
            self::magic(18, '__destruct', 'the last reference to the object going away', 'Do the work in a method with a name of its own, and call it where the object is finished with.'),
            self::magic(25, '__call', "a call of a method that isn't declared", self::DECLARED_MEMBERS),
            self::magic(33, '__callStatic', "a static call of a method that isn't declared", self::DECLARED_MEMBERS),
            self::magic(38, '__get', "reading a property that isn't accessible", self::DECLARED_MEMBERS),
            self::magic(43, '__set', "writing a property that isn't accessible", self::DECLARED_MEMBERS),
            self::magic(47, '__isset', "`isset()` or `empty()` on a property that isn't accessible", self::DECLARED_MEMBERS),
            self::magic(52, '__unset', "`unset()` on a property that isn't accessible", self::DECLARED_MEMBERS),
            self::magic(59, '__sleep', '`serialize()`', self::PLAIN_DATA),
            self::magic(64, '__wakeup', '`unserialize()`', self::PLAIN_DATA),
            self::magic(71, '__serialize', '`serialize()`', self::PLAIN_DATA),
            self::magic(79, '__unserialize', '`unserialize()`', self::PLAIN_DATA),
            self::magic(83, '__TOSTRING', 'using the object as a string', self::NAMED_METHOD),
            self::magic(88, '__invoke', 'calling the object as a function', self::NAMED_METHOD),
            self::magic(95, '__set_state', 'the code `var_export()` writes', self::PLAIN_DATA),
            self::magic(100, '__clone', '`clone`', 'Return the changed copy from a method with a name of its own, which builds a new object.'),
            self::magic(107, '__debugInfo', '`var_dump()`', self::NAMED_METHOD),
            self::magic(120, '__toString', 'using the object as a string', self::NAMED_METHOD),
            self::magic(129, '__toString', 'using the object as a string', self::NAMED_METHOD),
            self::magic(137, '__invoke', 'calling the object as a function', self::NAMED_METHOD),
            self::magic(143, '__toString', 'using the object as a string', self::NAMED_METHOD),
        ]);
    }

    public function test_the_constructor_a_method_with_an_ordinary_name_and_a_magic_one_a_package_declares_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed-methods.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoMagicMethodsRule::class);
    }

    /**
     * @return array{string, int, string}
     */
    private static function magic(int $line, string $method, string $trigger, string $fix): array
    {
        return ["`{$method}()` is a magic method: {$trigger} runs it, with no call that names it.", $line, $fix];
    }
}
