<?php
/**
 * Loading priority of the hero photo.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ask the browser to fetch the large centre photo of the hero first.
 *
 * @param string $content Rendered Image block.
 * @param array  $block   Parsed block data.
 * @return string
 */
function eo_prioritise_hero_image( $content, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'eo-arch--3' ) ) {
		return $content;
	}

	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( 'img' ) ) {
		$tags->set_attribute( 'fetchpriority', 'high' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'eo_prioritise_hero_image', 10, 2 );
