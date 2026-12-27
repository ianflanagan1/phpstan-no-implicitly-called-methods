# phpstan-no-magic-methods-or-property-hooks

Two PHPStan rules that report a magic method other than the constructor, and a property hook. PHP runs either with no call that names it, so someone reading the code that sets it off can't see that anything runs.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-magic-methods-or-property-hooks
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-magic-methods-or-property-hooks/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## Magic methods

Reported as `noMagicMethodsOrPropertyHooks.magicMethod`, in a class, interface, trait or enum, whatever the case of the name:

| Method | Do instead |
|---|---|
| `__toString`, `__invoke`, `__debugInfo` | Give the class a method with a name of its own, and call that |
| `__get`, `__set`, `__isset`, `__unset`, `__call`, `__callStatic` | Declare each property and method the class has |
| `__serialize`, `__unserialize`, `__sleep`, `__wakeup`, `__set_state` | Build an array of the values where they are written out, and pass the values read back to a factory method |
| `__clone` | Return the changed copy from a method with a name of its own |
| `__destruct` | Do the work in a method with a name of its own, and call it where the object is finished with |

Allowed:

- `__construct`
- one that a package's interface or class has (one in a file under a `vendor/` directory), such as `__toString()` in a class that implements PSR-7's `UriInterface`

PHP's own interfaces and classes don't count: a class needn't implement `Stringable`, nor an exception override `__toString()`, even one that extends a package's exception.

## Property hooks

Each `get` and `set` hook with a body, of a promoted property too, is reported as `noMagicMethodsOrPropertyHooks.propertyHook`:

```php
final class Box
{
    public int $size {
        get => $this->width * 2;   // reported: declare a method size()
    }
}
```

A hook with no body runs nothing, and is allowed. It is how an interface or abstract class declares a property, which a plain one can implement:

```php
interface Sized
{
    public int $size { get; }     // allowed
}
```

## What it doesn't reach

A method that PHP runs because of an interface the class implements, such as `JsonSerializable::jsonSerialize()`, `Countable::count()` or `ArrayAccess::offsetGet()`.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # Pint, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with Pint, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and Pint skip them.

## License

MIT
