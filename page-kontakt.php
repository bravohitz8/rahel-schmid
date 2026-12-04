<?php
/**
 * Kontakt & Termin – Kontaktdaten, Formular, Anreise.
 */
get_header();
?>
<section class="wrap page-hero grid grid--2 grid--gap72">
	<div class="stack-24">
		<?php rs_eyebrow( rs_e( 'hero_eyebrow' ) ); ?>
		<h1 class="h1"><?php echo rs_e( 'hero_titel' ); ?></h1>
		<p class="body body--18"><?php echo rs_r( 'hero_text' ); ?></p>
		<dl class="kontaktliste">
			<div><dt><?php echo rs_e( 'l_praxis' ); ?></dt><dd><?php echo rs_e( 'praxisname' ); ?><br><?php echo esc_html( rs_kontakt( 'strasse' ) . ', ' . rs_kontakt( 'ort' ) ); ?></dd></div>
			<div><dt><?php echo rs_e( 'l_tel' ); ?></dt><dd><a href="<?php echo esc_attr( rs_tel_href() ); ?>"><?php echo esc_html( rs_kontakt( 'telefon' ) ); ?></a></dd></div>
			<div><dt><?php echo rs_e( 'l_mail' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( rs_kontakt( 'email' ) ); ?>"><?php echo esc_html( rs_kontakt( 'email' ) ); ?></a></dd></div>
			<div class="kontaktliste__social"><dt><?php echo rs_e( 'l_social' ); ?></dt><dd><?php rs_social_links( 'hell' ); ?></dd></div>
		</dl>
	</div>
	<?php rs_kontakt_formular(); ?>
</section>

<section class="wrap section stack-28" id="anreise">
	<h2 class="h2"><?php echo rs_e( 'anreise_titel' ); ?></h2>
	<?php rs_karte( 'karte--420' ); ?>
	<div class="grid grid--2">
		<div class="card card--36 stack-12"><h3 class="h3 h3--24"><?php echo rs_e( 'auto_titel' ); ?></h3><p class="body body--16"><?php echo rs_r( 'auto_text' ); ?></p></div>
		<div class="card card--36 stack-12"><h3 class="h3 h3--24"><?php echo rs_e( 'oev_titel' ); ?></h3><p class="body body--16"><?php echo rs_r( 'oev_text' ); ?></p></div>
	</div>
</section>
<?php get_footer(); ?>
