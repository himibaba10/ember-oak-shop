<?php
/**
 * Title: Header
 * Slug: ember-oak/header
 * Inserter: no
 * Description: Logo, menu and mini cart. Used by parts/header.html.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:group {"align":"wide","className":"eo-header","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide eo-header">
		<!-- wp:site-title {"level":0} /-->

		<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"surface","overlayTextColor":"ink","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]}} -->
			<!-- wp:navigation-link {"label":<?php echo wp_json_encode( __( 'Candles', 'ember-oak' ) ); ?>,"url":<?php echo wp_json_encode( esc_url_raw( eo_get_shop_url() ) ); ?>,"kind":"custom"} /-->
			<!-- wp:navigation-link {"label":<?php echo wp_json_encode( __( 'Gift sets', 'ember-oak' ) ); ?>,"url":<?php echo wp_json_encode( esc_url_raw( eo_get_gift_sets_url() ) ); ?>,"kind":"custom"} /-->
			<!-- wp:navigation-link {"label":<?php echo wp_json_encode( __( 'Our story', 'ember-oak' ) ); ?>,"url":<?php echo wp_json_encode( esc_url_raw( home_url( '/our-story/' ) ) ); ?>,"kind":"custom"} /-->
			<!-- wp:navigation-link {"label":<?php echo wp_json_encode( __( 'Journal', 'ember-oak' ) ); ?>,"url":"#","kind":"custom"} /-->
		<!-- /wp:navigation -->

		<!-- wp:woocommerce/mini-cart /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
