%title: Simplify the Luma checkout
%status: complete
---

**As a** merchant using a Luma-based theme and Loki Checkout,\
**I want to** remove distracting page elements from the checkout per store view,\
**So that** shoppers can focus on completing their orders and I can restore
the standard page where needed.

## Acceptance criteria

### when-skinny-is-enabled-on-luma-checkout

**Given** a store view using a theme based on `Magento/blank` and the default Skinny setting\
**When** a shopper opens Loki Checkout\
**Then** the store logo and the copyright notice are shown\
**And** header search, navigation, account links, language and currency
switchers, newsletter signup and footer links are not shown\
**And** no mobile menu button is shown.

### when-a-store-view-opts-out

**Given** two Luma store views inherit Skinny enabled\
**When** the merchant disables Skinny in one store view\
**Then** its standard checkout page is restored\
**And** the other store view keeps its simplified checkout page.

### when-the-shopper-is-outside-luma-checkout

**Given** Skinny is enabled\
**When** a shopper opens the cart, another storefront page or a checkout on a
theme that is not based on `Magento/blank`\
**Then** Skinny does not change the page.

### when-a-guest-places-an-order

**Given** Skinny is enabled on `Magento/luma`\
**When** a guest checks out with a physical product\
**Then** the checkout reports no script errors\
**And** the guest reaches the order success page.
