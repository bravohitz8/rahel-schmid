<?php
/**
 * Technische Aufräumarbeiten: schlanker <head>, keine Blog-/Kommentar-Funktionen,
 * leere Archive weiterleiten, Sicherheits-Header, Browser-Cache (Apache).
 */
defined( 'ABSPATH' ) || exit;

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( $h ) {
	unset( $h['X-Pingback'] );
	return $h;
} );
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_script( 'wp-embed' );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 100 );

// Kommentare komplett aus
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );

// Leere Archive & Anhangseiten auf sinnvolle Ziele leiten (kein Duplicate Content)
add_action( 'template_redirect', function () {
	if ( get_query_var( 'sitemap' ) || get_query_var( 'sitemap-stylesheet' ) || is_robots() ) {
		return;
	}
	if ( is_feed() || is_author() || is_date() || is_category() || is_tag() || is_search() || ( is_home() && ! is_front_page() ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
	if ( is_attachment() ) {
		wp_safe_redirect( wp_get_attachment_url( get_queried_object_id() ) ?: home_url( '/' ), 301 );
		exit;
	}
}, 1 );

add_action( 'wp_head', function () {
	$d = rs_seo();
	if ( $d['url'] ) {
		printf( '<link rel="alternate" hreflang="de-CH" href="%s">' . "\n", esc_url( $d['url'] ) );
	}
	echo '<meta name="geo.region" content="CH-SG">' . "\n" . '<meta name="geo.placename" content="St. Gallen">' . "\n";
}, 20 );

add_action( 'send_headers', function () {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()' );
} );

// Apache: Komprimierung und Browser-Cache in der .htaccess (einmalig)
add_action( 'admin_init', function () {
	if ( get_option( 'rs_htaccess_v1' ) || ! function_exists( 'got_mod_rewrite' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$file = get_home_path() . '.htaccess';
	if ( ! got_mod_rewrite() || ( file_exists( $file ) ? ! is_writable( $file ) : ! is_writable( get_home_path() ) ) ) {
		update_option( 'rs_htaccess_v1', 'skip' );
		return;
	}
	insert_with_markers( $file, 'Rahel Schmid Leistung', [
		'<IfModule mod_deflate.c>',
		'AddOutputFilterByType DEFLATE text/html text/plain text/css text/xml application/javascript application/json application/xml image/svg+xml',
		'</IfModule>',
		'<IfModule mod_headers.c>',
		'<FilesMatch "\.(css|js|woff2|jpe?g|png|webp|svg)$">',
		'Header set Cache-Control "public, max-age=31536000"',
		'</FilesMatch>',
		'</IfModule>',
	] );
	update_option( 'rs_htaccess_v1', 1 );
} );
