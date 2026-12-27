<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoMagicMethodsOrPropertyHooks;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\ClassPropertyNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each property hook with a body. Reading or writing the property runs it, and looks the
 * same as reading or writing one with no hook. One with no body, as an interface declares a
 * property with, runs nothing.
 *
 * @implements Rule<ClassPropertyNode>
 */
final readonly class NoPropertyHooksRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return ClassPropertyNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $errors = [];

        foreach ($node->getHooks() as $hook) {
            if ($hook->body === null) {
                continue;
            }

            $isGet = $hook->name->toLowerString() === 'get';

            $errors[] = RuleErrorBuilder::message(sprintf(
                '`$%s` has a `%s` hook, so %s the property runs code that nothing there shows.',
                $node->getName(),
                $hook->name->toLowerString(),
                $isGet ? 'reading' : 'writing',
            ))
                ->identifier('noMagicMethodsOrPropertyHooks.propertyHook')
                ->line($hook->getStartLine())
                ->tip($isGet
                    ? 'Work the value out in a method, and call that.'
                    : 'Check or change the value before it is stored: in a factory method, or in a method that is called to change it.')
                ->build();
        }

        return $errors;
    }
}
