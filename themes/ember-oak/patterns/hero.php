<?php
/**
 * Title: Hero
 * Slug: ember-oak/hero
 * Categories: banner
 * Description: Homepage opening with a headline, intro text, two buttons and five arch photos.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"templateLock":"contentOnly","align":"full","className":"eo-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull eo-hero"
	style="padding-top:var(--wp--preset--spacing--80);padding-bottom:0">
	<!-- wp:paragraph {"className":"is-style-eyebrow","style":{"typography":{"textAlign":"center"}}} -->
	<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'New for autumn', 'ember-oak' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center","lineHeight":"0.98","letterSpacing":"-2px"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"fontSize":"hero"} -->
	<h1 class="wp-block-heading has-text-align-center has-hero-font-size"
		style="margin-top:var(--wp--preset--spacing--30);letter-spacing:-2px;line-height:0.98">
		<?php esc_html_e( 'Evenings, slowly.', 'ember-oak' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:group {"layout":{"type":"constrained","contentSize":"560px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted","fontSize":"large"} -->
		<p class="has-text-align-center has-ink-muted-color has-text-color has-large-font-size">
			<?php esc_html_e( 'Hand-poured candles in soy wax, made for the hour after dinner when the day finally lets go.', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"
				href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop the autumn collection', 'ember-oak' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"
				href="#find-your-scent"><?php esc_html_e( 'Find your scent', 'ember-oak' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:group {"className":"eo-shelf","style":{"spacing":{"margin":{"top":"72px"},"blockGap":"var:preset|spacing|40"},"border":{"bottom":{"color":"var:preset|color|line-strong","style":"solid","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group eo-shelf" style="border-bottom-color:var(--wp--preset--color--line-strong);border-bottom-style:solid;border-bottom-width:1px;margin-top:72px">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"eo-arch eo-arch\u002d\u002d1","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|arch","topRight":"var:preset|border-radius|arch","bottomLeft":"0px","bottomRight":"0px"}}}} -->
		<figure class="wp-block-image size-full has-custom-border eo-arch eo-arch--1"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/amber-jars.avif' ) ); ?>" alt="<?php esc_attr_e( 'Two amber glass candle jars on craft paper', 'ember-oak' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--arch);border-top-right-radius:var(--wp--preset--border-radius--arch);border-bottom-left-radius:0px;border-bottom-right-radius:0px"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"eo-arch eo-arch\u002d\u002d2","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|arch","topRight":"var:preset|border-radius|arch","bottomLeft":"0px","bottomRight":"0px"}}}} -->
		<figure class="wp-block-image size-full has-custom-border eo-arch eo-arch--2"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/rose-jar.avif' ) ); ?>" alt="<?php esc_attr_e( 'Amber candle jar beside a dried rose on a warm brown background', 'ember-oak' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--arch);border-top-right-radius:var(--wp--preset--border-radius--arch);border-bottom-left-radius:0px;border-bottom-right-radius:0px"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"eo-arch eo-arch\u002d\u002d3","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|arch","topRight":"var:preset|border-radius|arch","bottomLeft":"0px","bottomRight":"0px"}}}} -->
		<figure class="wp-block-image size-full has-custom-border eo-arch eo-arch--3"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/wood-candle.avif' ) ); ?>" alt="<?php esc_attr_e( 'Lit candle in a glass jar on a wooden table', 'ember-oak' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--arch);border-top-right-radius:var(--wp--preset--border-radius--arch);border-bottom-left-radius:0px;border-bottom-right-radius:0px"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"eo-arch eo-arch\u002d\u002d4","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|arch","topRight":"var:preset|border-radius|arch","bottomLeft":"0px","bottomRight":"0px"}}}} -->
		<figure class="wp-block-image size-full has-custom-border eo-arch eo-arch--4"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/autumn-jar.avif' ) ); ?>" alt="<?php esc_attr_e( 'Candle in a clear jar with autumn berries, seen from above', 'ember-oak' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--arch);border-top-right-radius:var(--wp--preset--border-radius--arch);border-bottom-left-radius:0px;border-bottom-right-radius:0px"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"eo-arch eo-arch\u002d\u002d5","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|arch","topRight":"var:preset|border-radius|arch","bottomLeft":"0px","bottomRight":"0px"}}}} -->
		<figure class="wp-block-image size-full has-custom-border eo-arch eo-arch--5"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/flame-dark.avif' ) ); ?>" alt="<?php esc_attr_e( 'A candle flame glowing in a dark room', 'ember-oak' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--arch);border-top-right-radius:var(--wp--preset--border-radius--arch);border-bottom-left-radius:0px;border-bottom-right-radius:0px"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
