<?php
/**
 * How WordPress saves images.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;

/**
 * Save the smaller copies of AVIF photos at a lower quality than the default 82.
 * At 60 they looked the same side by side, at about two thirds of the size or less.
 *
 * Only affects copies made from now on; originals are never changed.
 *
 * @param int    $quality   Quality from 1 to 100.
 * @param string $mime_type Type of the file being saved.
 * @return int
 */
function eo_avif_quality( $quality, $mime_type ) {
	return 'image/avif' === $mime_type ? 60 : $quality;
}
add_filter( 'wp_editor_set_quality', 'eo_avif_quality', 10, 2 );
