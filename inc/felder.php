<?php
/**
 * Bearbeitbare Inhalte ohne Plugin:
 * - Seitentexte als Felder im Seiten-Editor (Definition in inc/inhalte.php)
 * - Feldtypen: text, textarea, rich (mit *fett*), url, image, gallery, select, checkbox, number
 */
defined( 'ABSPATH' ) || exit;

/** Formatierung für Redakteure: *fett* und Zeilenumbrüche. */
function rs_format( string $s ): string {
	$s = esc_html( $s );
	$s = preg_replace( '/\*(.+?)\*/s', '<strong>$1</strong>', $s );
	return nl2br( rs_nbsp( $s ), false );
}

/** Geschützte Leerzeichen, damit «St. Gallen» und «9000 St. Gallen» nicht getrennt werden. */
function rs_nbsp( string $s ): string {
	return preg_replace( [ '/St\. Gallen/', '/(\d{4}) St\.&nbsp;Gallen/', '/CHF (\d)/', '/(\d{1,2}\.\d{1,2}\.) – (\d{1,2}\.\d{1,2}\.\d{4})/' ], [ 'St.&nbsp;Gallen', '$1&nbsp;St.&nbsp;Gallen', 'CHF&nbsp;$1', '<span class="nowrap">$1 – $2</span>' ], $s );
}

/** Feld-Definition einer Seite (Slug) oder null. */
function rs_seiten_def( string $slug ): array {
	$all = rs_seiten_felder();
	return $all[ $slug ]['felder'] ?? [];
}

/** Seite (ID, Slug) für ein Feld. $slug leer = aktuelle Seite. */
function rs_ctx( string $slug = '' ): array {
	if ( '' === $slug ) {
		$id   = is_front_page() ? (int) get_option( 'page_on_front' ) : get_queried_object_id();
		$post = $id ? get_post( $id ) : null;
		return [ $post ? (int) $post->ID : 0, $post ? $post->post_name : '' ];
	}
	static $cache = [];
	if ( ! array_key_exists( $slug, $cache ) ) {
		$cache[ $slug ] = get_page_by_path( $slug );
	}
	$post = $cache[ $slug ];
	return [ $post ? (int) $post->ID : 0, $post ? $post->post_name : basename( $slug ) ];
}

/** Rohwert eines Seitenfelds. $slug leer = aktuelle Seite. */
function rs_t( string $key, string $slug = '' ): string {
	[ $id, $real ] = rs_ctx( $slug );
	$def     = rs_seiten_def( $real );
	$default = $def[ $key ][2] ?? '';
	if ( ! $id ) {
		return $default;
	}
	$val = get_post_meta( $id, '_rs_' . $key, true );
	return ( '' === $val || false === $val ) ? $default : (string) $val;
}

/** Live-Bearbeitung aktiv? (eingeloggte Redakteure, nur auf der Webseite) */
function rs_live_enabled(): bool {
	static $on = null;
	if ( null === $on ) {
		$on = ! is_admin() && ! wp_doing_ajax() && is_user_logged_in() && current_user_can( 'edit_pages' );
	}
	return $on;
}

/** Umhüllt Ausgabe für die Live-Bearbeitung. $scope: page | post */
function rs_live_wrap( string $html, string $scope, int $id, string $key, string $type ): string {
	if ( ! rs_live_enabled() || ! $id || ! current_user_can( 'edit_post', $id ) ) {
		return $html;
	}
	$tag = preg_match( '/<(p|ul|div)[\s>]/', $html ) ? 'div' : 'span';
	return sprintf( '<%1$s class="rs-live" data-rs-scope="%2$s" data-rs-id="%3$d" data-rs-key="%4$s" data-rs-type="%5$s">%6$s</%1$s>', $tag, esc_attr( $scope ), $id, esc_attr( $key ), esc_attr( $type ), $html );
}

/** Attribute für ein live austauschbares Bild. */
function rs_live_img( string $scope, int $id, string $key ): string {
	if ( ! rs_live_enabled() || ! $id || ! current_user_can( 'edit_post', $id ) ) {
		return '';
	}
	return sprintf( ' data-rs-img data-rs-scope="%s" data-rs-id="%d" data-rs-key="%s"', esc_attr( $scope ), $id, esc_attr( $key ) );
}

/** Formatierter Text (escaped, *fett*, Zeilenumbrüche) – live bearbeitbar. */
function rs_r( string $key, string $slug = '' ): string {
	[ $id, $real ] = rs_ctx( $slug );
	$def  = rs_seiten_def( $real )[ $key ] ?? null;
	$type = ( $def && in_array( $def[1], [ 'rich', 'textarea' ], true ) ) ? 'rich' : 'text';
	return rs_live_wrap( rs_format( rs_t( $key, $slug ) ), 'page', $id, $key, $type );
}

/** Mehrere Absätze (Leerzeile = Absatz, «- » = Aufzählung) – live bearbeitbar. */
function rs_text( string $key, string $slug = '', string $p_class = '' ): string {
	[ $id ] = rs_ctx( $slug );
	return rs_live_wrap( rs_absaetze( rs_t( $key, $slug ), $p_class ), 'page', $id, $key, 'rich' );
}

/** Escaped, ohne Formatierung – live bearbeitbar. */
function rs_e( string $key, string $slug = '' ): string {
	[ $id ] = rs_ctx( $slug );
	return rs_live_wrap( rs_nbsp( esc_html( rs_t( $key, $slug ) ) ), 'page', $id, $key, 'text' );
}

/** Feld eines beliebigen Eintrags, live bearbeitbar. */
function rs_post_field( int $id, string $key, string $value, bool $rich = false ): string {
	$html = $rich ? rs_format( $value ) : esc_html( $value );
	return rs_live_wrap( $html, 'post', $id, $key, $rich ? 'rich' : 'text' );
}

/* ---------- Ausgabe der Felder im Backend ---------- */

function rs_field_html( string $name, array $f, $value ): void {
	[ $label, $type ] = $f;
	$default = $f[2] ?? '';
	$help    = $f[3] ?? '';
	$id      = 'rs-' . sanitize_html_class( $name );
	if ( 'heading' === $type ) {
		printf( '<h3 class="rs-heading">%s</h3>', esc_html( $label ) );
		return;
	}
	echo '<div class="rs-field rs-field--' . esc_attr( $type ) . '">';
	if ( 'checkbox' !== $type ) {
		printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $label ) );
	}
	switch ( $type ) {
		case 'textarea':
		case 'rich':
			printf( '<textarea id="%s" name="%s" rows="%d" placeholder="%s">%s</textarea>', esc_attr( $id ), esc_attr( $name ), 'rich' === $type ? 3 : 5, esc_attr( $default ), esc_textarea( (string) $value ) );
			break;
		case 'select':
			printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $f['options'] as $k => $l ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $value ?: $default, $k, false ), esc_html( $l ) );
			}
			echo '</select>';
			break;
		case 'checkbox':
			printf( '<label><input type="checkbox" id="%s" name="%s" value="1"%s> %s</label>', esc_attr( $id ), esc_attr( $name ), checked( $value, '1', false ), esc_html( $label ) );
			break;
		case 'image':
		case 'gallery':
			$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
			printf( '<div class="rs-media" data-multiple="%s"><input type="hidden" name="%s" value="%s"><div class="rs-media__preview">', 'gallery' === $type ? '1' : '0', esc_attr( $name ), esc_attr( implode( ',', $ids ) ) );
			foreach ( $ids as $aid ) {
				echo wp_get_attachment_image( $aid, 'medium' );
			}
			printf( '</div><button type="button" class="button rs-media__pick">%s</button> <button type="button" class="button-link rs-media__clear">Entfernen</button></div>', 'gallery' === $type ? 'Fotos auswählen' : 'Bild auswählen' );
			break;
		default:
			printf( '<input type="%s" id="%s" name="%s" value="%s" placeholder="%s"%s>', 'url' === $type ? 'url' : ( 'number' === $type ? 'number' : 'text' ), esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ), esc_attr( $default ), 'number' === $type ? ' step="any"' : '' );
	}
	if ( 'rich' === $type ) {
		$help = trim( 'Fett: Wörter zwischen *Sternchen*. ' . $help );
	}
	if ( $help ) {
		printf( '<p class="description">%s</p>', esc_html( $help ) );
	}
	echo '</div>';
}

function rs_field_sanitize( array $f, $raw ) {
	$type = $f[1];
	$raw  = is_string( $raw ) ? wp_unslash( $raw ) : $raw;
	switch ( $type ) {
		case 'textarea':
		case 'rich':
			return sanitize_textarea_field( (string) $raw );
		case 'url':
			return esc_url_raw( (string) $raw );
		case 'number':
			return '' === $raw ? '' : (string) (float) $raw;
		case 'checkbox':
			return $raw ? '1' : '';
		case 'image':
		case 'gallery':
			return implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
		case 'select':
			return array_key_exists( $raw, $f['options'] ) ? $raw : '';
		default:
			return sanitize_text_field( (string) $raw );
	}
}

/** Speichert Felder als Post-Meta _rs_<key>. Werte gleich dem Standard werden nicht gespeichert. */
function rs_fields_save( int $post_id, array $fields ): void {
	foreach ( $fields as $key => $f ) {
		if ( 'heading' === $f[1] ) {
			continue;
		}
		$name = 'rs[' . $key . ']';
		$raw  = $_POST['rs'][ $key ] ?? ''; // phpcs:ignore -- Nonce wird vorher geprüft
		$val  = rs_field_sanitize( $f, $raw );
		if ( '' === $val || ( isset( $f[2] ) && $val === $f[2] ) ) {
			delete_post_meta( $post_id, '_rs_' . $key );
		} else {
			update_post_meta( $post_id, '_rs_' . $key, $val );
		}
	}
}

function rs_fields_render( WP_Post $post, array $fields ): void {
	wp_nonce_field( 'rs_fields', 'rs_fields_nonce' );
	echo '<div class="rs-fields">';
	foreach ( $fields as $key => $f ) {
		$val = 'heading' === $f[1] ? '' : get_post_meta( $post->ID, '_rs_' . $key, true );
		rs_field_html( 'rs[' . $key . ']', $f, $val );
	}
	echo '</div>';
}

function rs_fields_can_save( int $post_id ): bool {
	if ( ! isset( $_POST['rs_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rs_fields_nonce'] ) ), 'rs_fields' ) ) {
		return false;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return false;
	}
	return current_user_can( 'edit_post', $post_id );
}

/* ---------- Seitenfelder im Seiten-Editor ---------- */

add_action( 'add_meta_boxes_page', function ( WP_Post $post ) {
	$def = rs_seiten_felder()[ $post->post_name ] ?? null;
	if ( ! $def ) {
		return;
	}
	add_meta_box( 'rs_seite', 'Inhalte dieser Seite', function ( $post ) use ( $def ) {
		echo '<p class="rs-intro">Leere Felder zeigen den hellgrauen Standardtext an. Fett: Wörter zwischen *Sternchen*.</p>';
		rs_fields_render( $post, $def['felder'] );
	}, 'page', 'normal', 'high' );
} );

add_action( 'save_post_page', function ( int $post_id, WP_Post $post ) {
	$def = rs_seiten_felder()[ $post->post_name ] ?? null;
	if ( ! $def || ! rs_fields_can_save( $post_id ) ) {
		return;
	}
	rs_fields_save( $post_id, $def['felder'] );
}, 10, 2 );

// Klassischer Editor für Seiten mit Feldern; Inhaltsfeld ausblenden, wo das Layout fest ist.
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	return isset( rs_seiten_felder()[ $post->post_name ] ) ? false : $use;
}, 10, 2 );
add_action( 'load-post.php', function () {
	$post = isset( $_GET['post'] ) ? get_post( absint( $_GET['post'] ) ) : null;
	$def  = $post ? ( rs_seiten_felder()[ $post->post_name ] ?? null ) : null;
	if ( $def && empty( $def['inhalt'] ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'rs-admin', rs_asset( 'css/admin.css' ), [], rs_ver( 'css/admin.css' ) );
	wp_enqueue_script( 'rs-admin', rs_asset( 'js/admin.js' ), [ 'jquery' ], rs_ver( 'js/admin.js' ), true );
} );

/* ---------- Live-Bearbeitung: Speichern ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'rs/v1', '/live', [
		'methods'             => 'POST',
		'permission_callback' => fn() => current_user_can( 'edit_pages' ),
		'callback'            => 'rs_live_save',
	] );
} );

function rs_live_save( WP_REST_Request $req ) {
	$items = (array) $req->get_param( 'items' );
	$saved = 0;
	foreach ( $items as $it ) {
		$scope = $it['scope'] ?? '';
		$id    = absint( $it['id'] ?? 0 );
		$key   = sanitize_key( $it['key'] ?? '' );
		$raw   = (string) ( $it['value'] ?? '' );
		$post  = $id ? get_post( $id ) : null;
		if ( ! $post || ! current_user_can( 'edit_post', $id ) ) {
			continue;
		}
		if ( 'page' === $scope && 'page' === $post->post_type ) {
			$fields = rs_seiten_def( $post->post_name );
		} else {
			continue;
		}
		if ( ! isset( $fields[ $key ] ) || 'heading' === $fields[ $key ][1] ) {
			continue;
		}
		$f   = $fields[ $key ];
		$val = rs_field_sanitize( $f, wp_slash( $raw ) );
		if ( '' === $val || ( isset( $f[2] ) && $val === $f[2] ) ) {
			delete_post_meta( $id, '_rs_' . $key );
		} else {
			update_post_meta( $id, '_rs_' . $key, $val );
		}
		$saved++;
	}
	return [ 'ok' => true, 'saved' => $saved ];
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! rs_live_enabled() ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'rs-live', rs_asset( 'css/live.css' ), [], rs_ver( 'css/live.css' ) );
	wp_enqueue_script( 'rs-live', rs_asset( 'js/live.js' ), [ 'jquery' ], rs_ver( 'js/live.js' ), true );
	wp_localize_script( 'rs-live', 'rsLive', [
		'url'   => esc_url_raw( rest_url( 'rs/v1/live' ) ),
		'nonce' => wp_create_nonce( 'wp_rest' ),
	] );
}, 20 );
