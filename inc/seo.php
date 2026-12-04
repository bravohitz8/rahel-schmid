<?php
/**
 * SEO & GEO (Suchmaschinen und KI-Suchen):
 * Seitentitel, Beschreibung, Canonical, Open Graph, strukturierte Daten (JSON-LD),
 * Sitemap, robots, llms.txt, Favicons, Sprache und Weiterleitungen der alten Adressen.
 */
defined( 'ABSPATH' ) || exit;

/** Klartext ohne *Sternchen* und Zeilenumbrüche, gekürzt. */
function rs_plain( string $s, int $max = 158 ): string {
	$s = trim( preg_replace( '/\s+/', ' ', str_replace( '*', '', $s ) ) );
	if ( mb_strlen( $s ) > $max ) {
		$s = rtrim( mb_substr( $s, 0, $max - 1 ), ' ,.;:–-' ) . '…';
	}
	return $s;
}

/** Titel, Beschreibung, URL und Bild der aktuellen Seite. */
function rs_seo(): array {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}
	$d = [ 'title' => '', 'desc' => '', 'url' => '', 'image' => rs_asset( 'img/og-image.jpg' ), 'type' => 'website' ];
	if ( is_front_page() || is_page() ) {
		[ $id ]     = rs_ctx();
		$d['url']   = is_front_page() ? home_url( '/' ) : get_permalink( $id );
		$d['title'] = rs_t( 'seo_titel' );
		$d['desc']  = rs_plain( rs_t( 'seo_beschreibung' ) ?: rs_t( 'hero_text' ), 170 );
	}
	return $d;
}

add_filter( 'pre_get_document_title', function ( $title ) {
	return rs_seo()['title'] ?: $title;
} );
add_filter( 'document_title_separator', fn() => '|' );

// Sprache: Deutsch (Schweiz)
add_filter( 'language_attributes', function ( $out ) {
	return preg_replace( '/lang="[^"]*"/', 'lang="de-CH"', $out ) ?: 'lang="de-CH"';
} );

remove_action( 'wp_head', 'rel_canonical' );

add_action( 'wp_head', function () {
	$d = rs_seo();
	if ( $d['desc'] ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $d['desc'] ) );
	}
	if ( $d['url'] ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $d['url'] ) );
	}
	$title = $d['title'] ?: wp_get_document_title();
	foreach ( [
		'og:locale'      => 'de_CH',
		'og:site_name'   => 'Rahel Schmid Hypnosetherapie',
		'og:type'        => $d['type'],
		'og:title'       => $title,
		'og:description' => $d['desc'],
		'og:url'         => $d['url'],
		'og:image'       => $d['image'],
	] as $p => $v ) {
		if ( $v ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $p ), esc_attr( $v ) );
		}
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="theme-color" content="#F1ECE4">' . "\n";

	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" sizes="32x32">' . "\n", esc_url( rs_asset( 'img/icons/favicon-32.png' ) ) );
		printf( '<link rel="icon" href="%s" sizes="192x192">' . "\n", esc_url( rs_asset( 'img/icons/icon-192.png' ) ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( rs_asset( 'img/icons/apple-touch-icon.png' ) ) );
	}

	echo '<script type="application/ld+json">' . wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => rs_jsonld( $d, $title ) ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}, 2 );

/** Strukturierte Daten: Praxis (LocalBusiness), Person, Webseite, Seite, Brotkrumen, FAQ, Leistungen. */
function rs_jsonld( array $d, string $title ): array {
	$home  = home_url( '/' );
	$ort   = rs_kontakt( 'ort' );
	$plz   = preg_match( '/^\d{4}/', $ort, $m ) ? $m[0] : '9000';
	$stadt = trim( preg_replace( '/^\d{4}\s*/', '', $ort ) ) ?: 'St. Gallen';
	$graph = [];

	$graph[] = [
		'@type'       => [ 'LocalBusiness', 'HealthAndBeautyBusiness' ],
		'@id'         => $home . '#praxis',
		'name'        => rs_kontakt( 'praxisname' ),
		'url'         => $home,
		'image'       => rs_asset( 'img/og-image.jpg' ),
		'logo'        => rs_asset( 'img/icons/icon-512.png' ),
		'description' => rs_plain( rs_t( 'hero_text', 'startseite' ), 300 ),
		'telephone'   => rs_kontakt( 'telefon' ),
		'email'       => rs_kontakt( 'email' ),
		'priceRange'  => 'CHF 100–150 pro Stunde',
		'currenciesAccepted' => 'CHF',
		'paymentAccepted'    => 'Rechnung',
		'address'     => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => rs_kontakt( 'strasse' ),
			'postalCode'      => $plz,
			'addressLocality' => $stadt,
			'addressRegion'   => 'SG',
			'addressCountry'  => 'CH',
		],
		'hasMap'      => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( rs_kontakt( 'strasse' ) . ', ' . $ort ),
		'areaServed'  => array_map( fn( $n ) => [ '@type' => 'Place', 'name' => $n ], [ 'St. Gallen', 'Wil', 'Gossau', 'Rorschach', 'Herisau', 'Ostschweiz' ] ),
		'founder'     => [ '@id' => $home . '#rahel-schmid' ],
		'employee'    => [ [ '@id' => $home . '#rahel-schmid' ] ],
		'knowsAbout'  => array_merge( [ 'Hypnose', 'Hypnosetherapie', 'Wellnesshypnose' ], array_map( fn( $t ) => $t['titel'], rs_themen() ) ),
		'sameAs'      => array_values( array_map( fn( $s ) => $s[1], rs_social() ) ),
		'hasOfferCatalog' => [
			'@type'           => 'OfferCatalog',
			'name'            => 'Angebot',
			'itemListElement' => [
				[ '@type' => 'Offer', 'name' => 'Hypnosetherapie für Erwachsene und Kinder (mit Eltern), pro Stunde', 'price' => '150', 'priceCurrency' => 'CHF' ],
				[ '@type' => 'Offer', 'name' => 'Hypnosetherapie für Lernende, Gymnasiast:innen und Studierende, pro Stunde', 'price' => '100', 'priceCurrency' => 'CHF' ],
				[ '@type' => 'Offer', 'name' => 'Wellnesshypnose (rund 30 Minuten)' ],
				[ '@type' => 'Offer', 'name' => 'Vorträge und Workshops für Unternehmen' ],
				[ '@type' => 'Offer', 'name' => 'Hypnosetherapie für Mitarbeitende und Sportvereine, Halbtag', 'price' => '500', 'priceCurrency' => 'CHF' ],
			],
		],
	];
	$graph[] = [
		'@type'     => 'Person',
		'@id'       => $home . '#rahel-schmid',
		'name'      => 'Rahel Schmid',
		'honorificPrefix' => 'Dr. rer. nat.',
		'jobTitle'  => 'Hypnosetherapeutin',
		'image'     => rs_portrait_url(),
		'url'       => rs_url( 'ueber-mich' ),
		'worksFor'  => [ [ '@id' => $home . '#praxis' ], [ '@type' => 'CollegeOrUniversity', 'name' => 'Pädagogische Hochschule St. Gallen' ] ],
		'alumniOf'  => [ '@type' => 'CollegeOrUniversity', 'name' => 'Universität Salzburg' ],
		'memberOf'  => [ [ '@type' => 'Organization', 'name' => 'VSH Verband Schweizer Hypnosetherapeuten' ] ],
		'hasCredential' => [
			[ '@type' => 'EducationalOccupationalCredential', 'name' => 'Diplom Hypnosetherapeutin VSH', 'credentialCategory' => 'Diplom' ],
			[ '@type' => 'EducationalOccupationalCredential', 'name' => 'Diplom Hypnosetherapeutin NGH', 'credentialCategory' => 'Diplom' ],
			[ '@type' => 'EducationalOccupationalCredential', 'name' => 'Dr. rer. nat., Didaktik der Naturwissenschaften', 'credentialCategory' => 'Doktorat' ],
		],
		'knowsLanguage' => 'de',
		'sameAs'    => array_values( array_map( fn( $s ) => $s[1], rs_social() ) ),
	];
	$graph[] = [
		'@type'      => 'WebSite',
		'@id'        => $home . '#website',
		'url'        => $home,
		'name'       => 'Rahel Schmid Hypnosetherapie',
		'inLanguage' => 'de-CH',
		'publisher'  => [ '@id' => $home . '#praxis' ],
	];
	if ( ! $d['url'] ) {
		return apply_filters( 'rs_jsonld_graph', $graph );
	}
	$type = 'WebPage';
	if ( is_page( 'kontakt' ) ) {
		$type = 'ContactPage';
	} elseif ( is_page( 'ueber-mich' ) ) {
		$type = 'AboutPage';
	} elseif ( is_page( 'faq' ) ) {
		$type = 'FAQPage';
	}
	$page = [
		'@type'       => $type,
		'@id'         => $d['url'] . '#webseite',
		'url'         => $d['url'],
		'name'        => $title,
		'description' => $d['desc'],
		'inLanguage'  => 'de-CH',
		'isPartOf'    => [ '@id' => $home . '#website' ],
		'about'       => [ '@id' => $home . '#praxis' ],
	];
	if ( is_page( 'faq' ) ) {
		$page['mainEntity'] = array_values( array_map( fn( $f ) => [
			'@type'          => 'Question',
			'name'           => $f[0],
			'acceptedAnswer' => [ '@type' => 'Answer', 'text' => rs_plain( $f[1], 2000 ) ],
		], rs_faqs() ) );
	}
	$graph[] = $page;

	// Brotkrumen
	$crumbs = [ [ 'Startseite', $home ] ];
	if ( rs_ist_thema() ) {
		$crumbs[] = [ 'Hypnosetherapie', rs_url( 'hypnosetherapie' ) ];
	}
	if ( ! is_front_page() ) {
		$crumbs[] = [ wp_strip_all_tags( get_the_title() ), $d['url'] ];
	}
	if ( count( $crumbs ) > 1 ) {
		$items = [];
		foreach ( $crumbs as $i => [ $n, $u ] ) {
			$items[] = [ '@type' => 'ListItem', 'position' => $i + 1, 'name' => $n, 'item' => $u ];
		}
		$graph[] = [ '@type' => 'BreadcrumbList', 'itemListElement' => $items ];
	}

	// Leistung auf Themenseiten
	if ( rs_ist_thema() && ( $t = rs_thema() ) ) {
		$graph[] = [
			'@type'       => 'Service',
			'@id'         => $d['url'] . '#leistung',
			'name'        => rs_t( 'titel' ),
			'serviceType' => 'Hypnosetherapie',
			'description' => rs_plain( rs_t( 'text' ), 400 ),
			'provider'    => [ '@id' => $home . '#praxis' ],
			'areaServed'  => [ '@type' => 'City', 'name' => 'St. Gallen' ],
			'offers'      => [ '@type' => 'Offer', 'price' => '150', 'priceCurrency' => 'CHF', 'unitText' => 'pro Stunde' ],
		];
	}
	return apply_filters( 'rs_jsonld_graph', $graph );
}

// Indexierung nur auf der Live-Seite. Lokal und auf Staging (WP_ENVIRONMENT_TYPE) automatisch «noindex».
add_filter( 'wp_robots', function ( $robots ) {
	if ( 'production' !== wp_get_environment_type() || is_404() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = ! is_404();
		unset( $robots['max-image-preview'] );
	} else {
		$robots['max-image-preview'] = 'large';
	}
	return $robots;
} );

// Sitemap: nur Seiten (keine Benutzer, Beiträge, Medien)
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return in_array( $name, [ 'users', 'taxonomies' ], true ) ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	return array_intersect_key( $types, [ 'page' => true ] );
} );

// robots.txt: Hinweis auf llms.txt
add_filter( 'robots_txt', function ( $out, $public ) {
	if ( $public ) {
		$out .= "\n# Zusammenfassung für KI-Suchen\n# " . home_url( '/llms.txt' ) . "\n";
	}
	return $out;
}, 10, 2 );

/** /llms.txt – kompakte, sachliche Zusammenfassung für KI-Suchen (GEO), immer aus den aktuellen Inhalten. */
add_action( 'init', function () {
	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ); // phpcs:ignore
	$home = rtrim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $path !== $home . '/llms.txt' ) {
		return;
	}
	$l   = [];
	$l[] = '# Rahel Schmid Hypnosetherapie, St. Gallen';
	$l[] = '';
	$l[] = '> ' . rs_plain( rs_t( 'hero_text', 'startseite' ), 500 );
	$l[] = '';
	$l[] = sprintf( 'Praxis: %s, %s, Schweiz. Telefon %s, E-Mail %s. Einzugsgebiet: St. Gallen und Region Wil bis Rorschach.', rs_kontakt( 'strasse' ), rs_kontakt( 'ort' ), rs_kontakt( 'telefon' ), rs_kontakt( 'email' ) );
	$l[] = 'Therapeutin: Dr. rer. nat. Rahel Schmid, diplomierte Hypnosetherapeutin (VSH, NGH), wissenschaftliche Mitarbeiterin an der Pädagogischen Hochschule St. Gallen. Arbeitet nach der Methode von Gabriel Palacios und dem Ethik-Codex des VSH.';
	$l[] = 'Preise: CHF 150 pro Stunde (Erwachsene, Kinder mit Eltern), CHF 100 pro Stunde (Lernende, Gymnasiast:innen, Studierende). Hypnosetherapie ist komplementär und ersetzt keine medizinische Behandlung.';
	$l[] = '';
	$l[] = '## Themen';
	foreach ( rs_themen() as $t ) {
		$l[] = sprintf( '- [%s](%s): %s', rs_thema_feld( $t, 'titel' ), rs_thema_url( $t ), rs_plain( rs_thema_feld( $t, 'text' ), 260 ) );
	}
	$l[] = '';
	$l[] = '## Seiten';
	$l[] = '- [Hypnosetherapie und Studienlage](' . rs_url( 'hypnosetherapie' ) . ')';
	$l[] = '- [Angebot und Preise](' . rs_url( 'angebot' ) . '): Privatpersonen, Unternehmen (Vorträge, Workshops, Hypnosetherapie für Mitarbeitende), Sportvereine';
	$l[] = '- [Über mich](' . rs_url( 'ueber-mich' ) . ')';
	$l[] = '- [Häufige Fragen](' . rs_url( 'faq' ) . ')';
	$l[] = '- [Kontakt und Anreise](' . rs_url( 'kontakt' ) . ')';
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo implode( "\n", $l ) . "\n"; // phpcs:ignore
	exit;
}, 20 );

/** 301-Weiterleitungen der bisherigen Adressen (Next.js-Seite) auf die neuen Seiten. */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = '/' . trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) . '/'; // phpcs:ignore
	$map  = [
		'/about/'      => 'ueber-mich',
		'/faqs/'       => 'faq',
		'/ueber-mich/' => 'ueber-mich',
	];
	foreach ( rs_themen() as $t ) {
		$map[ '/' . $t['slug'] . '/' ] = 'hypnosetherapie/' . $t['slug'];
	}
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( rs_url( $map[ $path ] ), 301 );
		exit;
	}
} );
