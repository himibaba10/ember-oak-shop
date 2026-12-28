# Ember & Oak

A small online candle shop, built as a **WooCommerce block theme with custom Gutenberg blocks**.
Ember & Oak is a fictional brand. This is a learning and portfolio project.

**Live demo:** [gutenberg.reactiveferdous.com/ember-oak](https://gutenberg.reactiveferdous.com/ember-oak/)

## What is in here

| Folder | What it holds |
|---|---|
| `themes/ember-oak/` | The block theme: `theme.json`, templates, template parts and patterns |
| `plugins/ember-oak-blocks/` | The custom blocks and shop features |
| `ember-oak-seed/` | Demo products and photos |
| `ember-oak-design/` | Design tokens, icons and photos |

## Blocks

| Block | What it does |
|---|---|
| Product Highlight | Features one candle, and adds it to the basket without a page reload |
| Category Filter | Links to each product category, with product counts |
| Product Badge | Shows sold out, low stock, sale or new |
| Product Facts | Burn time, wax and wick in one row |
| Scent Notes | A product's scent notes, as boxes or one line |
| Story Card | An arched photo beside your own blocks, on the left or right |
| Free Delivery Meter | Shows in the basket how much more earns free delivery |

## Shop features

- Remove an item from the order summary on the checkout page
- Burn time and scent note fields on the product edit screen
- A simpler delivery choice once free delivery applies
- A shop notice the owner can edit under **WooCommerce > Shop notice**
- SSLCommerz payments on the block checkout. Needs the SSLCommerz plugin, and the
  checkout phone field set to required
- Designed basket, checkout, order received and product templates

## Skills shown

- **Blocks:** `block.json`, dynamic rendering, InnerBlocks, InspectorControls, BlockControls,
  MediaUpload, transforms, variations, deprecations and the Interactivity API
- **React and data:** TypeScript, `useSelect`, `useDispatch`, `apiFetch`
- **WooCommerce:** block templates, hooks, checkout filters, Cart inner blocks and the cart data store
- **Theme:** design tokens in `theme.json`, patterns and custom block bindings
- **Security:** capability checks, nonces, sanitising input and escaping output
- **Quality:** WordPress coding standards, ESLint, Stylelint, Vitest and PHPUnit

## Requirements

- WordPress 6.9 or later
- PHP 8.1 or later
- WooCommerce

## Run it locally

The repository **is** the `wp-content` folder. In the `wp-content` folder of a fresh WordPress site:

```bash
git init
git remote add origin https://github.com/himibaba10/ember-oak-shop.git
git pull origin main
```

Then:

1. Install and activate WooCommerce.
2. Activate the **Ember & Oak** theme and the **Ember & Oak Blocks** plugin.
3. Import the demo products. See [ember-oak-seed/README.md](ember-oak-seed/README.md).

The built files are committed, so no build step is needed to run the site.

Pages and shop settings live in the database, so they are **not** in this repository.
Add the blocks to your own pages to see them.

## Develop

In `plugins/ember-oak-blocks/`:

```bash
npm ci
npm start          # build while you work
npm run build      # build for production
npm run typecheck
npm run lint:js
npm run lint:css
npm run test:unit
```

PHP coding standards and tests, from the repository root:

```bash
composer install
composer lint
composer test
```

## Credits and licence

Code by Ferdous Ahmed, licensed GPL-2.0-or-later. Photos are stand-ins from
[Pexels](https://www.pexels.com/license/).
