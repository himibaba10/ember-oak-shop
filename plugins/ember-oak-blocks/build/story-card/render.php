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
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Saved block markup. ?>
</div>
