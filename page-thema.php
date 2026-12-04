<?php
/**
 * Themenseite (Unterseite von «Hypnosetherapie»), z. B. «Hypnose bei Stress».
 */
get_header();
$t       = rs_thema();
$hinweis = trim( rs_t( 'hinweis' ) );
$preis   = ( $t && 'kinder' === $t['id'] ? 'Kinder und Jugendliche (mit Eltern): ' : '' ) . 'CHF 150 / Std.<br>Lernende, Gymnasiast:innen und Studierende CHF 100';
?>
<nav class="wrap crumbs" aria-label="Brotkrumen">
	<a class="crumbs__back" href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>"><span class="crumbs__arrow" aria-hidden="true">←</span>Alle Themen</a>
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
				<img src="<?php echo esc_url( rs_asset( 'img/rahel-schmid-rund.webp' ) ); ?>" alt="Rahel Schmid" width="64" height="64" loading="lazy">
				<span><strong>Rahel Schmid</strong><br>Hypnosetherapeutin VSH, NGH</span>
			</div>
			<p><?php echo wp_kses( $preis, [ 'br' => [] ] ); ?></p>
			<p class="white">Praxis an der <?php echo esc_html( rs_kontakt( 'strasse' ) . ', ' . rs_kontakt( 'ort' ) ); ?></p>
			<a class="btn btn--white" href="<?php echo esc_url( rs_url( 'kontakt' ) ); ?>">Termin vereinbaren</a>
			<a class="aside-box__tel" href="<?php echo esc_attr( rs_tel_href() ); ?>">oder anrufen: <?php echo esc_html( preg_replace( '/^\+41\s?/', '0', rs_kontakt( 'telefon' ) ) ); ?></a>
		</div>
		<?php if ( $t && $t['studien'] ) : ?>
			<div class="card card--pad28 stack-6">
				<span class="eyebrow eyebrow--sm">Studienlage</span>
				<?php rs_studien_zeilen( $t['studien'], false ); ?>
				<a class="link-strong small mt-8" href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>#wissenschaft">Alle Quellen →</a>
			</div>
		<?php endif; ?>
		<p class="fine">Hypnosetherapie ist eine komplementäre Methode und ersetzt keine medizinische oder psychotherapeutische Behandlung.</p>
	</aside>
</section>

<section class="wrap section stack-20">
	<h2 class="h3 h3--md">Weitere Themen</h2>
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
