<?php
/**
 * Title: Product card
 * Slug: ember-oak/product-card
 * Inserter: no
 * Description: One product in a grid: photo, badge, name, scent notes and price.
 *
 * @package ember-oak
 */

?>
<!-- wp:group {"className":"eo-product-card","style":{"border":{"width":"1px","radius":"var:preset|border-radius|lg"},"shadow":"var:preset|shadow|card","spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"backgroundColor":"surface-raised","borderColor":"line","layout":{"type":"default"}} -->
<div class="wp-block-group eo-product-card has-border-color has-line-border-color has-surface-raised-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--lg);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--card)"><!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"aspectRatio":"4/5","style":{"border":{"radius":{"topLeft":"var(--wp--preset--border-radius--arch)","topRight":"var(--wp--preset--border-radius--arch)","bottomLeft":"0px","bottomRight":"0px"}}}} /-->

<!-- wp:ember-oak/product-badge /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|20","bottom":"var:preset|spacing|50","left":"var:preset|spacing|20"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--20)"><!-- wp:post-title {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|ink"}}},"typography":{"lineHeight":"1.3"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-small","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:ember-oak/scent-notes {"className":"is-style-line"} /-->

<!-- wp:woocommerce/product-price {"fontFamily":"display","fontSize":"price","style":{"typography":{"fontWeight":"600","fontStyle":"normal"},"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
