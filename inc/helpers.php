<?php
defined( 'ABSPATH' ) || exit;

/** URL zu einer Datei im Theme-Ordner assets/. */
function rs_asset( string $path ): string {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/** Versionsnummer einer Asset-Datei nach Änderungsdatum, damit Browser nach Updates sofort die neue Datei laden. */
function rs_ver( string $path ): string {
	$f = get_template_directory() . '/assets/' . ltrim( $path, '/' );
	return file_exists( $f ) ? (string) filemtime( $f ) : RS_VERSION;
}

/** Link zu einer Seite per Pfad (z. B. «kontakt» oder «hypnosetherapie/hypnose-bei-stress»). */
function rs_url( string $path ): string {
	if ( '' === $path ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

/** Logo «Rahel Schmid | Hypnosetherapie» als Inline-SVG (Farbe = currentColor). */
function rs_logo(): string {
	static $svg = null;
	if ( null === $svg ) {
		$svg = (string) file_get_contents( get_template_directory() . '/template-parts/logo.svg' );
	}
	return $svg;
}

/** Social-Media-Icon (instagram, linkedin, facebook). */
function rs_icon( string $name ): string {
	$f = get_template_directory() . '/template-parts/icons/' . sanitize_file_name( $name ) . '.svg';
	return file_exists( $f ) ? (string) file_get_contents( $f ) : '';
}

/** Kontaktdaten und Profile (gepflegt auf der Seite «Kontakt»). */
function rs_kontakt( string $key ): string {
	return rs_t( $key, 'kontakt' );
}
function rs_tel_href(): string {
	$tel = preg_replace( '/[^0-9+]/', '', rs_kontakt( 'telefon' ) );
	if ( str_starts_with( $tel, '0' ) ) {
		$tel = '+41' . substr( $tel, 1 );
	}
	return 'tel:' . $tel;
}
function rs_social(): array {
	return array_filter( [
		'instagram' => [ 'Instagram', rs_kontakt( 'instagram' ) ],
		'linkedin'  => [ 'LinkedIn', rs_kontakt( 'linkedin' ) ],
		'facebook'  => [ 'Facebook', rs_kontakt( 'facebook' ) ],
	], fn( $s ) => '' !== $s[1] );
}

/** Runde Social-Media-Buttons. $variante: hell (Kontakt) | dunkel (Footer). */
function rs_social_links( string $variante = 'hell' ): void {
	echo '<span class="social social--' . esc_attr( $variante ) . '">';
	foreach ( rs_social() as $key => [ $label, $url ] ) {
		printf( '<a href="%s" aria-label="%s" target="_blank" rel="noopener">%s</a>', esc_url( $url ), esc_attr( $label ), rs_icon( $key ) ); // phpcs:ignore -- SVG aus dem Theme
	}
	echo '</span>';
}

/** Überzeile in Salbeigrün. */
function rs_eyebrow( string $html ): void {
	printf( '<span class="eyebrow">%s</span>', $html ); // phpcs:ignore -- bereits escaped
}

/** Bild aus assets/img mit Breite/Höhe (verhindert Layout-Sprünge). */
function rs_img( string $file, string $alt, int $w, int $h, string $class = '', bool $lazy = true ): string {
	return sprintf(
		'<img src="%s" alt="%s" width="%d" height="%d"%s%s decoding="async">',
		esc_url( rs_asset( 'img/' . $file ) ),
		esc_attr( $alt ),
		$w,
		$h,
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		$lazy ? ' loading="lazy"' : ' fetchpriority="high"'
	);
}

/** Porträt: Bild aus dem Feld «portrait» der Startseite, sonst Theme-Datei. */
function rs_portrait_url(): string {
	$id = absint( rs_t( 'portrait', 'startseite' ) );
	$u  = $id ? wp_get_attachment_image_url( $id, 'large' ) : '';
	return $u ?: rs_asset( 'img/rahel-schmid.webp' );
}

/**
 * Text mit Absätzen: Leerzeile = neuer Absatz, Zeilen mit «- » = Aufzählung, *fett*.
 */
function rs_absaetze( string $text, string $p_class = '' ): string {
	$out    = '';
	$blocks = preg_split( "/\n\s*\n/", trim( str_replace( "\r", '', $text ) ) );
	foreach ( $blocks as $b ) {
		$lines = array_map( 'trim', explode( "\n", trim( $b ) ) );
		if ( $lines && str_starts_with( $lines[0], '- ' ) ) {
			$out .= '<ul class="liste">';
			foreach ( $lines as $l ) {
				$out .= '<li>' . rs_format( ltrim( substr( $l, 1 ) ) ) . '</li>';
			}
			$out .= '</ul>';
		} elseif ( '' !== trim( $b ) ) {
			$out .= '<p' . ( $p_class ? ' class="' . esc_attr( $p_class ) . '"' : '' ) . '>' . rs_format( trim( $b ) ) . '</p>';
		}
	}
	return $out;
}

/** Ist die aktuelle Seite eine Themenseite (Kind von «Hypnosetherapie»)? */
function rs_ist_thema( $post = null ): bool {
	$post = get_post( $post ?: get_queried_object_id() );
	if ( ! $post || 'page' !== $post->post_type || ! $post->post_parent ) {
		return false;
	}
	$parent = get_post( $post->post_parent );
	return $parent && 'hypnosetherapie' === $parent->post_name;
}

/** Preiszeilen (Bezeichnung links, Preis rechts). */
function rs_preise( array $rows, bool $dunkel = false ): void {
	echo '<div class="preise' . ( $dunkel ? ' preise--dunkel' : '' ) . '">';
	foreach ( $rows as [ $a, $b ] ) {
		printf( '<div class="preise__row"><span>%s</span><strong>%s</strong></div>', $a, $b ); // phpcs:ignore -- bereits escaped
	}
	echo '</div>';
}

/** Link zum Google-Unternehmensprofil (oder Suche nach Name und Adresse). */
function rs_google_link(): string {
	$link = rs_kontakt( 'google_link' );
	if ( $link ) {
		return $link;
	}
	$q = trim( rs_kontakt( 'google_name' ) . ', ' . rs_kontakt( 'strasse' ) . ', ' . rs_kontakt( 'ort' ), ', ' );
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $q );
}

/** Google-Karte der Praxis (lädt erst, wenn sie in den sichtbaren Bereich kommt) mit Link zu Google Maps. */
function rs_karte( string $class = '' ): void {
	$adresse = rs_kontakt( 'strasse' ) . ', ' . rs_kontakt( 'ort' );
	$maps    = rs_google_link();
	// Mit dem Namen aus dem Google-Profil zeigt die Karte das Profil (Bewertungen, Öffnungszeiten) statt nur die Adresse.
	$embed   = 'https://www.google.com/maps?q=' . rawurlencode( trim( rs_kontakt( 'google_name' ) . ', ' . $adresse, ', ' ) ) . '&z=16&output=embed';
	?>
	<div class="karte <?php echo esc_attr( $class ); ?>">
		<iframe src="<?php echo esc_url( $embed ); ?>" title="Karte: Praxis Rahel Schmid, <?php echo esc_attr( $adresse ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		<a class="karte__open" href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener">In Google Maps öffnen ↗</a>
	</div>
	<?php
}

/** Rabatt-Banner sichtbar? (nicht ausgeblendet und Enddatum nicht überschritten) */
function rs_rabatt_aktiv(): bool {
	if ( rs_t( 'rabatt_aus', 'startseite' ) ) {
		return false;
	}
	$bis = trim( rs_t( 'rabatt_bis', 'startseite' ) );
	if ( '' === $bis ) {
		return true;
	}
	$d = DateTime::createFromFormat( '!d.m.Y', $bis, wp_timezone() );
	return ! $d || wp_date( 'Y-m-d' ) <= $d->format( 'Y-m-d' );
}
