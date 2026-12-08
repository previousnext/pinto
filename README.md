# Pinto

[![Latest Stable Version](https://poser.pugx.org/previousnext/pinto/v)](https://packagist.org/packages/previousnext/pinto)
[![Total Downloads](https://poser.pugx.org/previousnext/pinto/downloads)](https://packagist.org/packages/previousnext/pinto)
[![Codecov](https://img.shields.io/codecov/c/github/previousnext/pinto)][code-coverage]
[![GitHub branch checks state](https://img.shields.io/github/checks-status/previousnext/pinto/main)][ci]
[![License](https://poser.pugx.org/previousnext/pinto/license)](https://packagist.org/packages/previousnext/pinto)

Pinto turns a design system's components into typed PHP objects. Each component becomes a **theme object**: a class whose constructor or factory takes the component's data and whose build method returns something a renderer can print. Templates, CSS and JS for the component are declared with attributes on the same class.

This package is framework-agnostic. It holds the attributes, the discovery logic and the build pipeline. The [Pinto Drupal module](https://www.drupal.org/project/pinto) wires it into Drupal's theme registry and library system, and is where most projects start.

```shell
composer require previousnext/pinto
```

Requires PHP 8.2 or later.

## Concepts

- **Theme object.** A class representing one component, such as a card or a button. It usually uses `ObjectTrait`, and has one build method, `__invoke()` by default, or the method marked `#[Pinto\Attribute\Build]`.
- **Object list.** A PHP enum implementing `ObjectListInterface`. Each case is one component, linked to its theme object with `#[Definition(SomeObject::class)]`. The enum tells Pinto where templates, CSS and JS live.
- **Slots.** The named values a theme object passes to its template. `#[Pinto\Attribute\ObjectType\Slots]` declares them, and the build method fills them on a `Pinto\Slots\Build`.
- **Mapping.** `PintoMapping` links every theme object to its enum case, slot definition and build method. The framework integration builds it by discovery, and each theme object returns it from `pintoMapping()`.

## Example

An object list with one component:

```php
use Pinto\Attribute\Definition;
use Pinto\List\ObjectListInterface;
use Pinto\List\ObjectListTrait;

enum Components: string implements ObjectListInterface
{
    use ObjectListTrait;

    #[Definition(Card::class)]
    case Card = 'card';

    public function templateDirectory(): string
    {
        return __DIR__ . '/../templates';
    }

    public function cssDirectory(): string
    {
        return __DIR__ . '/../css';
    }

    public function jsDirectory(): string
    {
        return __DIR__ . '/../js';
    }
}
```

The theme object:

```php
use Pinto\Attribute\Asset\Css;
use Pinto\Attribute\ObjectType\Slots;
use Pinto\Object\ObjectTrait;
use Pinto\PintoMapping;
use Pinto\Slots\Build;

#[Css('card.css')]
#[Slots]
final class Card
{
    use ObjectTrait;

    public function __construct(
        public readonly string $title,
        public readonly ?string $body = null,
    ) {
    }

    public function __invoke(): mixed
    {
        return $this->pintoBuild(fn (Build $build): Build => $build
            ->set('title', $this->title)
            ->set('body', $this->body)
        );
    }

    private function pintoMapping(): PintoMapping
    {
        // Return the mapping your framework integration builds.
    }
}
```

Calling `(new Card('Hello'))()` builds the `card` template with `title` and `body` slots and attaches `css/card.css`. The template name is the enum case's value (or its name, for a pure enum) with underscores replaced by hyphens.

Put all components in one directory by using `SingleDirectoryObjectListTrait` and implementing `directory()` in place of the three directory methods.

## Slots

`#[Slots]` can go on the theme object class, on one of its public methods, on the enum case, or on the enum. Pinto checks them in that order and uses the first it finds. On the enum, it applies to every case.

Without arguments, Pinto reads the slots from method parameters: the constructor when the attribute is on a class or enum, or the method it's on. When the attribute is on the enum, pass `method: 'create'` to read them from a named factory method on the theme object instead of its constructor. A parameter's default value becomes the slot's default. A slot with no default must be set by the build method, or the build throws `Pinto\Exception\Slots\BuildValidation`.

To declare slots explicitly, pass `slots:` (the attribute only accepts named arguments). Each entry can be:

- a string slot name
- an enum case, which becomes one slot
- an enum class-string, which adds a slot for every case
- a `Pinto\Slots\Slot` object, which is the only way to give an explicitly declared slot a default value

With `bindPromotedProperties: true`, Pinto fills any slot the build method left empty from the public promoted constructor property of the same name. It can't be combined with `slots:`.

When `#[Slots]` sits on the enum rather than the theme object, the theme object can adjust what it inherits:

- `#[Pinto\Slots\Attribute\RenameSlot(original: 'title', new: 'heading')]` renames a slot for the template. The build method still sets `title`.
- `#[Pinto\Slots\Attribute\ModifySlots(add: ['footer'])]` appends slots.

Set a slot's value to another theme object and Pinto builds it for you.

## Assets and dependencies

`#[Css]` and `#[Js]` take a path relative to the enum's `cssDirectory()` or `jsDirectory()`. The path can be a glob: the default `*.css` and `*.js` pick up every file in the directory. A path that matches nothing throws, unless you pass `silenceNoMatches: true`. Use `#[ExternalCss]` and `#[ExternalJs]` for URLs.

Pinto reads asset attributes from the theme object, or from the enum case if the case has no theme object. If it finds none, it uses the ones on the enum.

`#[DependencyOn]` makes one component's library depend on another. Pass an enum case (`dependency: Components::Button`) or a library name string (`dependency: 'core/drupal'`). On the enum it applies to every case. Repeat the attribute for more than one dependency.

## Canonical products

A project can extend a theme object from a shared design system and have every call to the base class's factory return the project's version. Use `CanonicalFactoryTrait` on the base class and mark the child with `#[Pinto\CanonicalProduct\Attribute\CanonicalProduct]`. `Base::factoryCreate(...)` then returns the child. Two children claiming the same base throws `PintoMultipleCanonicalProduct`.

## Development

```shell
composer install
./vendor/bin/phpunit
./vendor/bin/phpstan analyse
make fix                 # apply PHP CS Fixer
make code-coverage-local # HTML report in coverage-html/
```

CI runs PHP CS Fixer, PHPStan and PHPUnit on PHP 8.2 to 8.4. The fixtures in `tests/fixtures` show every supported attribute combination and are the best reference for edge cases.

[ci]: https://github.com/previousnext/pinto/actions
[code-coverage]: https://app.codecov.io/gh/previousnext/pinto
