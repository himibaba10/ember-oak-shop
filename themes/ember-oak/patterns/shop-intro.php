<?php
/**
 * Title: Shop intro
 * Slug: ember-oak/shop-intro
 * Inserter: no
 * Description: Label, title and intro line above the products. Used by the shop template.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70)">
	<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
	<p class="is-style-eyebrow"><?php esc_html_e( 'The shop', 'ember-oak' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:query-title {"type":"archive","showPrefix":false,"fontSize":"step"} /-->

	<!-- wp:group {"layout":{"type":"constrained","contentSize":"560px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"ember-oak/shop-intro"}}},"textColor":"ink-muted","fontSize":"large"} -->
		<p class="has-ink-muted-color has-text-color has-large-font-size"></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
