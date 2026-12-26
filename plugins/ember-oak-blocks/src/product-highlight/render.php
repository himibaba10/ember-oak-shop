<?php
/**
 * Front-end HTML for Product Highlight, built on every page view.
 *
 * @package EmberOak\Blocks
 *
 * @var array    $attributes Choices stored in the block comment.
 * @var string   $content    Saved HTML: empty, except for blocks saved as static HTML.
 * @var WP_Block $block      Block instance.
 */

defined('ABSPATH') || exit;

// A block saved by the old static version keeps its HTML until the page is saved again.
if ('' !== trim($content)) {
	echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Saved post content.
	return;
}

// Show nothing if WooCommerce is off, or no published product is chosen.
if (!function_exists('wc_get_product') || empty($attributes['productId'])) {
	return;
}

$product = wc_get_product(absint($attributes['productId']));

if (!$product || 'publish' !== $product->get_status()) {
	return;
}

// The photo chosen in the block wins; otherwise use the product's own.
$image_args = [
	'loading' => 'lazy',
	'sizes' => '(max-width: 720px) 100vw, 500px',
];

$image = empty($attributes['mediaId']) ? '' : wp_get_attachment_image(absint($attributes['mediaId']), 'large', false, $image_args);

if (!$image && $product->get_image_id()) {
	$image = wp_get_attachment_image($product->get_image_id(), 'large', false, $image_args);
}

$description = '' !== $attributes['description'] ? $attributes['description'] : $product->get_short_description();
$notes = array_filter(wp_list_pluck($attributes['notes'], 'text'));

// The button depends on what the product allows right now.
$sold_out = !$product->is_in_stock();
$can_add = $product->is_type('simple') && $product->is_purchasable() && !$sold_out;
$button_url = $product->add_to_cart_url(); // An "add" link, or the product page if it can't be added.

if ($can_add) {
	$button_text = '' !== $attributes['buttonText'] ? $attributes['buttonText'] : __('Add to basket', 'ember-oak');
} elseif ($product->is_type('variable')) {
	$button_text = __('Choose options', 'ember-oak');
} else {
	$button_text = $product->add_to_cart_text();
}
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'eo-highlight']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php if ($image): ?>
		<div class="eo-highlight__media">
			<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by WordPress. ?>
		</div>
	<?php endif; ?>

	<div class="eo-highlight__body">
		<?php if ($attributes['eyebrow']): ?>
			<p class="eo-highlight__eyebrow"><?php echo wp_kses($attributes['eyebrow'], array()); ?></p>
		<?php endif; ?>

		<h2 class="eo-highlight__title"><?php echo esc_html($product->get_name()); ?></h2>

		<?php if ($description): ?>
			<div class="eo-highlight__text"><?php echo wp_kses_post(wpautop($description)); ?></div>
		<?php endif; ?>

		<?php if ($notes): ?>
			<ul class="eo-highlight__notes">
				<?php foreach ($notes as $note): ?>
					<li><?php echo wp_kses($note, []); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="eo-highlight__buy">
			<span class="eo-highlight__price"><?php echo wp_kses_post($product->get_price_html()); ?></span>
			<?php if ($sold_out): ?>
				<span class="eo-highlight__button eo-highlight__button--sold-out"><?php esc_html_e('Sold out', 'ember-oak'); ?></span>
			<?php else: ?>
				<a class="eo-highlight__button wp-element-button" href="<?php echo esc_url($button_url); ?>"
					rel="nofollow"><?php echo wp_kses($button_text, []); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>