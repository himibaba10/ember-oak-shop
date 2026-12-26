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
			<?php if ($attributes['buttonText']): ?>
				<a class="eo-highlight__button wp-element-button"
					href="<?php echo esc_url(get_permalink($product->get_id())); ?>"><?php echo wp_kses($attributes['buttonText'], []); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>