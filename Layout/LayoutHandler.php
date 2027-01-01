<?php
declare(strict_types=1);

namespace LokiCheckout\LumaSkinny\Layout;

use Loki\Components\Layout\LayoutHandlerInterface;
use LokiCheckout\LumaSkinny\Config\Config;

class LayoutHandler implements LayoutHandlerInterface
{
    /**
     * @param Config $config
     */
    public function __construct(
        private readonly Config $config,
    ) {
    }

    /**
     * Apply the Skinny layout only to an opted-in Luma checkout.
     *
     * @param string[] $handles
     * @return string[]
     */
    public function get(array $handles): array
    {
        if (in_array('luma_checkout_index_index', $handles, true) && $this->config->isEnabled()) {
            $handles[] = 'luma_loki_checkout_skinny';
        }

        return $handles;
    }
}
