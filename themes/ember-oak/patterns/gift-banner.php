<?php
/**
 * Title: Gift Banner
 * Slug: ember-oak/gift-banner
 * Categories: featured
 * Description: Cream strip with a heading, a line of text and a button.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"tagName":"section","align":"full","templateLock":"contentOnly","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"brand","textColor":"on-brand","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-on-brand-color has-brand-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fixed","flexSize":"620px"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"textColor":"on-brand","fontSize":"section"} -->
			<h2 class="wp-block-heading has-on-brand-color has-text-color has-section-font-size"><?php esc_html_e( 'Give someone a slow evening.', 'ember-oak' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size"><?php esc_html_e( 'Gift sets arrive wrapped, with a handwritten card.', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-on-cream"} -->
			<div class="wp-block-button is-style-on-cream"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/product-category/gift-sets/' ) ); ?>"><?php esc_html_e( 'Shop gift sets', 'ember-oak' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
