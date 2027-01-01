<?php
declare(strict_types=1);

namespace LokiCheckout\LumaSkinny\Test\Integration;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Module\Manager;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

final class ModuleTest extends TestCase
{
    public function testModuleAndItsDependenciesAreRegisteredAndEnabled(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $registrar = $objectManager->get(ComponentRegistrar::class);
        $moduleManager = $objectManager->get(Manager::class);
        self::assertInstanceOf(ComponentRegistrar::class, $registrar);
        self::assertInstanceOf(Manager::class, $moduleManager);

        foreach (['LokiCheckout_LumaSkinny', 'LokiCheckout_Core', 'Loki_Components', 'Magento_Config',
            'Magento_Store'] as $name) {
            self::assertNotNull($registrar->getPath(ComponentRegistrar::MODULE, $name));
            self::assertTrue($moduleManager->isEnabled($name));
        }
    }
}
