<?php

declare(strict_types=1);

namespace Pinto\tests;

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use Pinto\Attribute\Asset\Css;
use Pinto\Attribute\Asset\Js;
use Pinto\Library\LibraryBuilder;
use Pinto\tests\fixtures\Lists\PintoListNoDefinitions;

use function Safe\realpath;

/**
 * Tests pinto enums where cases do not have definitions.
 *
 * @see PintoListNoDefinitions
 */
#[CoversMethod(\Pinto\List\ObjectListTrait::class, 'assets')]
#[CoversMethod(LibraryBuilder::class, 'expandLibraryPaths')]
final class PintoNoDefinitionsTest extends TestCase
{
    /**
     * @see PintoTestUtility::definitions()
     */
    public function testNoThemeDefinitions(): void
    {
        static::assertCount(0, PintoTestUtility::definitions(PintoListNoDefinitions::class, new \Pinto\DefinitionDiscovery()));
    }

    /**
     * @see PintoTestUtility::definitions()
     */
    public function testResourceClass(): void
    {
        static::assertNull(PintoListNoDefinitions::No_Definition_With_Assets->getClass());
    }

    public function testAssets(): void
    {
        static::assertEquals([
            new Css('styles.css'),
            new Js('app.js'),
        ], \iterator_to_array(PintoListNoDefinitions::No_Definition_With_Assets->assets()));

        static::assertEquals([
            [(new Css('styles.css'))->setPath(realpath(__DIR__ . '/fixtures/resources/css/')), [
                'css', 'component', realpath(__DIR__ . '/fixtures/resources/css/styles.css'),
            ]],
            [(new Js('app.js'))->setPath(realpath(__DIR__ . '/fixtures/resources/javascript/')), [
                'js', realpath(__DIR__ . '/fixtures/resources/javascript/app.js'),
            ]],
        ], iterator_to_array(LibraryBuilder::expandLibraryPaths(PintoListNoDefinitions::No_Definition_With_Assets)));
    }
}
