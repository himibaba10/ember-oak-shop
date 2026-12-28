<?php
/**
 * Title: Footer
 * Slug: ember-oak/footer
 * Inserter: no
 * Description: Brand, three link columns and the copyright line. Used by parts/footer.html.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"align":"full","className":"eo-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|70"}},"backgroundColor":"surface-sunken","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull eo-footer has-surface-sunken-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"200px"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:site-title {"level":0} /-->

			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Hand-poured candles for slow evenings.', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"1.2px"}},"textColor":"ink","fontSize":"label"} -->
			<p class="has-ink-color has-text-color has-label-font-size" style="font-weight:700;letter-spacing:1.2px;text-transform:uppercase"><?php esc_html_e( 'Shop', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"eo-footer__links"} -->
			<ul class="wp-block-list eo-footer__links">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( eo_get_shop_url() ); ?>"><?php esc_html_e( 'All candles', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( eo_get_gift_sets_url() ); ?>"><?php esc_html_e( 'Gift sets', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="#"><?php esc_html_e( 'Refills', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="#"><?php esc_html_e( 'Sale', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"1.2px"}},"textColor":"ink","fontSize":"label"} -->
			<p class="has-ink-color has-text-color has-label-font-size" style="font-weight:700;letter-spacing:1.2px;text-transform:uppercase"><?php esc_html_e( 'Help', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"eo-footer__links"} -->
			<ul class="wp-block-list eo-footer__links">
				<!-- wp:list-item -->
				<li><a href="#"><?php esc_html_e( 'Delivery', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="#"><?php esc_html_e( 'Returns', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="#"><?php esc_html_e( 'Candle care', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="#"><?php esc_html_e( 'Contact', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"1.2px"}},"textColor":"ink","fontSize":"label"} -->
			<p class="has-ink-color has-text-color has-label-font-size" style="font-weight:700;letter-spacing:1.2px;text-transform:uppercase"><?php esc_html_e( 'Studio', 'ember-oak' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"eo-footer__links"} -->
			<ul class="wp-block-list eo-footer__links">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>"><?php esc_html_e( 'Our story', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="#"><?php esc_html_e( 'Journal', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="#"><?php esc_html_e( 'Stockists', 'ember-oak' ); ?></a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"ember-oak/copyright"}}},"textColor":"ink-muted","fontSize":"small"} -->
		<p class="has-ink-muted-color has-text-color has-small-font-size">© Ember &amp; Oak</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
