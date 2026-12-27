<?php
/**
 * Shop and category pages.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;

/**
 * Show three full rows of four products on each shop page.
 *
 * @return int
 */
function eo_products_per_page() {
	return 12;
}
// After WooCommerce's own default, so ours is the one that counts.
add_filter( 'loop_shop_per_page', 'eo_products_per_page', 20 );
