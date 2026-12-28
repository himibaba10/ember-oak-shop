<?php
/**
 * A message the shop owner can show at the top of the site.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Add "Shop notice" under the WooCommerce menu.
 */
function eo_add_shop_notice_page() {
	add_submenu_page(
		'woocommerce',
		__( 'Shop notice', 'ember-oak' ),
		__( 'Shop notice', 'ember-oak' ),
		// Capability check: without it, no menu item and no access.
		'manage_woocommerce',
		'eo-shop-notice',
		__NAMESPACE__ . '\eo_render_shop_notice_page'
	);
}
add_action( 'admin_menu', __NAMESPACE__ . '\eo_add_shop_notice_page' );

/**
 * Print the screen: the form, filled with the saved message.
 */
function eo_render_shop_notice_page() {
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<?php // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only chooses a message. ?>
		<?php if ( isset( $_GET['eo-saved'] ) ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Saved.', 'ember-oak' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php // Tells admin-post.php which function should handle this. ?>
			<input type="hidden" name="action" value="eo_save_shop_notice">
			<?php // The nonce: a hidden code that only our own form carries. ?>
			<?php wp_nonce_field( 'eo_save_shop_notice' ); ?>

			<p>
				<label for="eo-shop-notice"><?php esc_html_e( 'Message at the top of the site', 'ember-oak' ); ?></label><br>
				<input type="text" id="eo-shop-notice" name="eo_shop_notice" class="large-text"
					value="<?php echo esc_attr( get_option( 'eo_shop_notice', '' ) ); ?>">
			</p>
			<p class="description"><?php esc_html_e( 'Leave it empty to show nothing.', 'ember-oak' ); ?></p>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Save the message. Anyone can send a request here, so check before trusting it.
 */
function eo_save_shop_notice() {
	// May this user do it?
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( esc_html__( 'You are not allowed to change the shop notice.', 'ember-oak' ), 403 );
	}

	// Did it come from our form? Stops the request if not.
	check_admin_referer( 'eo_save_shop_notice' );

	// Keep plain text only.
	$notice = isset( $_POST['eo_shop_notice'] )
		? sanitize_text_field( wp_unslash( $_POST['eo_shop_notice'] ) )
		: '';

	update_option( 'eo_shop_notice', $notice );

	// Go back to the screen, so reloading does not send the form again.
	wp_safe_redirect( admin_url( 'admin.php?page=eo-shop-notice&eo-saved=1' ) );
	exit;
}
add_action( 'admin_post_eo_save_shop_notice', __NAMESPACE__ . '\eo_save_shop_notice' );

/**
 * Load the notice's styles, only when there is a notice to style.
 */
function eo_enqueue_shop_notice_style() {
	if ( '' === get_option( 'eo_shop_notice', '' ) ) {
		return;
	}

	$file = 'assets/css/shop-notice.css';

	wp_enqueue_style(
		'eo-shop-notice',
		plugins_url( $file, __DIR__ ),
		array(),
		// Changes when the file does, so browsers fetch the new one.
		(string) filemtime( dirname( __DIR__ ) . '/' . $file )
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\eo_enqueue_shop_notice_style' );

/**
 * Print the message just inside <body>, above the header.
 */
function eo_show_shop_notice() {
	$notice = get_option( 'eo_shop_notice', '' );

	if ( '' === $notice ) {
		return;
	}

	printf( '<p class="eo-shop-notice">%s</p>', esc_html( $notice ) );
}
add_action( 'wp_body_open', __NAMESPACE__ . '\\eo_show_shop_notice' );
