<?php
/**
 * Front-end markup for the Product Facts block.
 *
 * @package EmberOak
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$hours = absint( get_post_meta( $block->context['postId'] ?? 0, '_eo_burn_time', true ) );

$facts = array(
	__( 'Burn time', 'ember-oak' ) => $hours
		/* translators: %d: number of hours. */
		? sprintf( __( 'About %d hours', 'ember-oak' ), $hours )
		: '',
	__( 'Wax', 'ember-oak' )       => $attributes['wax'],
	__( 'Wick', 'ember-oak' )      => $attributes['wick'],
);

// Leave out anything empty, label included.
$facts = array_filter( $facts, 'strlen' );

if ( ! $facts ) {
	return;
}
?>
<dl <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php foreach ( $facts as $label => $value ) : ?>
		<div>
			<dt><?php echo esc_html( $label ); ?></dt>
			<dd><?php echo esc_html( $value ); ?></dd>
		</div>
	<?php endforeach; ?>
</dl>
