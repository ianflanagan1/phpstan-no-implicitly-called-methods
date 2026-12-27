<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoImplicitlyCalledMethods\Tests;

use IanFlanagan\PhpstanRules\NoImplicitlyCalledMethods\NoImplicitlyCalledInterfacesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoImplicitlyCalledInterfacesRule>
 */
final class NoImplicitlyCalledInterfacesRuleTest extends RuleTestCase
{
    private const string LOOP = 'Give the class a method that returns a list, or a generator where the items are too many to hold at once, and loop over what it returns.';

    private const string COUNT = 'Give the class a method with a name of its own, such as `size()`, and call that.';

    private const string JSON = 'Build an array of the values where they are written out, and encode that.';

    public function test_each_interface_is_reported_where_it_is_taken_on_unless_a_package_did_so(): void
    {
        $this->analyse([__DIR__.'/data/interfaces.php'], [
            self::interface(19, 'JsonSerializable', '`json_encode()`', self::JSON),
            self::interface(32, 'ArrayAccess', '`$object[…]`', 'Give the class methods with names of their own, such as `get($key)`, and call those.'),
            self::interface(32, 'Countable', '`count()`', self::COUNT),
            self::interface(32, 'IteratorAggregate', '`foreach`', self::LOOP),
            self::interface(36, 'Iterator', '`foreach`', self::LOOP),
            self::interface(40, 'Iterator', '`foreach`', self::LOOP),
            self::interface(44, 'JsonSerializable', '`json_encode()`', self::JSON),
            self::interface(55, 'Countable', '`count()`', self::COUNT),
            self::interface(63, 'Countable', '`count()`', self::COUNT),
            self::interface(75, 'JsonSerializable', '`json_encode()`', self::JSON),
        ]);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__.'/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoImplicitlyCalledInterfacesRule::class);
    }

    /**
     * @return array{string, int, string}
     */
    private static function interface(int $line, string $interface, string $trigger, string $fix): array
    {
        return ["`{$interface}` lets {$trigger} run the class's code, with no call that names it.", $line, $fix];
    }
}
