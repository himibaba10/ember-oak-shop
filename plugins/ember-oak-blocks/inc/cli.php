<?php
/**
 * Our own WP-CLI command.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

// Only when WordPress is running from the terminal.
if ( ! class_exists( 'WP_CLI' ) ) {
	return;
}

/**
 * Show, set or clear the shop notice.
 *
 * ## OPTIONS
 *
 * [<message>]
 * : The new message. Leave it out to see the current one.
 *
 * [--clear]
 * : Remove the notice.
 *
 * ## EXAMPLES
 *
 *     wp eo notice
 *     wp eo notice "Sale today"
 *     wp eo notice --clear
 *
 * @param array $args       Words typed after the command.
 * @param array $assoc_args Options that start with two dashes.
 */
function eo_cli_notice( $args, $assoc_args ) {
	if ( isset( $assoc_args['clear'] ) ) {
		update_option( 'eo_shop_notice', '' );
		\WP_CLI::success( 'Shop notice removed.' );
		return;
	}

	if ( ! isset( $args[0] ) ) {
		$notice = get_option( 'eo_shop_notice', '' );
		\WP_CLI::log( '' === $notice ? 'No shop notice.' : $notice );
		return;
	}

	// The same cleaning as the admin screen.
	$notice = sanitize_text_field( $args[0] );

	if ( '' === $notice ) {
		\WP_CLI::error( 'That message is empty. Use --clear to remove the notice.' );
	}

	update_option( 'eo_shop_notice', $notice );
	\WP_CLI::success( 'Shop notice saved.' );
}
\WP_CLI::add_command( 'eo notice', __NAMESPACE__ . '\\eo_cli_notice' );
