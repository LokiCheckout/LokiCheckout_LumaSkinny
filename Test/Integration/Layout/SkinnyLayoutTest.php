<?php
declare(strict_types=1);

namespace LokiCheckout\LumaSkinny\Test\Integration\Layout;

use Loki\Components\Layout\LayoutHandlerComposite;
use LokiCheckout\Core\ViewModel\CheckoutState;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\View\LayoutFactory;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\QuoteFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
#[DbIsolation(true)]
final class SkinnyLayoutTest extends TestCase
{
    /**
     * The Core layout handlers end the PHP process when there is no quote.
     */
    protected function setUp(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $quoteFactory = $objectManager->get(QuoteFactory::class);
        self::assertInstanceOf(QuoteFactory::class, $quoteFactory);
        $cartRepository = $objectManager->get(CartRepositoryInterface::class);
        self::assertInstanceOf(CartRepositoryInterface::class, $cartRepository);
        $checkoutSession = $objectManager->get(CheckoutSession::class);
        self::assertInstanceOf(CheckoutSession::class, $checkoutSession);
        $checkoutState = $objectManager->get(CheckoutState::class);
        self::assertInstanceOf(CheckoutState::class, $checkoutState);

        $quote = $quoteFactory->create();
        self::assertInstanceOf(Quote::class, $quote);
        $quote->setStoreId(1);
        $cartRepository->save($quote);
        $checkoutSession->replaceQuote($quote);
        $quoteId = $quote->getId();
        self::assertIsNumeric($quoteId);
        $checkoutState->setQuoteId((int)$quoteId);
    }

    #[DataFixture('Magento/Store/_files/second_store.php')]
    #[Config('loki_checkout/luma_skinny/enable', '0', 'store', 'fixture_second_store')]
    public function testStoreViewOptOutOnlyRestoresItsOwnCheckoutLayout(): void
    {
        $storeManager = Bootstrap::getObjectManager()->get(StoreManagerInterface::class);
        self::assertInstanceOf(StoreManagerInterface::class, $storeManager);
        $previousStore = $storeManager->getStore()->getCode();
        $checkout = ['checkout_index_index', 'luma_checkout_index_index'];

        try {
            $storeManager->setCurrentStore('default');
            $this->assertSkinnyLayout($checkout, true);

            $storeManager->setCurrentStore('fixture_second_store');
            $this->assertSkinnyLayout($checkout, false);

            $storeManager->setCurrentStore('default');
            $this->assertSkinnyLayout($checkout, true);
        } finally {
            $storeManager->setCurrentStore($previousStore);
        }
    }

    public function testLumaCartDoesNotUseSkinnyLayout(): void
    {
        $this->assertSkinnyLayout(['checkout_cart_index', 'luma_checkout_cart_index'], false);
    }

    public function testNonLumaCheckoutDoesNotUseSkinnyLayout(): void
    {
        $this->assertSkinnyLayout(['hyva_checkout_index_index'], false);
    }

    /**
     * @param string[] $handles
     */
    private function assertSkinnyLayout(array $handles, bool $enabled): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $composite = $objectManager->get(LayoutHandlerComposite::class);
        self::assertInstanceOf(LayoutHandlerComposite::class, $composite);
        $handles = $composite->getHandles($handles);
        $layoutFactory = $objectManager->get(LayoutFactory::class);
        self::assertInstanceOf(LayoutFactory::class, $layoutFactory);
        $update = $layoutFactory->create()->getUpdate();
        $update->load($handles);
        $xml = $update->asString();

        foreach ([
            'LokiCheckout_LumaSkinny::css/skinny.css',
            '<referenceBlock name="top.search" remove="true"',
            '<referenceBlock name="navigation.sections" remove="true"',
            '<referenceBlock name="store_language" remove="true"',
            '<referenceBlock name="currency" remove="true"',
            '<referenceBlock name="top.links" remove="true"',
            '<referenceBlock name="header.links" remove="true"',
            '<referenceBlock name="form.subscribe" remove="true"',
            '<referenceBlock name="store_switcher" remove="true"',
            '<referenceBlock name="footer_links" remove="true"',
            '<referenceBlock name="report.bugs" remove="true"',
        ] as $directive) {
            if ($enabled) {
                self::assertStringContainsString($directive, $xml);
            } else {
                self::assertStringNotContainsString($directive, $xml);
            }
        }
    }
}
