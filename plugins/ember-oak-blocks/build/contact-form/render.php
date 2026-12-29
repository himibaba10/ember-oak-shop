<?php
/**
 * Front-end markup for the Contact Form block.
 *
 * @package EmberOak
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

// Unique, so each label points at its own field.
$form_id = wp_unique_id( 'eo-contact-' );

$fields = array(
	'name'    => array( $attributes['nameLabel'], 'text', 'name', 100 ),
	'email'   => array( $attributes['emailLabel'], 'email', 'email', 200 ),
	'message' => array( $attributes['messageLabel'], 'textarea', 'off', 2000 ),
);

// What the script starts with, and changes as the visitor uses the form.
$context = array(
	'url'       => rest_url( 'ember-oak/v1/contact' ),
	'isSending' => false,
	'isSent'    => false,
	'isInvalid' => false,
	'isFailed'  => false,
	'isLimited' => false,
	'errors'    => array_fill_keys( array_keys( $fields ), '' ),
	'invalid'   => array_fill_keys( array_keys( $fields ), false ),
);
?>
<?php // POST, so what someone types never appears in the address bar. ?>
<form <?php echo get_block_wrapper_attributes( array( 'method' => 'post' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>
	data-wp-interactive="ember-oak/contact"
	<?php echo wp_interactivity_data_wp_context( $context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>
	data-wp-init="callbacks.init"
	data-wp-on--submit="actions.send">
	<noscript><p class="eo-contact-form__alert"><?php esc_html_e( 'This form needs JavaScript to send.', 'ember-oak' ); ?></p></noscript>

	<div class="eo-contact-form__sent" tabindex="-1" data-wp-bind--hidden="!context.isSent" hidden>
		<p class="eo-contact-form__success" role="status"><?php echo esc_html( $attributes['successTitle'] ); ?></p>
		<p><?php echo esc_html( $attributes['successText'] ); ?></p>
		<button type="button" class="eo-contact-form__again" data-wp-on--click="actions.reset"><?php esc_html_e( 'Send another message', 'ember-oak' ); ?></button>
	</div>

	<div data-wp-bind--hidden="context.isSent">
	<?php if ( '' !== $attributes['heading'] ) : ?>
		<h2 class="eo-contact-form__heading"><?php echo wp_kses_post( $attributes['heading'] ); ?></h2>
	<?php endif; ?>

	<p class="eo-contact-form__alert" role="alert" data-wp-bind--hidden="!context.isInvalid" hidden><?php esc_html_e( 'Please check the fields below.', 'ember-oak' ); ?></p>
	<p class="eo-contact-form__alert" role="alert" data-wp-bind--hidden="!context.isFailed" hidden><?php esc_html_e( 'Your message didn’t send. Please try again.', 'ember-oak' ); ?></p>

	<p class="eo-contact-form__alert" role="alert" data-wp-bind--hidden="!context.isLimited" hidden><?php esc_html_e( 'You’ve sent several messages. Please try again later.', 'ember-oak' ); ?></p>

	<div class="eo-contact-form__fields">
		<?php foreach ( $fields as $key => list( $label, $input_type, $autocomplete, $max ) ) : ?>
			<div class="eo-contact-form__field<?php echo 'textarea' === $input_type ? ' is-wide' : ''; ?>" data-wp-class--is-invalid="context.invalid.<?php echo esc_attr( $key ); ?>">
				<label class="eo-contact-form__label" for="<?php echo esc_attr( "$form_id-$key" ); ?>"><?php echo wp_kses_post( $label ); ?></label>
				<?php if ( 'textarea' === $input_type ) : ?>
					<textarea id="<?php echo esc_attr( "$form_id-$key" ); ?>" name="<?php echo esc_attr( $key ); ?>" maxlength="<?php echo esc_attr( $max ); ?>" required data-wp-bind--aria-invalid="context.invalid.<?php echo esc_attr( $key ); ?>" aria-describedby="<?php echo esc_attr( "$form_id-$key-error" ); ?>"></textarea>
				<?php else : ?>
					<input id="<?php echo esc_attr( "$form_id-$key" ); ?>" type="<?php echo esc_attr( $input_type ); ?>" name="<?php echo esc_attr( $key ); ?>" autocomplete="<?php echo esc_attr( $autocomplete ); ?>" maxlength="<?php echo esc_attr( $max ); ?>" required data-wp-bind--aria-invalid="context.invalid.<?php echo esc_attr( $key ); ?>" aria-describedby="<?php echo esc_attr( "$form_id-$key-error" ); ?>">
				<?php endif; ?>
				<p class="eo-contact-form__error" id="<?php echo esc_attr( "$form_id-$key-error" ); ?>" data-wp-text="context.errors.<?php echo esc_attr( $key ); ?>" data-wp-bind--hidden="!context.invalid.<?php echo esc_attr( $key ); ?>" hidden></p>
			</div>
		<?php endforeach; ?>
	</div>

	<?php // A honeypot: hidden from people, tempting to bots. ?>
	<div class="eo-contact-form__trap" aria-hidden="true">
		<label for="<?php echo esc_attr( "$form_id-website" ); ?>"><?php esc_html_e( 'Leave this empty', 'ember-oak' ); ?></label>
		<input id="<?php echo esc_attr( "$form_id-website" ); ?>" type="text" name="eo_website" tabindex="-1" autocomplete="off">
	</div>

	<div class="eo-contact-form__footer">
		<button type="submit" class="eo-contact-form__button wp-element-button" data-wp-bind--aria-disabled="context.isSending">
			<span data-wp-bind--hidden="context.isSending"><?php echo wp_kses_post( $attributes['buttonText'] ); ?></span>
			<span data-wp-bind--hidden="!context.isSending" hidden><?php esc_html_e( 'Sending…', 'ember-oak' ); ?></span>
		</button>
		<?php if ( '' !== $attributes['note'] ) : ?>
			<p class="eo-contact-form__note"><?php echo wp_kses_post( $attributes['note'] ); ?></p>
		<?php endif; ?>
	</div>
	</div>
</form>
