<?php
declare(strict_types=1);

namespace LokiCheckout\LumaSkinny\Test\Unit\Layout;

use LokiCheckout\LumaSkinny\Config\Config;
use LokiCheckout\LumaSkinny\Layout\LayoutHandler;
use PHPUnit\Framework\TestCase;

final class LayoutHandlerTest extends TestCase
{
    public function testAddsSkinnyHandleToEnabledLumaCheckout(): void
    {
        self::assertSame(
            ['luma_checkout_index_index', 'luma_loki_checkout_skinny'],
            $this->createLayoutHandler(true)->get(['luma_checkout_index_index'])
        );
    }

    public function testKeepsHandlesWhenDisabled(): void
    {
        self::assertSame(
            ['luma_checkout_index_index'],
            $this->createLayoutHandler(false)->get(['luma_checkout_index_index'])
        );
    }

    public function testKeepsHandlesOutsideLumaCheckout(): void
    {
        self::assertSame(
            ['checkout_index_index', 'hyva_checkout_index_index'],
            $this->createLayoutHandler(true)->get(['checkout_index_index', 'hyva_checkout_index_index'])
        );
    }

    private function createLayoutHandler(bool $enabled): LayoutHandler
    {
        $config = $this->createMock(Config::class);
        $config->method('isEnabled')->willReturn($enabled);

        return new LayoutHandler($config);
    }
}
