<?php
/**
 * Impressum bzw. Datenschutzbestimmung. Eigener Text im Editor der Seite hat Vorrang.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$post = get_queried_object();
$ist_ds = $post && 'datenschutz' === $post->post_name;
?>
<section class="wrap page-hero stack-24">
	<?php rs_eyebrow( 'Rechtliches' ); ?>
	<h1 class="h1"><?php echo esc_html( get_the_title( $post ) ); ?></h1>
</section>
<section class="wrap section section--tight">
	<div class="legal">
		<?php
		if ( $post && '' !== trim( $post->post_content ) ) {
			echo apply_filters( 'the_content', $post->post_content ); // phpcs:ignore
		} elseif ( $ist_ds ) {
			get_template_part( 'template-parts/datenschutz-standard' );
		} else {
			?>
			<h2>Verantwortlich für den Inhalt</h2>
			<p><?php echo esc_html( rs_kontakt( 'praxisname' ) ); ?><br>Dr. Rahel Schmid<br><?php echo esc_html( rs_kontakt( 'strasse' ) ); ?><br><?php echo esc_html( rs_kontakt( 'ort' ) ); ?><br>Schweiz</p>
			<p>Telefon <a href="<?php echo esc_attr( rs_tel_href() ); ?>"><?php echo esc_html( rs_kontakt( 'telefon' ) ); ?></a><br>E-Mail <a href="mailto:<?php echo esc_attr( rs_kontakt( 'email' ) ); ?>"><?php echo esc_html( rs_kontakt( 'email' ) ); ?></a></p>
			<p>Konzept, Design und Umsetzung: <a href="https://christoph-hitz.ch" target="_blank" rel="noopener">Hitz Consulting GmbH</a></p>
			<h2>Haftungsausschluss</h2>
			<p>Die Inhalte dieser Webseite werden sorgfältig geprüft. Für Richtigkeit, Vollständigkeit und Aktualität wird jedoch keine Gewähr übernommen. Die Informationen ersetzen keine ärztliche oder psychotherapeutische Beratung. Haftungsansprüche wegen Schäden, die aus dem Zugriff auf oder der Nutzung der veröffentlichten Informationen entstehen, sind ausgeschlossen, soweit gesetzlich zulässig.</p>
			<h2>Links zu anderen Webseiten</h2>
			<p>Für die Inhalte verlinkter Webseiten Dritter sind ausschliesslich deren Betreiber verantwortlich.</p>
			<h2>Urheberrechte</h2>
			<p>Texte, Bilder und Grafiken auf dieser Webseite gehören Rahel Schmid oder den genannten Rechteinhabern. Jede Verwendung ausserhalb des privaten Gebrauchs bedarf der vorgängigen schriftlichen Zustimmung.</p>
			<?php
		}
		?>
	</div>
</section>
<?php
get_footer();
