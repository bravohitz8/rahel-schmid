<?php
/**
 * Hypnosetherapie – Übersicht mit Themen und «Wirkung und Wissenschaft».
 */
get_header();
?>
<section class="wrap page-hero grid grid--2-hero">
	<div class="stack-24">
		<?php rs_eyebrow( rs_e( 'hero_eyebrow' ) ); ?>
		<h1 class="h1"><?php echo rs_e( 'hero_titel' ); ?></h1>
	</div>
	<div class="stack-16"><?php echo rs_text( 'hero_text', '', 'body' ); // phpcs:ignore ?></div>
</section>

<section class="wrap section">
	<div class="section-head">
		<h2 class="h2"><?php echo rs_e( 'themen_titel' ); ?></h2>
		<p class="section-head__note"><?php echo rs_e( 'themen_text' ); ?></p>
	</div>
	<div class="grid grid--themen">
		<?php foreach ( rs_themen() as $t ) : ?>
			<a class="tcard" href="<?php echo esc_url( rs_thema_url( $t ) ); ?>">
				<span class="eyebrow eyebrow--sm"><?php echo esc_html( rs_thema_feld( $t, 'label' ) ); ?></span>
				<h3 class="tcard__title"><?php echo esc_html( rs_thema_feld( $t, 'titel' ) ); ?></h3>
				<span class="tcard__kw"><?php echo esc_html( rs_thema_feld( $t, 'stichworte' ) ); ?></span>
				<span class="tcard__link"><?php echo rs_e( 'tcard_link', 'startseite' ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="wrap section" id="wissenschaft">
	<div class="sage-block on-dark stack-40">
		<div class="grid grid--2-wide">
			<div class="stack-18">
				<h2 class="h2 h2--sm"><?php echo rs_e( 'wissen_titel' ); ?></h2>
				<p class="body"><?php echo rs_r( 'wissen_text' ); ?></p>
			</div>
			<?php rs_studien_zeilen( rs_studien() ); ?>
		</div>
		<div class="quellen">
			<span class="kicker"><?php echo rs_e( 'quellen_titel' ); ?></span>
			<?php foreach ( rs_quellen() as $q ) : ?>
				<p><?php echo $q; // phpcs:ignore -- escaped in rs_quellen() ?></p>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
