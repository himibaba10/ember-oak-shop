<?php
/**
 * Title: Product details
 * Slug: ember-oak/product-details
 * Inserter: no
 * Description: The Candle care and Delivery and returns foldouts.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:details {"className":"eo-foldout"} -->
<details class="wp-block-details eo-foldout"><summary><?php esc_html_e( 'Candle care', 'ember-oak' ); ?></summary><!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'On the first burn, let the wax melt right to the edge.', 'ember-oak' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Trim the wick to 5mm before each light.', 'ember-oak' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Burn for no more than four hours at a time.', 'ember-oak' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"eo-foldout"} -->
<details class="wp-block-details eo-foldout"><summary><?php esc_html_e( 'Delivery and returns', 'ember-oak' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Free delivery over $60. You can return unused candles within 30 days.', 'ember-oak' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->
