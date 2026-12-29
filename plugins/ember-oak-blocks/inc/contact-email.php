<?php
/**
 * The email the site owner gets for each contact message.
 *
 * Email apps ignore much of modern CSS, so this uses tables and writes the
 * styles on each element.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * The theme's colours by name. Email can't use CSS variables, so read the values.
 */
function eo_email_colors() {
	$palette = wp_get_global_settings( array( 'color', 'palette', 'theme' ) );

	// Plain colours, in case another theme lacks one of ours.
	$fallbacks = array(
		'surface'        => 'white',
		'surface-raised' => 'white',
		'surface-sunken' => 'whitesmoke',
		'ink'            => 'black',
		'ink-muted'      => 'dimgray',
		'line'           => 'gainsboro',
		'ember'          => 'black',
		'on-ember'       => 'white',
		'ember-text'     => 'black',
	);

	return array_merge( $fallbacks, wp_list_pluck( is_array( $palette ) ? $palette : array(), 'color', 'slug' ) );
}

/**
 * The HTML of the email.
 *
 * @param string $name    Sender's name.
 * @param string $email   Sender's email, already checked.
 * @param string $message Their message.
 */
function eo_contact_email_html( $name, $email, $message ) {
	$c     = array_map( 'esc_attr', eo_email_colors() );
	$site  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$reply = esc_url( 'mailto:' . $email );
	$sans  = 'font-family:Arial,Helvetica,sans-serif;';
	$serif = 'font-family:Georgia,serif;';

	ob_start();
	?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background:<?php echo $c['surface']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every colour is escaped above. ?>;">
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Colours, fonts and the reply link are escaped above. ?>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="<?php echo $c['surface']; ?>">
<tr><td align="center" style="padding:40px 16px;">
	<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;<?php echo $sans; ?>font-size:16px;line-height:26px;color:<?php echo $c['ink']; ?>;">
	<tr><td align="center" style="padding:0 0 24px;<?php echo $serif; ?>font-size:24px;line-height:30px;"><?php echo esc_html( $site ); ?></td></tr>
	<tr><td bgcolor="<?php echo $c['surface-raised']; ?>" style="padding:32px;border:1px solid <?php echo $c['line']; ?>;border-radius:24px;">
		<p style="margin:0 0 8px;font-size:12px;line-height:16px;font-weight:bold;letter-spacing:1.2px;text-transform:uppercase;color:<?php echo $c['ember-text']; ?>;"><?php esc_html_e( 'New message', 'ember-oak' ); ?></p>
		<h1 style="margin:0 0 4px;<?php echo $serif; ?>font-size:28px;line-height:34px;"><?php echo esc_html( $name ); ?></h1>
		<p style="margin:0 0 24px;"><a href="<?php echo $reply; ?>" style="color:<?php echo $c['ember-text']; ?>;"><?php echo esc_html( $email ); ?></a></p>
		<table role="presentation" width="100%" cellpadding="0" cellspacing="0">
		<tr><td bgcolor="<?php echo $c['surface-sunken']; ?>" style="padding:20px 24px;border-radius:12px;word-break:break-word;"><?php echo nl2br( esc_html( $message ) ); ?></td></tr>
		</table>
		<table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:24px;">
		<tr><td bgcolor="<?php echo $c['ember']; ?>" style="border-radius:12px;">
			<a href="<?php echo $reply; ?>" style="display:inline-block;padding:14px 32px;font-weight:bold;line-height:24px;text-decoration:none;color:<?php echo $c['on-ember']; ?>;">
				<?php
				/* translators: %s: the sender's name. */
				echo esc_html( sprintf( __( 'Reply to %s', 'ember-oak' ), $name ) );
				?>
			</a>
		</td></tr>
		</table>
	</td></tr>
	<tr><td align="center" style="padding:24px 0 0;font-size:13px;line-height:20px;color:<?php echo $c['ink-muted']; ?>;">
		<?php esc_html_e( 'Sent from the contact form on your site.', 'ember-oak' ); ?><br>
		<?php esc_html_e( 'It is also saved under Submissions in your dashboard.', 'ember-oak' ); ?>
	</td></tr>
	</table>
</td></tr>
</table>
<?php // phpcs:enable ?>
</body>
</html>
	<?php
	return ob_get_clean();
}
