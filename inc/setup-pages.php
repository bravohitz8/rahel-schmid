<?php
/**
 * Legt beim Aktivieren alle Seiten an (inkl. der zehn Themenseiten unter «Hypnosetherapie»),
 * setzt die Startseite und schöne Permalinks. Läuft je Version einmal (Option rs_setup_version).
 */
defined( 'ABSPATH' ) || exit;

const RS_SETUP_VERSION = 1;

function rs_setup_pages(): void {
	if ( (int) get_option( 'rs_setup_version' ) >= RS_SETUP_VERSION ) {
		return;
	}
	$pages = [
		'startseite'      => [ 'Startseite', 0 ],
		'hypnosetherapie' => [ 'Hypnosetherapie', 1 ],
		'angebot'         => [ 'Angebot', 2 ],
		'ueber-mich'      => [ 'Über mich', 3 ],
		'faq'             => [ 'FAQ', 4 ],
		'kontakt'         => [ 'Kontakt', 5 ],
		'impressum'       => [ 'Impressum', 6 ],
		'datenschutz'     => [ 'Datenschutzbestimmung', 7 ],
	];
	foreach ( $pages as $slug => [ $title, $order ] ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( [
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $title,
				'post_name'   => $slug,
				'menu_order'  => $order,
			] );
		}
	}
	$parent = get_page_by_path( 'hypnosetherapie' );
	if ( $parent ) {
		$n = 0;
		foreach ( rs_themen() as $t ) {
			if ( ! get_page_by_path( 'hypnosetherapie/' . $t['slug'] ) ) {
				wp_insert_post( [
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $t['titel'],
					'post_name'   => $t['slug'],
					'post_parent' => $parent->ID,
					'menu_order'  => $n,
				] );
			}
			$n++;
		}
	}
	$home = get_page_by_path( 'startseite' );
	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
	}
	// Beispielinhalte von WordPress entfernen (nur wenn unverändert).
	$sample = get_page_by_path( 'sample-page' ) ?: get_page_by_path( 'beispiel-seite' );
	if ( $sample && 'publish' === $sample->post_status && strtotime( $sample->post_modified_gmt ) - strtotime( $sample->post_date_gmt ) < 5 ) {
		wp_trash_post( $sample->ID );
	}
	update_option( 'blogname', 'Rahel Schmid Hypnosetherapie' );
	update_option( 'blogdescription', 'Hypnose in St. Gallen' );
	update_option( 'timezone_string', 'Europe/Zurich' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules();
	update_option( 'rs_setup_version', RS_SETUP_VERSION );
}
add_action( 'after_switch_theme', 'rs_setup_pages' );
add_action( 'admin_init', 'rs_setup_pages' );
