<?php
/**
 * Rahel Schmid Hypnosetherapie – Theme-Grundsetup
 */

defined( 'ABSPATH' ) || exit;

define( 'RS_VERSION', wp_get_theme()->get( 'Version' ) );

require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/themen.php';
require_once __DIR__ . '/inc/felder.php';
require_once __DIR__ . '/inc/inhalte.php';
require_once __DIR__ . '/inc/setup-pages.php';
require_once __DIR__ . '/inc/kontaktformular.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/seo-technik.php';
require_once __DIR__ . '/inc/aufraeumen.php';
require_once __DIR__ . '/inc/admin.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'responsive-embeds' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'rs-main', rs_asset( 'css/main.css' ), [], rs_ver( 'css/main.css' ) );
	wp_enqueue_script( 'rs-main', rs_asset( 'js/main.js' ), [], rs_ver( 'js/main.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
} );

// Schriften für die Headline vorladen, damit nichts springt.
add_action( 'wp_head', function () {
	foreach ( [ 'inter-tight-300', 'inter-400' ] as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( rs_asset( "fonts/$f.woff2" ) ) );
	}
}, 1 );

/** Themenseiten (Unterseiten von «Hypnosetherapie») nutzen page-thema.php. */
add_filter( 'page_template', function ( $template ) {
	if ( rs_ist_thema() ) {
		$t = locate_template( 'page-thema.php' );
		return $t ?: $template;
	}
	return $template;
} );
