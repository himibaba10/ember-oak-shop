<?php
/**
 * Title: Checkout header
 * Slug: ember-oak/checkout-header
 * Inserter: no
 * Description: Logo and a link back to the basket, so shoppers can finish paying. Used by parts/checkout-header.html.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:site-title {"level":0} /-->

		<!-- wp:woocommerce/cart-link {"cartIcon":"bag","content":<?php echo wp_json_encode( __( 'Back to basket', 'ember-oak' ) ); ?>} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
