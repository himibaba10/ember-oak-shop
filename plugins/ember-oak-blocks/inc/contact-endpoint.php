<?php
/**
 * Receives what the contact form sends: POST /wp-json/ember-oak/v1/contact
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

// How many messages one visitor may send, and in how long.
const EO_CONTACT_LIMIT  = 5;
const EO_CONTACT_WINDOW = 10 * MINUTE_IN_SECONDS;

/**
 * Register the address the form sends to.
 */
function eo_register_contact_route() {
	register_rest_route(
		'ember-oak/v1',
		'/contact',
		array(
			'methods'             => 'POST',
			'callback'            => __NAMESPACE__ . '\\eo_handle_contact',
			// Open on purpose: visitors are not logged in. So check everything.
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', __NAMESPACE__ . '\\eo_register_contact_route' );

/**
 * One field from the request, as text. Anything else counts as empty.
 *
 * @param \WP_REST_Request $request The request.
 * @param string           $key     Field name.
 */
function eo_contact_field( $request, $key ) {
	$value = $request->get_param( $key );

	return is_string( $value ) ? trim( $value ) : '';
}

/**
 * The name under which this visitor's messages are counted.
 */
function eo_contact_limit_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	// Hashed, so we don't keep anyone's IP address.
	return 'eo_contact_' . wp_hash( $ip );
}

/**
 * Tell the site owner about a new message. It is saved even if this fails.
 *
 * @param string $name    Sender's name.
 * @param string $email   Sender's email, already checked.
 * @param string $message Their message.
 */
function eo_email_owner( $name, $email, $message ) {
	wp_mail(
		get_option( 'admin_email' ),
		/* translators: %s: the sender's name. */
		sprintf( __( 'New message from %s', 'ember-oak' ), $name ),
		eo_contact_email_html( $name, $email, $message ),
		array(
			'Content-Type: text/html; charset=UTF-8',
			// Pressing Reply writes to the sender, not to the website.
			'Reply-To: ' . $email,
		)
	);
}

/**
 * Check, clean and save one message.
 *
 * @param \WP_REST_Request $request The request.
 */
function eo_handle_contact( $request ) {
	// The honeypot: people can't see this field, so only a bot fills it in.
	// Answer as if it worked, so the bot learns nothing.
	if ( '' !== eo_contact_field( $request, 'eo_website' ) ) {
		return array( 'saved' => true );
	}

	$name    = sanitize_text_field( eo_contact_field( $request, 'name' ) );
	$email   = eo_contact_field( $request, 'email' );
	$message = sanitize_textarea_field( eo_contact_field( $request, 'message' ) );

	// One message for each field that is wrong.
	$errors = array();

	if ( '' === $name || mb_strlen( $name ) > 100 ) {
		$errors['name'] = __( 'Enter your name, up to 100 characters.', 'ember-oak' );
	}

	if ( ! is_email( $email ) || mb_strlen( $email ) > 200 ) {
		$errors['email'] = __( 'Enter an email address like name@example.com.', 'ember-oak' );
	}

	if ( '' === $message || mb_strlen( $message ) > 2000 ) {
		$errors['message'] = __( 'Enter a message, up to 2000 characters.', 'ember-oak' );
	}

	if ( $errors ) {
		return new \WP_Error(
			'eo_invalid',
			__( 'Please check the fields below.', 'ember-oak' ),
			array(
				'status' => 400,
				'errors' => $errors,
			)
		);
	}

	// Counted only for good messages, so typing mistakes don't lock anyone out.
	$key  = eo_contact_limit_key();
	$sent = (int) get_transient( $key );

	if ( $sent >= EO_CONTACT_LIMIT ) {
		return new \WP_Error(
			'eo_too_many',
			__( 'You have sent several messages. Please try again later.', 'ember-oak' ),
			array( 'status' => 429 )
		);
	}

	$id = wp_insert_post(
		// WordPress expects slashed text here, and removes the slashes itself.
		wp_slash(
			array(
				'post_type'    => 'eo_submission',
				'post_status'  => 'publish',
				'post_title'   => $name,
				'post_content' => $message,
				'meta_input'   => array( '_eo_email' => sanitize_email( $email ) ),
			)
		),
		true
	);

	if ( is_wp_error( $id ) ) {
		return new \WP_Error(
			'eo_not_saved',
			__( 'Your message could not be saved.', 'ember-oak' ),
			array( 'status' => 500 )
		);
	}

	set_transient( $key, $sent + 1, EO_CONTACT_WINDOW );
	eo_email_owner( $name, $email, $message );

	return array( 'saved' => true );
}
