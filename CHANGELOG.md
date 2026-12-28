# Changelog

## Plugin 0.18.0 (2026-12-29)

### Added

- WP-CLI command `wp eo notice` to show, set or clear the shop notice

## Plugin 0.17.2 (2026-12-29)

### Fixed

- Free delivery meter ignoring tax when the basket shows prices with tax

## Plugin 0.17.1 (2026-12-29)

### Fixed

- SSLCommerz payment page opening with "405 Method Not Allowed"

## Plugin 0.17.0 (2026-12-29)

### Added

- SSLCommerz can be chosen on the block checkout, which its own plugin does not support

## Plugin 0.16.1 (2026-12-28)

### Added

- A shop notice the owner can edit, shown above the header
- PHPUnit tests for the free delivery rule

### Changed

- The free delivery rule has its own class, so it can be tested

## Theme 0.30.0, plugin 0.15.1 (2026-12-28)

First version of the shop.

### Added

- Block theme with header, footer, home page patterns and self-hosted fonts
- Shop, product, basket, checkout and order received templates
- "Page without title" template
- Blocks: Product Highlight, Category Filter, Product Badge, Product Facts, Scent Notes,
  Story Card and Free Delivery Meter
- Product fields for burn time and scent notes
- Removing an item from the checkout order summary
- Demo products
- Vitest tests for the free delivery calculation

### Changed

- Delivery choices are simpler once free delivery applies
- Blocks are written in TypeScript
- Lighter product photos, with the first row loaded right away

### Fixed

- Sold-out sizes can no longer be chosen
- Keyboard focus shows on the quantity controls
- Cancelled and failed orders no longer ask for cash payment
