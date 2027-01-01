<?php
declare(strict_types=1);

namespace LokiCheckout\LumaSkinny\Config;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
    ) {
    }

    /**
     * Read the effective setting for the current store view.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag('loki_checkout/luma_skinny/enable', ScopeInterface::SCOPE_STORE);
    }
}
