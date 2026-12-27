<?php
/**
 * Front-end markup for the Scent Notes block.
 *
 * @package EmberOak
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$meta  = (string) get_post_meta( $block->context['postId'] ?? 0, '_eo_scent_notes', true );
$notes = array_filter( array_map( 'trim', explode( ',', $meta ) ), 'strlen' );

if ( ! $notes ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'aria-label' => __( 'Scent notes', 'ember-oak' ) ) );
?>
<ul <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php foreach ( $notes as $note ) : ?>
		<li><?php echo esc_html( $note ); ?></li>
	<?php endforeach; ?>
</ul>
