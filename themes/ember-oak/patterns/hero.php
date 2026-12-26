<?php
/**
 * Title: Hero
 * Slug: ember-oak/hero
 * Categories: banner
 * Description: Homepage opening with a headline, intro text and two buttons.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"templateLock":"contentOnly","align":"full","className":"eo-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull eo-hero"
	style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:paragraph {"className":"is-style-eyebrow","style":{"typography":{"textAlign":"center"}}} -->
	<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e('New for autumn', 'ember-oak'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center","lineHeight":"0.98","letterSpacing":"-2px"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"fontSize":"hero"} -->
	<h1 class="wp-block-heading has-text-align-center has-hero-font-size"
		style="margin-top:var(--wp--preset--spacing--30);letter-spacing:-2px;line-height:0.98">
		<?php esc_html_e('Evenings, slowly.', 'ember-oak'); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:group {"layout":{"type":"constrained","contentSize":"560px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted","fontSize":"large"} -->
		<p class="has-text-align-center has-ink-muted-color has-text-color has-large-font-size">
			<?php esc_html_e('Hand-poured candles in soy wax, made for the hour after dinner when the day finally lets go.', 'ember-oak'); ?></p>
			<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"
				href="#"><?php esc_html_e('Shop the autumn collection', 'ember-oak'); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"
				href="#"><?php esc_html_e('Find your scent', 'ember-oak'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->