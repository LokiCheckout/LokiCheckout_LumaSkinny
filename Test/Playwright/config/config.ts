import coreConfig from '@loki-checkout/config';
import merge from '@loki/util/merge';

export default merge(coreConfig, {
    theme: 'Magento/luma',
    modules: ['LokiCheckout_Luma', 'LokiCheckout_LumaSkinny'],
    profile: 'netherlands',
    sku: 'luma-skinny-checkout-test',
    product: {sku: 'luma-skinny-checkout-test'},
    config: {
        'loki_checkout/general/enable': 1,
        'loki_checkout/luma_skinny/enable': 1,
        'newsletter/general/active': 1,
        'carriers/flatrate/active': 1,
        'payment/checkmo/active': 1,
    },
});
