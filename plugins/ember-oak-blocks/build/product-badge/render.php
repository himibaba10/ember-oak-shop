<?php
/**
 * Front-end markup for the Product Badge block.
 *
 * @package EmberOak
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

// The Product Template block passes each product's ID down as context.
$product = function_exists( 'wc_get_product' ) ? wc_get_product( $block->context['postId'] ?? 0 ) : false;

if ( ! $product ) {
	return;
}

// One badge only, most important first. utils/get-badge.ts uses the same order.
if ( ! $product->is_in_stock() ) {
	$badge_type = 'out';
	$label      = __( 'Sold out', 'ember-oak' );
} elseif ( $product->managing_stock() && $product->get_stock_quantity() <= wc_get_low_stock_amount( $product ) ) {
	$badge_type = 'low';
	$label      = __( 'Only a few left', 'ember-oak' );
} elseif ( $product->is_on_sale() ) {
	$badge_type = 'sale';
	$label      = __( 'Sale', 'ember-oak' );
} elseif ( has_term( 'new', 'product_tag', $product->get_id() ) ) {
	$badge_type = 'new';
	$label      = __( 'New in', 'ember-oak' );
} else {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => "eo-badge eo-badge--$badge_type" ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php echo esc_html( $label ); ?></div>