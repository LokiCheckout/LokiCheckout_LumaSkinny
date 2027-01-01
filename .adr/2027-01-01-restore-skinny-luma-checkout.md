# Restore the slimmed Luma checkout as a per store view option

- Date: 2027-01-01
- Status: Accepted

## Context
The module had no layout or configuration left, so enabling it changed nothing.
Loki Checkout renders with the full storefront header and footer in Luma-based
themes.

## Decision
A layout handler adds the `luma_loki_checkout_skinny` handle on Luma checkout
pages when `loki_checkout/luma_skinny/enable` is set, which it is by default.
The handle removes visual storefront blocks only. Scripts are left in place:
removing them can break third-party extensions, and replacing Luma JavaScript is
a separate concern. The package is no longer marked as abandoned.

## Consequences
- Backward compatibility: breaking for installations that have the module
  enabled, as the checkout page now looks different.
- Templates and layout: new handle `luma_loki_checkout_skinny`; new stylesheet
  `view/frontend/web/css/skinny.css`.
- Configuration, DI: new path `loki_checkout/luma_skinny/enable`; a layout
  handler is added to `Loki\Components\Layout\LayoutHandlerComposite`.
- Dependencies: Loki Checkout Core 2.4 and Loki Components 2.3 or later.

## Upgrade notes
Set the option to **No** for store views that should keep the standard page.
Deploy static content and clean the caches after upgrading.
