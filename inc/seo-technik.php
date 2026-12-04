<?php
/**
 * Technische SEO- & GEO-Ergänzungen:
 * Weiterleitungen alter Adressen, robots.txt für KI-Crawler, /llms-full.txt, Sitemap mit Änderungsdatum,
 * Ladezeit (Porträt vorladen), vollständige Social-Angaben, Google Search Console, Themenliste als ItemList.
 */
defined( 'ABSPATH' ) || exit;

/* ---------- 1. Weitere alte Adressen der Next.js-Seite (inkl. alter Weiterleitungen) ---------- */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = strtolower( '/' . trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) . '/' ); // phpcs:ignore
	$map  = [
		'/aboutme/'        => 'ueber-mich',
		'/booking/'        => 'kontakt',
		'/termin/'         => 'kontakt',
		'/preise/'         => 'angebot',
		'/wellnesshypnose/' => 'angebot',
		'/unternehmen/'    => 'angebot',
		'/sport/'          => 'hypnosetherapie/hypnose-im-sport',
		'/kinder/'         => 'hypnosetherapie/hypnose-fuer-kinder',
		'/rauchstopp/'     => 'hypnosetherapie/rauchstopp-mit-hypnose',
		'/abnehmen/'       => 'hypnosetherapie/hypnose-zum-abnehmen',
	];
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( rs_url( $map[ $path ] ), 301 );
		exit;
	}
}, 5 );

/* ---------- 2. Kopfbereich: x-default, Social-Bild, Search Console, Porträt vorladen ---------- */
add_action( 'wp_head', function () {
	$d = rs_seo();
	if ( $d['url'] ) {
		printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( $d['url'] ) );
	}
	echo '<meta property="og:image:width" content="1200">' . "\n" . '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta property="og:image:alt" content="Dr. Rahel Schmid, Hypnosetherapeutin in St. Gallen">' . "\n";
	echo '<meta name="author" content="Dr. Rahel Schmid">' . "\n";
	$gsc = trim( rs_t( 'google_verification', 'startseite' ) );
	if ( '' !== $gsc ) {
		printf( '<meta name="google-site-verification" content="%s">' . "\n", esc_attr( $gsc ) );
	}
	// Grösstes Bild über dem Falz (LCP) früh laden
	if ( is_front_page() || is_page( 'ueber-mich' ) ) {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( rs_portrait_url() ) );
	}
}, 3 );

/* ---------- 3. Strukturierte Daten ergänzen ---------- */
add_filter( 'rs_jsonld_graph', function ( array $graph ) {
	$home = home_url( '/' );
	foreach ( $graph as &$node ) {
		$type = (array) ( $node['@type'] ?? '' );
		if ( array_intersect( $type, [ 'WebPage', 'AboutPage', 'ContactPage', 'FAQPage' ] ) ) {
			$id = get_queried_object_id();
			if ( $id ) {
				$node['dateModified'] = get_post_modified_time( 'c', true, $id );
				$node['datePublished'] = get_post_time( 'c', true, $id );
			}
			$node['author']             = [ '@id' => $home . '#rahel-schmid' ];
			$node['primaryImageOfPage'] = [ '@type' => 'ImageObject', 'url' => rs_portrait_url() ];
			if ( in_array( 'AboutPage', $type, true ) ) {
				$node['mainEntity'] = [ '@id' => $home . '#rahel-schmid' ];
			}
			// Für Sprachassistenten und KI-Antworten: Titel und erster Absatz
			$node['speakable'] = [ '@type' => 'SpeakableSpecification', 'cssSelector' => [ 'h1', '.lead', '.thema__text p:first-of-type' ] ];
		}
	}
	unset( $node );
	// Themenliste auf der Seite «Hypnosetherapie»
	if ( is_page( 'hypnosetherapie' ) ) {
		$items = [];
		$n     = 1;
		foreach ( rs_themen() as $t ) {
			$items[] = [ '@type' => 'ListItem', 'position' => $n++, 'name' => rs_thema_feld( $t, 'titel' ), 'url' => rs_thema_url( $t ) ];
		}
		$graph[] = [ '@type' => 'ItemList', 'name' => 'Wobei Hypnose unterstützen kann', 'itemListElement' => $items ];
	}
	return $graph;
} );

/* ---------- 4. Sitemap mit Änderungsdatum ---------- */
add_filter( 'wp_sitemaps_posts_entry', function ( $entry, $post ) {
	$entry['lastmod'] = get_post_modified_time( 'c', true, $post );
	return $entry;
}, 10, 2 );

/* ---------- 5. robots.txt: Suchmaschinen und KI-Suchen ausdrücklich erlauben ---------- */
add_filter( 'robots_txt', function ( $out, $public ) {
	if ( ! $public ) {
		return $out;
	}
	$bots = [ 'Googlebot', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended', 'Applebot' ];
	$add  = "\n";
	foreach ( $bots as $b ) {
		$add .= "User-agent: $b\nAllow: /\nDisallow: /wp-admin/\n\n";
	}
	return $out . $add . '# Volltext für KI-Suchen: ' . home_url( '/llms-full.txt' ) . "\n";
}, 20, 2 );

/* ---------- 6. /llms-full.txt – alle Inhalte als Klartext (GEO) ---------- */
add_action( 'init', function () {
	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ); // phpcs:ignore
	$home = rtrim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $path !== $home . '/llms-full.txt' ) {
		return;
	}
	$p   = fn( string $s ) => trim( preg_replace( '/[ \t]+/', ' ', str_replace( '*', '', $s ) ) );
	$l   = [];
	$l[] = '# Rahel Schmid Hypnosetherapie, St. Gallen – vollständige Inhalte';
	$l[] = '';
	$l[] = $p( rs_t( 'hero_text', 'startseite' ) );
	$l[] = '';
	$l[] = sprintf( 'Praxis: %s, %s, Schweiz · Telefon %s · E-Mail %s · %s', rs_kontakt( 'strasse' ), rs_kontakt( 'ort' ), rs_kontakt( 'telefon' ), rs_kontakt( 'email' ), home_url( '/' ) );
	$l[] = '';
	$l[] = '## Über Dr. Rahel Schmid (' . rs_url( 'ueber-mich' ) . ')';
	$l[] = $p( rs_t( 'text_links', 'ueber-mich' ) );
	$l[] = $p( rs_t( 'text_rechts', 'ueber-mich' ) );
	$l[] = 'Diplome: Diplom Hypnosetherapeutin VSH, Diplom Hypnosetherapeutin NGH, Verbandsmitglied VSH. Dr. rer. nat. (Universität Salzburg).';
	$l[] = '';
	$l[] = '## Hypnosetherapie (' . rs_url( 'hypnosetherapie' ) . ')';
	$l[] = $p( rs_t( 'hero_text', 'hypnosetherapie' ) );
	$l[] = '';
	foreach ( rs_themen() as $t ) {
		$l[] = '### ' . rs_thema_feld( $t, 'titel' ) . ' (' . rs_thema_url( $t ) . ')';
		$l[] = $p( rs_thema_feld( $t, 'text' ) );
		$h   = trim( rs_thema_feld( $t, 'hinweis' ) );
		if ( $h ) {
			$l[] = $p( $h );
		}
		$st = rs_zeilen( 'studien', 'hypnosetherapie/' . $t['slug'] );
		if ( $st ) {
			$l[] = 'Studienlage: ' . implode( '; ', array_map( fn( $r ) => html_entity_decode( $r[0] . ' (' . $r[1] . ')' ), $st ) );
		}
		$l[] = '';
	}
	$l[] = '## Wirkung und Wissenschaft';
	$l[] = $p( rs_t( 'wissen_text', 'hypnosetherapie' ) );
	foreach ( rs_studien() as [ $a, $b ] ) {
		$l[] = '- ' . html_entity_decode( "$a ($b)" );
	}
	$l[] = 'Quellen:';
	foreach ( rs_quellen() as $q ) {
		$l[] = '- ' . wp_strip_all_tags( html_entity_decode( $q ) );
	}
	$l[] = '';
	$l[] = '## Angebot und Preise (' . rs_url( 'angebot' ) . ')';
	$l[] = 'Privatpersonen – ' . rs_t( 'hyp_titel', 'angebot' ) . ': ' . $p( rs_t( 'hyp_text', 'angebot' ) );
	$l[] = rs_t( 'well_titel', 'angebot' ) . ' (' . rs_t( 'well_badge', 'angebot' ) . '): ' . $p( rs_t( 'well_text', 'angebot' ) );
	foreach ( [ 'privat_preise', 'ma_preise' ] as $k ) {
		foreach ( explode( "\n", rs_t( $k, 'angebot' ) ) as $row ) {
			$l[] = '- ' . trim( str_replace( '|', ':', $row ) );
		}
	}
	$l[] = 'Unternehmen – ' . rs_t( 'vw_titel', 'angebot' ) . ': ' . $p( rs_t( 'vw_text', 'angebot' ) );
	$l[] = rs_t( 'ma_titel', 'angebot' ) . ': ' . $p( rs_t( 'ma_text', 'angebot' ) );
	$l[] = 'Sportvereine – ' . rs_t( 'sp_titel', 'angebot' ) . ': ' . $p( rs_t( 'sp_text', 'angebot' ) );
	$l[] = $p( rs_t( 'hinweis', 'angebot' ) );
	$l[] = '';
	$l[] = '## Häufige Fragen (' . rs_url( 'faq' ) . ')';
	foreach ( rs_faqs() as [ $q, $a ] ) {
		$l[] = "### $q";
		$l[] = $p( $a );
	}
	$l[] = '';
	$l[] = '## Anreise (' . rs_url( 'kontakt' ) . ')';
	$l[] = 'Auto: ' . $p( rs_t( 'auto_text', 'kontakt' ) );
	$l[] = 'ÖV: ' . $p( rs_t( 'oev_text', 'kontakt' ) );
	$l[] = '';
	$l[] = 'Hinweis: Hypnosetherapie ist eine komplementäre Methode und ersetzt keine medizinische oder psychotherapeutische Behandlung.';
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo implode( "\n", $l ) . "\n"; // phpcs:ignore
	exit;
}, 20 );
