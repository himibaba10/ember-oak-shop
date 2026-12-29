<?php
/**
 * Messages sent through the contact form, kept in their own post type.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Register the private "Submissions" post type.
 */
function eo_register_submissions() {
	// Only administrators may do anything with a submission.
	$admin_only = 'manage_options';

	register_post_type(
		'eo_submission',
		array(
			'labels'       => array(
				'name'               => __( 'Submissions', 'ember-oak' ),
				'singular_name'      => __( 'Submission', 'ember-oak' ),
				'edit_item'          => __( 'View submission', 'ember-oak' ),
				'search_items'       => __( 'Search submissions', 'ember-oak' ),
				'not_found'          => __( 'No submissions yet.', 'ember-oak' ),
				'not_found_in_trash' => __( 'No submissions in Trash.', 'ember-oak' ),
			),
			// No pages on the site, no search results, nothing in the REST API.
			'public'       => false,
			'show_in_rest' => false,
			// But still a menu and a list in wp-admin.
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email',
			// The sender's name is the title and their message is the content.
			'supports'     => array( 'title', 'editor' ),
			// Without this, anyone who can edit blog posts could read these.
			'map_meta_cap' => true,
			'capabilities' => array(
				'edit_posts'             => $admin_only,
				'edit_others_posts'      => $admin_only,
				'edit_private_posts'     => $admin_only,
				'edit_published_posts'   => $admin_only,
				'publish_posts'          => $admin_only,
				'read_private_posts'     => $admin_only,
				'delete_posts'           => $admin_only,
				'delete_others_posts'    => $admin_only,
				'delete_private_posts'   => $admin_only,
				'delete_published_posts' => $admin_only,
				// No "Add New": submissions only come from the form.
				'create_posts'           => 'do_not_allow',
			),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\eo_register_submissions' );

/**
 * Which columns the list has: Name, Email, Message, Date.
 *
 * @param array $columns Column keys and their headings.
 */
function eo_submission_columns( $columns ) {
	return array(
		// The checkbox column, kept for bulk actions.
		'cb'         => $columns['cb'],
		'title'      => __( 'Name', 'ember-oak' ),
		'eo_email'   => __( 'Email', 'ember-oak' ),
		'eo_message' => __( 'Message', 'ember-oak' ),
		'date'       => $columns['date'],
	);
}
add_filter( 'manage_eo_submission_posts_columns', __NAMESPACE__ . '\\eo_submission_columns' );

/**
 * The sender's email as a link that starts a reply.
 *
 * @param int $post_id Submission ID.
 */
function eo_print_submission_email( $post_id ) {
	$email = get_post_meta( $post_id, '_eo_email', true );

	if ( $email ) {
		printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
	}
}

/**
 * Fill our own columns, one cell at a time.
 *
 * @param string $column  Column key.
 * @param int    $post_id Submission ID.
 */
function eo_submission_column( $column, $post_id ) {
	if ( 'eo_email' === $column ) {
		eo_print_submission_email( $post_id );
	}

	if ( 'eo_message' === $column ) {
		echo esc_html( wp_trim_words( get_post_field( 'post_content', $post_id ), 12 ) );
	}
}
add_action( 'manage_eo_submission_posts_custom_column', __NAMESPACE__ . '\\eo_submission_column', 10, 2 );

/**
 * A box with the email on the screen that opens one submission.
 */
function eo_add_submission_box() {
	add_meta_box(
		'eo-submission-email',
		__( 'Email', 'ember-oak' ),
		function ( $post ) {
			eo_print_submission_email( $post->ID );
		},
		'eo_submission',
		'side'
	);
}
add_action( 'add_meta_boxes_eo_submission', __NAMESPACE__ . '\\eo_add_submission_box' );
