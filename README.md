# Pinto

[![Latest Stable Version](https://poser.pugx.org/previousnext/pinto/v)](https://packagist.org/packages/previousnext/pinto)
[![Total Downloads](https://poser.pugx.org/previousnext/pinto/downloads)](https://packagist.org/packages/previousnext/pinto)
[![Codecov](https://img.shields.io/codecov/c/github/previousnext/pinto)][code-coverage]
[![GitHub branch checks state](https://img.shields.io/github/checks-status/previousnext/pinto/main)][ci]
[![License](https://poser.pugx.org/previousnext/pinto/license)](https://packagist.org/packages/previousnext/pinto)

Pinto turns a design system's components into typed PHP objects. Each component is a **theme object**: a class that takes the component's data and builds it into something a renderer can print. Its slots, template and CSS/JS are declared with attributes on the class.

This package is the framework-agnostic library: attributes, discovery and the build pipeline. The [Pinto Drupal module](https://www.drupal.org/project/pinto) builds on it to give Drupal render arrays, libraries and theme registry entries. Most projects install the module, which requires this package.

## Documentation

See the [Pinto documentation site](https://pinto.docs.contrib.social/). Start with the [quick start](https://pinto.docs.contrib.social/quick-start), then [components](https://pinto.docs.contrib.social/components) for slots and [assets](https://pinto.docs.contrib.social/components/assets).

To use the library on its own:

```shell
composer require previousnext/pinto
```

Requires PHP 8.2 or later.

## Canonical products

A project can extend a theme object from a shared design system and have every call to the base class's factory return the project's version. Use `Pinto\CanonicalProduct\CanonicalFactoryTrait` on the base class and mark the child with `#[Pinto\CanonicalProduct\Attribute\CanonicalProduct]`. `Base::factoryCreate(...)` then returns the child. Two children claiming the same base throws `PintoMultipleCanonicalProduct`.

## Development

```shell
composer install
./vendor/bin/phpunit
./vendor/bin/phpstan analyse
make fix                 # apply PHP CS Fixer
make code-coverage-local # HTML report in coverage-html/
```

CI runs PHP CS Fixer, PHPStan and PHPUnit on PHP 8.2 to 8.4. `tests/fixtures` has an example of every supported attribute combination, which is the quickest way to check an edge case.

[ci]: https://github.com/previousnext/pinto/actions
[code-coverage]: https://app.codecov.io/gh/previousnext/pinto
