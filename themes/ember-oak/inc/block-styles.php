<?php
/**
 * Per-block stylesheets.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load stylesheets only on pages that render the block they style.
 */
function eo_enqueue_block_styles() {
	wp_enqueue_block_style(
		'core/navigation',
		array(
			'handle' => 'eo-header',
			'src'    => get_theme_file_uri( 'assets/css/header.css' ),
			'path'   => get_theme_file_path( 'assets/css/header.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/button',
		array(
			'handle' => 'eo-button',
			'src'    => get_theme_file_uri( 'assets/css/button.css' ),
			'path'   => get_theme_file_path( 'assets/css/button.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/image',
		array(
			'handle' => 'eo-hero',
			'src'    => get_theme_file_uri( 'assets/css/hero.css' ),
			'path'   => get_theme_file_path( 'assets/css/hero.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/group',
		array(
			'handle' => 'eo-scents',
			'src'    => get_theme_file_uri( 'assets/css/scents.css' ),
			'path'   => get_theme_file_path( 'assets/css/scents.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/list',
		array(
			'handle' => 'eo-footer',
			'src'    => get_theme_file_uri( 'assets/css/footer.css' ),
			'path'   => get_theme_file_path( 'assets/css/footer.css' ),
		)
	);
	wp_enqueue_block_style(
		'woocommerce/add-to-cart-form',
		array(
			'handle' => 'eo-product-form',
			'src'    => get_theme_file_uri( 'assets/css/product-form.css' ),
			'path'   => get_theme_file_path( 'assets/css/product-form.css' ),
		)
	);
	wp_enqueue_block_style(
		'woocommerce/checkout',
		array(
			'handle' => 'eo-checkout',
			'src'    => get_theme_file_uri( 'assets/css/checkout.css' ),
			'path'   => get_theme_file_path( 'assets/css/checkout.css' ),
		)
	);
	wp_enqueue_block_style(
		'woocommerce/cart',
		array(
			'handle' => 'eo-cart',
			'src'    => get_theme_file_uri( 'assets/css/cart.css' ),
			'path'   => get_theme_file_path( 'assets/css/cart.css' ),
		)
	);
	wp_enqueue_block_style(
		'woocommerce/order-confirmation-status',
		array(
			'handle' => 'eo-order-confirmation',
			'src'    => get_theme_file_uri( 'assets/css/order-confirmation.css' ),
			'path'   => get_theme_file_path( 'assets/css/order-confirmation.css' ),
		)
	);
	wp_enqueue_block_style(
		'woocommerce/catalog-sorting',
		array(
			'handle' => 'eo-shop-toolbar',
			'src'    => get_theme_file_uri( 'assets/css/shop-toolbar.css' ),
			'path'   => get_theme_file_path( 'assets/css/shop-toolbar.css' ),
		)
	);
	wp_enqueue_block_style(
		'core/query-pagination',
		array(
			'handle' => 'eo-pagination',
			'src'    => get_theme_file_uri( 'assets/css/pagination.css' ),
			'path'   => get_theme_file_path( 'assets/css/pagination.css' ),
		)
	);
	wp_enqueue_block_style(
		'woocommerce/product-template',
		array(
			'handle' => 'eo-product-card',
			'src'    => get_theme_file_uri( 'assets/css/product-card.css' ),
			'path'   => get_theme_file_path( 'assets/css/product-card.css' ),
		)
	);
	wp_enqueue_block_style(
		'woocommerce/product-gallery',
		array(
			'handle' => 'eo-single-product',
			'src'    => get_theme_file_uri( 'assets/css/single-product.css' ),
			'path'   => get_theme_file_path( 'assets/css/single-product.css' ),
		)
	);
	wp_enqueue_block_style(
		'woocommerce/add-to-cart-with-options',
		array(
			'handle' => 'eo-add-to-cart',
			'src'    => get_theme_file_uri( 'assets/css/add-to-cart.css' ),
			'path'   => get_theme_file_path( 'assets/css/add-to-cart.css' ),
		)
	);
	wp_enqueue_block_style(
		'core/details',
		array(
			'handle' => 'eo-foldout',
			'src'    => get_theme_file_uri( 'assets/css/foldout.css' ),
			'path'   => get_theme_file_path( 'assets/css/foldout.css' ),
		)
	);
}
add_action( 'init', 'eo_enqueue_block_styles' );
