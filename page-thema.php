<?php
/**
 * Themenseite (Unterseite von «Hypnosetherapie»), z. B. «Hypnose bei Stress».
 */
get_header();
$t       = rs_thema();
$hinweis = trim( rs_t( 'hinweis' ) );
$studien = rs_zeilen( 'studien' );
?>
<nav class="wrap crumbs" aria-label="Brotkrumen">
	<a class="crumbs__back" href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>"><span class="crumbs__arrow" aria-hidden="true">←</span><?php echo rs_e( 'thema_zurueck', 'startseite' ); ?></a>
	<span class="crumbs__current" aria-current="page"><?php echo rs_e( 'label' ); ?></span>
</nav>

<section class="wrap thema-head">
	<h1 class="h1 h1--thema"><?php echo rs_e( 'titel' ); ?></h1>
	<p class="muted"><?php echo rs_e( 'stichworte' ); ?></p>
</section>

<section class="wrap thema">
	<article class="thema__text">
		<?php echo rs_text( 'text', '', 'body body--lg' ); // phpcs:ignore ?>
		<?php if ( '' !== $hinweis ) : ?>
			<p class="note"><?php echo rs_r( 'hinweis' ); ?></p>
		<?php endif; ?>
	</article>
	<aside class="thema__aside">
		<div class="aside-box on-dark">
			<div class="aside-box__person">
				<img src="<?php echo esc_url( rs_portrait_url() ); ?>" alt="<?php echo esc_attr( rs_t( 'thema_name', 'startseite' ) ); ?>" width="64" height="64" loading="lazy">
				<span><strong><?php echo rs_e( 'thema_name', 'startseite' ); ?></strong><br><?php echo rs_e( 'thema_rolle', 'startseite' ); ?></span>
			</div>
			<p><?php echo '' !== trim( rs_t( 'preis' ) ) ? rs_r( 'preis' ) : rs_r( 'thema_preis', 'startseite' ); ?></p>
			<p class="white"><?php echo rs_e( 'thema_praxis', 'startseite' ); ?></p>
			<a class="btn btn--white" href="<?php echo esc_url( rs_url( 'kontakt' ) ); ?>"><?php echo rs_e( 'thema_btn', 'startseite' ); ?></a>
			<a class="aside-box__tel" href="<?php echo esc_attr( rs_tel_href() ); ?>"><?php echo esc_html( rs_t( 'thema_tel', 'startseite' ) ); ?> <?php echo esc_html( preg_replace( '/^\+41\s?/', '0', rs_kontakt( 'telefon' ) ) ); ?></a>
		</div>
		<?php if ( $studien ) : ?>
			<div class="card card--pad28 stack-6">
				<span class="eyebrow eyebrow--sm"><?php echo rs_e( 'thema_studien', 'startseite' ); ?></span>
				<?php rs_studien_zeilen( $studien, false ); ?>
				<a class="link-strong small mt-8" href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>#wissenschaft"><?php echo rs_e( 'thema_quellen', 'startseite' ); ?></a>
			</div>
		<?php endif; ?>
		<p class="fine"><?php echo rs_r( 'thema_hinweis', 'startseite' ); ?></p>
	</aside>
</section>

<section class="wrap section stack-20">
	<h2 class="h3 h3--md"><?php echo rs_e( 'thema_weitere', 'startseite' ); ?></h2>
	<div class="chips">
		<?php foreach ( rs_themen() as $o ) :
			if ( $t && $o['slug'] === $t['slug'] ) {
				continue;
			} ?>
			<a class="chip" href="<?php echo esc_url( rs_thema_url( $o ) ); ?>"><?php echo esc_html( rs_thema_feld( $o, 'titel' ) ); ?></a>
		<?php endforeach; ?>
	</div>
</section>
<?php get_footer(); ?>
