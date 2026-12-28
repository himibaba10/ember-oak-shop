<?php
/**
 * Front-end markup for the Story Card block.
 *
 * @package EmberOak
 *
 * @var array  $attributes Block attributes.
 * @var string $content    The saved inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$media_id = absint( $attributes['mediaId'] ?? 0 );
$side     = 'right' === ( $attributes['mediaSide'] ?? '' ) ? array( 'class' => 'is-media-right' ) : array();
?>
<div <?php echo get_block_wrapper_attributes( $side ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php
	if ( $media_id ) {
		// Gives alt text, size, lazy loading and smaller copies for phones.
		echo wp_get_attachment_image(
			$media_id,
			'large',
			false,
			array(
				'class' => 'eo-story-card__photo',
				// Wider than the frame, because a landscape photo is cropped to fill it.
				'sizes' => '(max-width: 520px) 150vw, 900px',
			)
		);
	}
	?>
	<div class="eo-story-card__content">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Saved block markup. ?>
	</div>
</div>
