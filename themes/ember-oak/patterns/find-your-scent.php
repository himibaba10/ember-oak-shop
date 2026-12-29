<?php
/**
 * Title: Find Your Scent
 * Slug: ember-oak/find-your-scent
 * Categories: featured
 * Description: Section heading with four scent tiles.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"tagName":"section","align":"full","templateLock":"contentOnly","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90"},"blockGap":"40px","margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section id="find-your-scent" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-bottom:var(--wp--preset--spacing--90)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"620px","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><?php esc_html_e( 'Find your scent', 'ember-oak' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"section"} -->
		<h2 class="wp-block-heading has-section-font-size"><?php esc_html_e( 'Four moods, one steady flame', 'ember-oak' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"eo-scents","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","minimumColumnWidth":"260px"}} -->
	<div class="wp-block-group alignwide eo-scents">
		<!-- wp:group {"className":"is-style-scent-tile","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group is-style-scent-tile">
			<!-- wp:heading {"level":3,"fontSize":"heading"} -->
			<h3 class="wp-block-heading has-heading-font-size"><?php esc_html_e( 'Woodsmoke', 'ember-oak' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
			<p><?php esc_html_e( 'Cedar, smoke and amber. For cold evenings and long books.', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} -->
			<p style="padding-top:var(--wp--preset--spacing--40)"><strong><a href="<?php echo esc_url( home_url( '/product-category/woodsmoke/' ) ); ?>"><?php esc_html_e( 'Shop woodsmoke', 'ember-oak' ); ?></a></strong></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-scent-tile","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group is-style-scent-tile">
			<!-- wp:heading {"level":3,"fontSize":"heading"} -->
			<h3 class="wp-block-heading has-heading-font-size"><?php esc_html_e( 'Orchard', 'ember-oak' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
			<p><?php esc_html_e( 'Pear, apple skin and clove. For the first weekend of the season.', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} -->
			<p style="padding-top:var(--wp--preset--spacing--40)"><strong><a href="<?php echo esc_url( home_url( '/product-category/orchard/' ) ); ?>"><?php esc_html_e( 'Shop orchard', 'ember-oak' ); ?></a></strong></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-scent-tile","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group is-style-scent-tile">
			<!-- wp:heading {"level":3,"fontSize":"heading"} -->
			<h3 class="wp-block-heading has-heading-font-size"><?php esc_html_e( 'Linen', 'ember-oak' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
			<p><?php esc_html_e( 'Cotton, white tea and soft musk. For clean sheets and quiet rooms.', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} -->
			<p style="padding-top:var(--wp--preset--spacing--40)"><strong><a href="<?php echo esc_url( home_url( '/product-category/linen/' ) ); ?>"><?php esc_html_e( 'Shop linen', 'ember-oak' ); ?></a></strong></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-scent-tile","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group is-style-scent-tile">
			<!-- wp:heading {"level":3,"fontSize":"heading"} -->
			<h3 class="wp-block-heading has-heading-font-size"><?php esc_html_e( 'Citrus peel', 'ember-oak' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
			<p><?php esc_html_e( 'Bergamot, grapefruit and thyme. For mornings that start early.', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} -->
			<p style="padding-top:var(--wp--preset--spacing--40)"><strong><a href="<?php echo esc_url( home_url( '/product-category/citrus-peel/' ) ); ?>"><?php esc_html_e( 'Shop citrus peel', 'ember-oak' ); ?></a></strong></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
