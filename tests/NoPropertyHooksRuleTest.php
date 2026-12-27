<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\Tests;

use IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks\NoPropertyHooksRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\RequiresPhp;

/**
 * @extends RuleTestCase<NoPropertyHooksRule>
 */
final class NoPropertyHooksRuleTest extends RuleTestCase
{
    #[RequiresPhp('>= 8.4.0')]
    public function test_each_hook_with_a_body_is_reported_and_one_that_only_declares_a_property_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/hooks.php'], [
            self::get(20, 'size'),
            self::get(24, 'name'),
            self::set(27, 'name'),
            self::set(33, 'code'),
        ]);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoPropertyHooksRule::class);
    }

    /**
     * @return array{string, int, string}
     */
    private static function get(int $line, string $property): array
    {
        return ["`\${$property}` has a `get` hook, so reading the property runs code that nothing there shows.", $line, 'Work the value out in a method, and call that.'];
    }

    /**
     * @return array{string, int, string}
     */
    private static function set(int $line, string $property): array
    {
        return ["`\${$property}` has a `set` hook, so writing the property runs code that nothing there shows.", $line, 'Check or change the value before it is stored: in a factory method, or in a method that is called to change it.'];
    }
}
