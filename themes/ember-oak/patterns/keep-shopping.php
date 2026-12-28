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
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"48px"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="margin-top:48px">
	<!-- wp:button {"style":{"spacing":{"padding":{"left":"48px","right":"48px"}}}} -->
	<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" style="padding-right:48px;padding-left:48px" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Keep shopping', 'ember-oak' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
