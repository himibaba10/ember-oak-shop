<?php
/**
 * Title: Keep shopping button
 * Slug: ember-oak/keep-shopping
 * Inserter: no
 *
 * A pattern, so WooCommerce can tell us the shop's address.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:button -->
	<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Keep shopping', 'ember-oak' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
