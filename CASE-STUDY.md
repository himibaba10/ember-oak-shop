# Case study: Ember & Oak

A small WooCommerce candle shop, built as a block theme with custom Gutenberg blocks.

**Live demo:** [gutenberg.reactiveferdous.com/ember-oak](https://gutenberg.reactiveferdous.com/ember-oak/)
(test mode, no real orders) · **Code:** [ember-oak-shop](https://github.com/himibaba10/ember-oak-shop)

![Ember & Oak home page](docs/screenshots/home.jpg)

## The project

Ember & Oak is a fictional brand. I built it to go deeper into custom Gutenberg work: a shop a
client could edit safely, without breaking the design.

My goals were:

- A block theme with the design held in `theme.json`
- Custom blocks only where core blocks could not do the job
- A WooCommerce basket and checkout that match the rest of the site
- Code that is tested, and deployed with Git

## What I built

- A block theme with templates, patterns and self-hosted fonts
- Eight blocks, including a Story Card with inner blocks and a Product Highlight that adds to
  the basket without reloading the page
- A free delivery meter in the basket
- An X button to remove items from the checkout summary
- A contact form that saves each message in the dashboard and emails the owner
- A shop notice the owner can edit
- SSLCommerz card payments on the block checkout
- Sales tax by state, set up with example rates
- A WP-CLI command, `wp eo notice`, to manage the shop notice from the terminal

### The basket

The free delivery meter sits above the totals.

![Basket with the free delivery meter and sales tax](docs/screenshots/basket.jpg)

### The checkout

An X removes an item from the summary, and SSLCommerz is offered beside cash on delivery.

![Checkout with sales tax and SSLCommerz](docs/screenshots/checkout.jpg)

### The contact form

A custom block that sends without reloading the page, with its labels and messages editable in the
editor. I built it without a form plugin, to learn each part.

![Contact page with the form beside quick answers](docs/screenshots/contact.jpg)

- **My own REST endpoint** checks and cleans every field, because anyone can call it without the form.
- **Messages are stored in a private post type** that only administrators can see, listed with name,
  email, message and date.
- **Spam protection:** a hidden honeypot field, and five messages per visitor in ten minutes. It does
  not use a nonce, because a cached page can hand a visitor an expired one.
- **Clear states:** an error under each wrong field, a sending state, and what the visitor typed stays
  if sending fails.
- **A designed email** in the theme's colours, read from `theme.json`, where Reply writes to the
  visitor.

## Problems I solved

### Messages were saved, but the email never arrived

**Problem:** on the live site the form worked, but nothing reached my inbox.

**Cause:** WordPress was handing mail to the server without signing in to a mailbox, so it was not
delivered.

**Fix:** I sent mail through SMTP with the FluentSMTP plugin and a Gmail app password. Because each
message is also saved in the dashboard, none would be lost if email failed.

### A payment gateway that did not support the block checkout

**Problem:** SSLCommerz was set up and switched on, but the checkout offered only cash on delivery.

**Cause:** its plugin supports the older shortcode checkout, not the block checkout.

**Fix:** I registered it as a block payment method from my own plugin, with a small PHP class and
React script. The SSLCommerz plugin still takes the payment, and I did not edit its files. Only the
title and description are sent to the browser, never the store password.

### "405 Method Not Allowed" on the way to payment

**Problem:** on the live site, placing an order led to an error page.

**Cause:** the gateway's plugin sends the shopper with a POST form, and the payment address only
accepted a normal visit.

**Fix:** a short script, loaded on that one page, visits the address normally instead.

### The delivery meter crashed while the basket loaded

**Problem:** the basket showed "Invalid currency code" where the meter should be.

**Cause:** the basket data starts with an empty currency code until the real data arrives.

**Fix:** the meter now waits until there is a currency, and a test covers that case.

### The delivery meter disagreed with WooCommerce about tax

**Problem:** while testing tax, a basket got free delivery, but the meter still said "$4.00 away".

**Cause:** when prices are shown with tax, WooCommerce counts the tax towards the minimum. The meter
never did. The shop shows prices without tax, so I only found it by testing the other setting.

**Fix:** PHP now tells the meter how the basket shows prices, and tests cover both cases.

### No way to remove an item on the checkout page

**Problem:** a shopper had to go back to the basket to drop an item.

**Fix:** a React component adds an X to each row of the order summary. It uses WooCommerce's basket
store, tells screen reader users what was removed, and moves keyboard focus to another button.

## Quality

- **Tests:** ten Vitest tests for the delivery meter and five PHPUnit tests for the delivery rule
- **Standards:** WordPress coding standards, ESLint and Stylelint
- **Security:** capability checks, nonces, cleaned input and escaped output, tried against missing
  nonces and accounts without permission

### Lighthouse on mobile

PageSpeed Insights, 28 December 2026, one run per page:

| Page | Performance | Accessibility | Best practices |
|---|---|---|---|
| Home | 97 | 100 | 100 |
| Shop | 97 | 100 | 100 |
| Product | 95 | 100 | 100 |
| Our story | 97 | 100 | 100 |

SEO scored lower, mainly because the demo is hidden from search engines on purpose.

## What I would improve

- **The contact form needs JavaScript.** Without it, the form says so instead of sending.
- **Basket and checkout speed.** On my own computer they scored 65 and 47 for performance, where the
  home page scored 61. Most of the script time was in WordPress and WooCommerce files.
- **Payment testing.** A successful payment is tested; failed and cancelled ones are not.
