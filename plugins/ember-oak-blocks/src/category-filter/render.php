<?php
/**
 * Front-end markup for the Category Filter block.
 *
 * @package EmberOak
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

// Show nothing if WooCommerce is off.
if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	return;
}

// WooCommerce returns these in the order set on Products > Categories.
$categories = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
	)
);

if ( is_wp_error( $categories ) || empty( $categories ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array( 'aria-label' => __( 'Product categories', 'ember-oak' ) )
);
?>
<nav <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<a class="eo-chip<?php echo is_shop() ? ' eo-chip--current' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo is_shop() ? ' aria-current="page"' : ''; ?>>
		<?php esc_html_e( 'All', 'ember-oak' ); ?>
		<span class="eo-chip__count"><?php echo esc_html( number_format_i18n( wp_count_posts( 'product' )->publish ) ); ?></span>
	</a>
	<?php foreach ( $categories as $category ) : ?>
		<?php
		$url = get_term_link( $category );

		if ( is_wp_error( $url ) ) {
			continue;
		}

		$is_current = is_tax( 'product_cat', $category->term_id );
		?>
		<a class="eo-chip<?php echo $is_current ? ' eo-chip--current' : ''; ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>>
			<?php echo esc_html( $category->name ); ?>
			<span class="eo-chip__count"><?php echo esc_html( number_format_i18n( $category->count ) ); ?></span>
		</a>
	<?php endforeach; ?>
</nav>
