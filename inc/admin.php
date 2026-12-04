<?php
/**
 * Aufgeräumtes Backend für Rahel Schmid:
 * eigenes Dashboard mit den wichtigsten Wegen, keine Blog-/Kommentar-Menüs, schlanke Admin-Leiste.
 */
defined( 'ABSPATH' ) || exit;

/* ---------- Dashboard: Standard-Boxen entfernen, eigene Boxen hinzufügen ---------- */
add_action( 'wp_dashboard_setup', function () {
	foreach ( [
		[ 'dashboard_quick_press', 'side' ],
		[ 'dashboard_primary', 'side' ],
		[ 'dashboard_secondary', 'side' ],
		[ 'dashboard_activity', 'normal' ],
		[ 'dashboard_right_now', 'normal' ],
		[ 'dashboard_site_health', 'normal' ],
		[ 'dashboard_recent_drafts', 'side' ],
		[ 'dashboard_recent_comments', 'normal' ],
		[ 'dashboard_incoming_links', 'normal' ],
		[ 'dashboard_plugins', 'normal' ],
	] as [ $id, $ctx ] ) {
		remove_meta_box( $id, 'dashboard', $ctx );
	}
	wp_add_dashboard_widget( 'rs_start', 'Rahel Schmid – Webseite pflegen', 'rs_dashboard_start' );
	wp_add_dashboard_widget( 'rs_recent', 'Zuletzt geändert', 'rs_dashboard_recent' );
	wp_add_dashboard_widget( 'rs_help', 'So geht’s', 'rs_dashboard_help' );
}, 99 );
add_action( 'load-index.php', fn() => remove_action( 'welcome_panel', 'wp_welcome_panel' ) );

/** Bearbeiten-Link einer Theme-Seite per Slug. */
function rs_admin_page_link( string $slug ): string {
	$p = get_page_by_path( $slug );
	return $p ? (string) get_edit_post_link( $p->ID ) : admin_url( 'edit.php?post_type=page' );
}

function rs_dashboard_start(): void {
	$kacheln = [
		[ 'Webseite live bearbeiten', 'Seite öffnen und unten rechts auf «Seite bearbeiten» klicken.', home_url( '/' ), 'dashicons-edit', true ],
		[ 'Seiten', 'Texte und Bilder jeder Seite im Formular bearbeiten.', admin_url( 'edit.php?post_type=page' ), 'dashicons-admin-page', false ],
		[ 'Themen', 'Die zehn Themenseiten (Stress, Schlaf, Ängste …) bearbeiten.', admin_url( 'edit.php?post_type=page&post_parent=' . ( get_page_by_path( 'hypnosetherapie' )->ID ?? 0 ) ), 'dashicons-heart', false ],
		[ 'Rabatt-Banner & Startseite', 'Banner ein-/ausschalten, Texte der Startseite.', rs_admin_page_link( 'startseite' ), 'dashicons-megaphone', false ],
		[ 'Häufige Fragen', 'Fragen und Antworten der FAQ-Seite.', rs_admin_page_link( 'faq' ), 'dashicons-editor-help', false ],
		[ 'Bilder & Dateien', 'Mediathek: Fotos und Logos hochladen.', admin_url( 'upload.php' ), 'dashicons-format-image', false ],
		[ 'Kontakt & Formular', 'Adresse, Telefon, E-Mail und Empfänger des Kontaktformulars.', rs_admin_page_link( 'kontakt' ), 'dashicons-email-alt', false ],
	];
	echo '<div class="rs-tiles">';
	foreach ( $kacheln as [ $titel, $text, $url, $icon, $extern ] ) {
		printf(
			'<a class="rs-tile" href="%1$s"%5$s><span class="dashicons %4$s" aria-hidden="true"></span><strong>%2$s</strong><span>%3$s</span></a>',
			esc_url( $url ),
			esc_html( $titel ),
			esc_html( $text ),
			esc_attr( $icon ),
			$extern ? ' target="_blank" rel="noopener"' : ''
		);
	}
	echo '</div>';
	printf(
		'<p class="rs-links"><a href="%s" target="_blank" rel="noopener">Webseite ansehen ↗</a> · <a href="%s">Impressum</a> · <a href="%s">Datenschutz</a> · <a href="%s">Mein Profil &amp; Passwort</a></p>',
		esc_url( home_url( '/' ) ),
		esc_url( rs_admin_page_link( 'impressum' ) ),
		esc_url( rs_admin_page_link( 'datenschutz' ) ),
		esc_url( admin_url( 'profile.php' ) )
	);
}

function rs_dashboard_recent(): void {
	$q = new WP_Query( [
		'post_type'      => [ 'page' ],
		'post_status'    => [ 'publish', 'draft', 'pending' ],
		'posts_per_page' => 7,
		'orderby'        => 'modified',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	] );
	$typ = [ 'page' => 'Seite' ];
	if ( ! $q->have_posts() ) {
		echo '<p>Noch keine Änderungen.</p>';
		return;
	}
	echo '<ul class="rs-recent">';
	foreach ( $q->posts as $p ) {
		printf(
			'<li><a href="%s">%s</a><span>%s · %s</span></li>',
			esc_url( (string) get_edit_post_link( $p->ID ) ),
			esc_html( get_the_title( $p ) ?: '(ohne Titel)' ),
			esc_html( $typ[ $p->post_type ] ?? '' ),
			esc_html( sprintf( 'vor %s', human_time_diff( get_post_modified_time( 'U', true, $p ), time() ) ) )
		);
	}
	echo '</ul>';
}

function rs_dashboard_help(): void {
	echo '<ol class="rs-help">';
	echo '<li><strong>Text ändern:</strong> Webseite öffnen → «Seite bearbeiten» → Text anklicken und tippen → «Speichern». Fett: markieren und Cmd/Ctrl + B.</li>';
	echo '<li><strong>Bild ersetzen:</strong> im Bearbeiten-Modus auf das Bild klicken und ein Bild aus der Mediathek wählen.</li>';
	echo '<li><strong>Rabatt-Banner:</strong> Seiten → Startseite → Text und Enddatum anpassen; nach dem Enddatum verschwindet es automatisch.</li>';
	echo '<li><strong>Suchmaschinen:</strong> Titel und Beschreibung pro Seite unter Seiten → Seite öffnen → «Suchmaschinen (Google)».</li>';
	echo '</ol>';
	echo '<p class="rs-support">Fragen oder grössere Anpassungen: <a href="https://christoph-hitz.ch" target="_blank" rel="noopener">Christoph Hitz</a></p>';
}

/* ---------- Dashboard-Gestaltung ---------- */
add_action( 'admin_head-index.php', function () {
	echo '<style>
	#dashboard-widgets .postbox-container { width: 100% !important; }
	#dashboard-widgets #postbox-container-1 { width: 62% !important; }
	#dashboard-widgets #postbox-container-2 { width: 38% !important; }
	#dashboard-widgets #postbox-container-3, #dashboard-widgets #postbox-container-4 { display: none; }
	@media (max-width: 1100px) { #dashboard-widgets #postbox-container-1, #dashboard-widgets #postbox-container-2 { width: 100% !important; } }
	.rs-tiles { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 12px; margin: 4px 0 8px; }
	.rs-tile { display: flex; flex-direction: column; gap: 6px; padding: 16px 16px 14px; border: 1px solid #dcdcde; border-radius: 10px; text-decoration: none; color: #1d2327; background: #fff; transition: border-color .15s, box-shadow .15s; }
	.rs-tile:hover, .rs-tile:focus { border-color: #4E5D4F; box-shadow: 0 2px 10px rgba(78,93,79,.15); color: #1d2327; }
	.rs-tile .dashicons { width: 28px; height: 28px; font-size: 28px; color: #4E5D4F; }
	.rs-tile strong { font-size: 15px; }
	.rs-tile span:last-child { color: #50575e; font-size: 13px; line-height: 1.45; }
	.rs-links { margin: 14px 0 0; font-size: 13px; }
	.rs-recent { margin: 0; }
	.rs-recent li { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-bottom: 1px solid #f0f0f1; margin: 0; }
	.rs-recent li span { color: #646970; white-space: nowrap; }
	.rs-help { margin: 0 0 0 18px; }
	.rs-help li { margin-bottom: 8px; line-height: 1.5; }
	.rs-support { margin: 12px 0 0; color: #50575e; }
	#rs_start .postbox-header h2, #rs_recent .postbox-header h2, #rs_help .postbox-header h2 { font-size: 15px; }
	</style>';
} );

// Reihenfolge: links «Webseite pflegen» und «So geht’s», rechts «Zuletzt geändert» (nur solange der Benutzer nichts selbst verschoben hat)
add_filter( 'get_user_option_meta-box-order_dashboard', function ( $order ) {
	if ( ! empty( $order ) ) {
		return $order;
	}
	return [ 'normal' => 'rs_start,rs_help', 'side' => 'rs_recent', 'column3' => '', 'column4' => '' ];
} );

/* ---------- Menü und Admin-Leiste: Blog und Kommentare ausblenden (werden nicht genutzt) ---------- */
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit.php' );
	remove_menu_page( 'edit-comments.php' );
	if ( ! current_user_can( 'manage_options' ) ) {
		remove_menu_page( 'tools.php' );
	}
}, 99 );
add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->remove_node( 'comments' );
	$bar->remove_node( 'new-post' );
	$bar->remove_node( 'wp-logo' );
	$bar->remove_node( 'customize' );
}, 99 );
add_filter( 'admin_footer_text', fn() => 'Rahel Schmid Hypnosetherapie · Webseite von <a href="https://christoph-hitz.ch" target="_blank" rel="noopener">Christoph Hitz</a>' );
