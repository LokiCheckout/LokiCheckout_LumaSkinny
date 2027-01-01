import {Field, PaymentMethod, PlaceOrderButton, ShippingMethod, SuccessPage} from '@loki-checkout/checkout-objects';
import {stopBeforeLiveTest} from '@loki/helper/env';
import {setupCheckout} from '@loki/setup-checkout';
import {expect, test} from '@loki/test';
import config from './config/config';

const removed = [
    '.block-search',
    '.nav-sections',
    '.panel.header .header.links',
    '.block.newsletter',
    '.footer.links',
];

test('slims the Luma checkout without changing the cart, and completes a guest order', async ({page, context}) => {
    await setupCheckout(page, context, {
        ...config,
        config: {...config.config, 'loki_checkout/luma_skinny/enable': 0},
    });
    for (const selector of removed) {
        await expect(page.locator(selector).first()).toBeAttached();
    }

    const errors: string[] = [];
    page.on('pageerror', error => errors.push(error.message));

    await setupCheckout(page, context, config);
    await page.reload();

    const logo = page.locator('.page-header .logo');
    await expect(logo).toBeVisible();
    await expect(page.locator('.copyright')).toBeVisible();
    for (const selector of removed) {
        await expect(page.locator(selector)).toHaveCount(0);
    }

    for (const width of [375, 1280]) {
        await page.setViewportSize({width, height: 900});
        await expect(logo).toBeVisible();
        await expect(page.locator('.page-header .nav-toggle')).toBeHidden();
    }

    const checkoutUrl = page.url();
    await page.goto('/checkout/cart/');
    for (const selector of removed) {
        await expect(page.locator(selector).first()).toBeAttached();
    }
    await page.goto(checkoutUrl);
    await expect(logo).toBeVisible();
    errors.length = 0;
    await page.reload();

    for (const [name, value] of Object.entries({
        'customer.email': 'jane@example.com',
        'shipping.firstname': 'Jane',
        'shipping.lastname': 'Doe',
        'shipping.city': 'Baarn',
        'shipping.street0': 'Amalialaan',
        'shipping.street1': '126',
        'shipping.telephone': '0123456789',
    })) {
        await new Field(page, name).fill(value);
    }
    await new ShippingMethod(page, 'flatrate_flatrate').select();
    await new PaymentMethod(page, 'checkmo').select();
    const placeOrder = new PlaceOrderButton(page);
    await expect(placeOrder.getLocator()).toBeEnabled();
    expect(errors).toEqual([]);
    if (stopBeforeLiveTest(test)) return;
    await placeOrder.click();
    await new SuccessPage(page).expectToBeLoaded();
    expect(errors).toEqual([]);
});
