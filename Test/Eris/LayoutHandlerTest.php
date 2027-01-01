<?php
declare(strict_types=1);

namespace LokiCheckout\LumaSkinny\Test\Eris;

use Eris\Generators;
use Eris\TestTrait;
use LokiCheckout\LumaSkinny\Config\Config;
use LokiCheckout\LumaSkinny\Layout\LayoutHandler;
use PHPUnit\Framework\TestCase;

final class LayoutHandlerTest extends TestCase
{
    use TestTrait;

    public function testSkinnyHandleIsOnlyAppendedToAnEnabledLumaCheckout(): void
    {
        $handle = Generators::elements(
            'default',
            'checkout_index_index',
            'checkout_cart_index',
            'luma_checkout_cart_index',
            'luma_checkout_index_index',
            'hyva_checkout_index_index',
        );

        $this->forAll(Generators::seq($handle), Generators::bool())
            ->then(function (array $handles, bool $enabled): void {
                $config = $this->createMock(Config::class);
                $config->method('isEnabled')->willReturn($enabled);
                $expected = $handles;
                if ($enabled && in_array('luma_checkout_index_index', $handles, true)) {
                    $expected[] = 'luma_loki_checkout_skinny';
                }

                self::assertSame($expected, (new LayoutHandler($config))->get($handles));
            });
    }
}
