<?php
/**
 * Plugin Name:       Ember & Oak Blocks
 * Description:       Custom blocks for the Ember & Oak candle shop.
 * Version:           0.25.0
 * Requires at least: 6.9
 * Requires PHP:      8.1
 * Author:            Ferdous Ahmed
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ember-oak
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/checkout-remove.php';
require_once __DIR__ . '/inc/cli.php';
require_once __DIR__ . '/inc/contact-email.php';
require_once __DIR__ . '/inc/contact-endpoint.php';
require_once __DIR__ . '/inc/delivery.php';
require_once __DIR__ . '/inc/free-delivery-meter.php';
require_once __DIR__ . '/inc/product-fields.php';
require_once __DIR__ . '/inc/shop-notice.php';
require_once __DIR__ . '/inc/submissions.php';
require_once __DIR__ . '/inc/sslcommerz-checkout.php';

/**
 * Register every block found in the build folder.
 */
function eo_register_blocks() {
	wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
}
add_action( 'init', __NAMESPACE__ . '\eo_register_blocks' );
