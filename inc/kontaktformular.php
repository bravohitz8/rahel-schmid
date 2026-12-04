<?php
/**
 * Kontaktformular ohne Plugin.
 * - Versand per wp_mail() an den Empfänger aus der Seite «Kontakt» (für zuverlässigen Versand: Plugin «WP Mail SMTP» mit dem Postfach der Domain)
 * - Spamschutz: Nonce, Honigtopf-Feld, Mindest-Ausfüllzeit, max. 5 Anfragen pro Stunde und IP
 * - Antworten gehen per Reply-To direkt an die anfragende Person
 */
defined( 'ABSPATH' ) || exit;

if ( ! defined( 'RS_KONTAKT_EMPFAENGER' ) ) {
	define( 'RS_KONTAKT_EMPFAENGER', 'info@rahel-schmid.ch' );
}

/** Absendername für Mails der Webseite. Die Absenderadresse kann in wp-config.php mit RS_MAIL_ABSENDER gesetzt werden. */
add_filter( 'wp_mail_from_name', fn() => 'Webseite Rahel Schmid', 20 );
if ( defined( 'RS_MAIL_ABSENDER' ) && is_email( RS_MAIL_ABSENDER ) ) {
	add_filter( 'wp_mail_from', fn() => RS_MAIL_ABSENDER, 20 );
}

function rs_kontakt_handle(): void {
	$back = wp_get_referer() ?: rs_url( 'kontakt' );
	$back = remove_query_arg( [ 'kontakt' ], $back );
	$done = function ( string $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'kontakt', $code, $back ) . '#formular' );
		exit;
	};

	if ( ! isset( $_POST['rs_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rs_nonce'] ) ), 'rs_kontakt' ) ) {
		$done( 'fehler' );
	}
	// Honigtopf: echte Menschen lassen dieses Feld leer.
	if ( ! empty( $_POST['website'] ) ) {
		$done( 'danke' );
	}
	// Bots schicken oft in unter 3 Sekunden ab.
	$started = isset( $_POST['rs_t'] ) ? (int) $_POST['rs_t'] : 0;
	if ( $started && time() - $started < 3 ) {
		$done( 'danke' );
	}
	// Pro IP höchstens 5 Anfragen pro Stunde.
	$ip_key = 'rs_kf_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		$done( 'fehler' );
	}

	$name  = sanitize_text_field( wp_unslash( $_POST['k_name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['k_mail'] ?? '' ) );
	$tel   = sanitize_text_field( wp_unslash( $_POST['k_tel'] ?? '' ) );
	$msg   = sanitize_textarea_field( wp_unslash( $_POST['k_msg'] ?? '' ) );

	if ( '' === $name || ! is_email( $email ) || '' === $msg ) {
		$done( 'unvollstaendig' );
	}

	$body  = "Neue Anfrage über rahel-schmid.ch\n\n";
	$body .= "Name: $name\n";
	$body .= "E-Mail: $email\n";
	$body .= "Telefon: $tel\n\n";
	$body .= "Nachricht:\n$msg\n";

	$to   = rs_kontakt( 'empfaenger' );
	$sent = wp_mail(
		is_email( $to ) ? $to : RS_KONTAKT_EMPFAENGER,
		'Anfrage von ' . $name,
		$body,
		[ 'Reply-To: ' . $name . ' <' . $email . '>' ]
	);

	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );
	$done( $sent ? 'danke' : 'fehler' );
}
add_action( 'admin_post_nopriv_rs_kontakt', 'rs_kontakt_handle' );
add_action( 'admin_post_rs_kontakt', 'rs_kontakt_handle' );

/** Gibt das Formular aus. */
function rs_kontakt_formular(): void {
	$status = isset( $_GET['kontakt'] ) ? sanitize_key( $_GET['kontakt'] ) : ''; // phpcs:ignore
	$msgs   = [
		'danke'          => [ 'ok', rs_kontakt( 'msg_danke' ) ],
		'unvollstaendig' => [ 'err', rs_kontakt( 'msg_fehlt' ) ],
		'fehler'         => [ 'err', rs_kontakt( 'msg_fehler' ) . ' ' . rs_kontakt( 'email' ) ],
	];
	?>
	<form class="form card" id="formular" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<h2 class="h3"><?php echo rs_e( 'form_titel', 'kontakt' ); ?></h2>
		<?php if ( isset( $msgs[ $status ] ) ) : ?>
			<p class="form__msg form__msg--<?php echo esc_attr( $msgs[ $status ][0] ); ?>" role="status"><?php echo esc_html( $msgs[ $status ][1] ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="action" value="rs_kontakt">
		<input type="hidden" name="rs_t" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'rs_kontakt', 'rs_nonce' ); ?>
		<div class="hp" aria-hidden="true"><label for="k-website">Webseite</label><input id="k-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
		<label class="form__field"><?php echo rs_e( 'f_name', 'kontakt' ); ?><input type="text" name="k_name" autocomplete="name" required></label>
		<label class="form__field"><?php echo rs_e( 'f_mail', 'kontakt' ); ?><input type="email" name="k_mail" autocomplete="email" required></label>
		<label class="form__field"><?php echo rs_e( 'f_tel', 'kontakt' ); ?><input type="tel" name="k_tel" autocomplete="tel"></label>
		<label class="form__field"><?php echo rs_e( 'f_msg', 'kontakt' ); ?><textarea name="k_msg" rows="5" required></textarea></label>
		<button class="btn btn--sage" type="submit"><?php echo esc_html( rs_kontakt( 'f_btn' ) ); ?></button>
		<p class="form__note"><?php echo str_replace( 'Datenschutzbestimmung', '<a href="' . esc_url( rs_url( 'datenschutz' ) ) . '">Datenschutzbestimmung</a>', esc_html( rs_kontakt( 'f_note' ) ) ); // phpcs:ignore ?></p>
	</form>
	<?php
}
