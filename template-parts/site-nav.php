<?php
/**
 * Hauptnavigation (fest im Theme, wie im Entwurf).
 */
defined( 'ABSPATH' ) || exit;

// Beschriftung = Seitentitel (im Backend unter Seiten änderbar)
$items = [];
foreach ( [ 'hypnosetherapie' => 'Hypnosetherapie', 'angebot' => 'Angebot', 'ueber-mich' => 'Über mich', 'faq' => 'FAQ', 'kontakt' => 'Kontakt' ] as $slug => $fallback ) {
	$p              = get_page_by_path( $slug );
	$items[ $slug ] = $p ? get_the_title( $p ) : $fallback;
}
?>
<nav class="site-nav" id="site-nav" aria-label="Hauptnavigation">
	<?php foreach ( $items as $slug => $label ) :
		$aktiv = is_page( $slug ) || ( 'hypnosetherapie' === $slug && rs_ist_thema() );
		?>
		<a href="<?php echo esc_url( rs_url( $slug ) ); ?>"<?php echo $aktiv ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
	<?php endforeach; ?>
	<a class="btn btn--sage btn--nav" href="<?php echo esc_url( rs_url( 'kontakt' ) ); ?>"><?php echo rs_e( 'nav_btn', 'startseite' ); ?></a>
</nav>
