# LokiCheckout_LumaSkinny

<!-- badges.specs.start -->
<div class="github-specs-badges">

![Magento version](https://img.shields.io/badge/Magento-2.4.6%20%7C%202.4.9-orange)
![PHP version](https://img.shields.io/badge/PHP-8.2%E2%80%938.5-777BB4)
![License](https://img.shields.io/badge/License-OSL--3.0-blue)
![Latest Version](https://img.shields.io/packagist/v/loki-checkout/magento2-luma-skinny)

</div>
<!-- badges.specs.end -->


This add-on removes distractions from Loki Checkout in Luma-based themes (themes
that inherit from `Magento/blank`). It hides header search, navigation, account
links, language, currency and store switchers, newsletter signup and footer
links. The logo, messages, copyright notice and all scripts stay. It does not
change the cart, other storefront pages, or Hyvä themes.

## Installation
Install this package via composer:
```bash
composer require loki-checkout/magento2-luma-skinny loki-checkout/magento2-luma
```

Next, enable the modules:
```bash
bin/magento module:enable LokiCheckout_Luma LokiCheckout_LumaSkinny
bin/magento setup:upgrade
```

## Store-view configuration and rollback

Go to **Stores → Configuration → Loki → Loki Checkout → Luma Skinny** and set
**Enable Skinny Checkout**. The default is **Yes**. To restore the standard
checkout page in one store view, select that view, clear the inheritance
checkbox and select **No**. Other store views keep their own settings.

The configuration path is `loki_checkout/luma_skinny/enable`.

## Theme compatibility

`Magento/luma` is the tested theme. The module removes the layout blocks
`top.search`, `navigation.sections`, `store_language`, `currency`, `top.links`,
`header.links`, `form.subscribe`, `store_switcher`, `footer_links` and
`report.bugs`. Blocks added by a custom theme or extension under other names
stay visible. Override the `luma_loki_checkout_skinny` layout handle to adjust
the list.

[Acceptance criteria](stories/skinny-checkout.md)


## Current status

<!-- badges.test.start -->
<div class="github-pipeline-badges">

![Static Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_LumaSkinny/static-tests.yml?label=static-tests)
![Unit Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_LumaSkinny/unit-tests.yml?label=unit-tests)
![Integration Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_LumaSkinny/integration-tests.yml?label=integration-tests)
![Playwright](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_LumaSkinny/playwright.yml?label=playwright)
![DI Compilation](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_LumaSkinny/compile.yml?label=compile)

</div>
<!-- badges.test.end -->
