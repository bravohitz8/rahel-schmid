<?php
/**
 * Startseite (Entwurf «Website – Variante C»).
 */
get_header();
$kontakt = rs_url( 'kontakt' );
$angebot = rs_url( 'angebot' );
?>

<section class="wrap hero">
	<div class="hero__text">
		<?php rs_eyebrow( rs_e( 'hero_eyebrow' ) ); ?>
		<h1 class="h1 h1--xl"><?php echo rs_e( 'hero_titel' ); ?></h1>
		<p class="lead"><?php echo rs_r( 'hero_text' ); ?></p>
		<div class="btn-row">
			<a class="btn" href="<?php echo esc_url( $kontakt ); ?>"><?php echo rs_e( 'hero_btn1' ); ?></a>
			<a class="btn btn--outline" href="#anliegen"><?php echo rs_e( 'hero_btn2' ); ?></a>
		</div>
	</div>
	<img class="portrait" src="<?php echo esc_url( rs_portrait_url() ); ?>"<?php echo rs_live_img( 'page', rs_ctx()[0], 'portrait' ); ?> alt="Dr. Rahel Schmid, Hypnosetherapeutin in St. Gallen" width="420" height="525" fetchpriority="high" decoding="async">
</section>

<section class="wrap pt-48">
	<div class="trust">
		<?php for ( $n = 1; $n <= 4; $n++ ) : ?>
			<div class="trust__item"><span class="trust__big"><?php echo rs_e( "trust_{$n}_titel" ); ?></span><span class="trust__small"><?php echo rs_e( "trust_{$n}_text" ); ?></span></div>
		<?php endfor; ?>
	</div>
</section>

<section class="wrap section" id="anliegen">
	<div class="section-head">
		<h2 class="h2"><?php echo rs_e( 'anliegen_titel' ); ?></h2>
		<p class="section-head__note"><?php echo rs_e( 'anliegen_hinweis' ); ?></p>
	</div>
	<div class="tiles" role="tablist" aria-label="Themen">
		<?php $n = 0; foreach ( rs_themen() as $id => $t ) : ?>
			<button class="tile" type="button" role="tab" id="tab-<?php echo esc_attr( $id ); ?>" aria-controls="panel-<?php echo esc_attr( $id ); ?>" aria-selected="<?php echo 0 === $n ? 'true' : 'false'; ?>">
				<span class="tile__label"><?php echo esc_html( rs_thema_feld( $t, 'label' ) ); ?></span>
				<span class="tile__kw"><?php echo esc_html( rs_thema_feld( $t, 'stichworte' ) ); ?></span>
				<span class="tile__cta tile__cta--off"><?php echo rs_e( 'kachel_mehr' ); ?></span>
				<span class="tile__cta tile__cta--on"><?php echo rs_e( 'kachel_aktiv' ); ?></span>
			</button>
		<?php $n++; endforeach; ?>
	</div>
	<?php $n = 0; foreach ( rs_themen() as $id => $t ) :
		?>
		<div class="panel card card--lg" role="tabpanel" id="panel-<?php echo esc_attr( $id ); ?>" aria-labelledby="tab-<?php echo esc_attr( $id ); ?>"<?php echo 0 === $n ? '' : ' hidden'; ?>>
			<div class="panel__head">
				<span class="eyebrow"><?php echo esc_html( rs_thema_feld( $t, 'label' ) ); ?></span>
				<h3 class="h3 h3--lg"><?php echo esc_html( rs_thema_feld( $t, 'titel' ) ); ?></h3>
				<div class="btn-row mt-12">
					<a class="btn" href="<?php echo esc_url( $kontakt ); ?>"><?php echo rs_e( 'panel_btn1' ); ?></a>
					<a class="btn btn--outline" href="<?php echo esc_url( rs_thema_url( $t ) ); ?>" aria-label="<?php echo esc_attr( rs_thema_feld( $t, 'titel' ) . ' – ' . rs_t( 'panel_btn2' ) ); ?>"><?php echo rs_e( 'panel_btn2' ); ?></a>
				</div>
			</div>
			<div class="panel__body"><?php echo rs_absaetze( rs_thema_feld( $t, 'kurztext' ) ); // phpcs:ignore ?></div>
		</div>
	<?php $n++; endforeach; ?>
</section>

<section class="wrap section">
	<div class="stack-14 mb-32">
		<?php rs_eyebrow( rs_e( 'angebot_eyebrow' ) ); ?>
		<h2 class="h2"><?php echo rs_e( 'angebot_titel' ); ?></h2>
	</div>
	<div class="grid grid--3">
		<?php
		$karten = [
			1 => [ $angebot . '#privat', '' ],
			2 => [ $angebot . '#unternehmen', 'offer--sage on-dark' ],
			3 => [ $angebot . '#sport', '' ],
		];
		foreach ( $karten as $k => [ $href, $mod ] ) : ?>
			<a class="offer <?php echo esc_attr( $mod ); ?>" href="<?php echo esc_url( $href ); ?>">
				<h3 class="h3"><?php echo rs_e( "ang_{$k}_titel" ); ?></h3>
				<p><?php echo rs_r( "ang_{$k}_text" ); ?></p>
				<span class="offer__preis"><?php echo rs_e( "ang_{$k}_preis" ); ?></span>
				<span class="offer__link"><?php echo rs_e( "ang_{$k}_link" ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="wrap section">
	<div class="sage-block on-dark grid grid--2-wide">
		<div class="stack-20">
			<h2 class="h2 h2--sm"><?php echo rs_e( 'wissen_titel' ); ?></h2>
			<p class="body"><?php echo rs_r( 'wissen_text' ); ?></p>
			<a class="link-strong" href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>"><?php echo rs_e( 'wissen_link' ); ?></a>
		</div>
		<div class="stack-14">
			<span class="kicker"><?php echo rs_e( 'studien_titel' ); ?></span>
			<div class="studien studien--dunkel">
				<?php foreach ( rs_zeilen( 'studienlage' ) as [ $a, $b ] ) : ?>
					<div class="studien__row"><span><?php echo $a; // phpcs:ignore ?></span><span class="studien__q"><?php echo $b; // phpcs:ignore ?></span></div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="wrap section media-row">
	<img class="portrait portrait--sm" src="<?php echo esc_url( rs_portrait_url() ); ?>" alt="Dr. Rahel Schmid, Hypnosetherapeutin in St. Gallen" width="340" height="425" loading="lazy" decoding="async">
	<div class="media-row__text stack-20">
		<?php rs_eyebrow( rs_e( 'ueber_eyebrow' ) ); ?>
		<h2 class="h2"><?php echo rs_e( 'ueber_titel' ); ?></h2>
		<?php echo rs_text( 'ueber_text', '', 'body' ); // phpcs:ignore ?>
		<a class="link-strong" href="<?php echo esc_url( rs_url( 'ueber-mich' ) ); ?>"><?php echo rs_e( 'ueber_link' ); ?></a>
	</div>
</section>

<section class="wrap section grid grid--2 grid--center">
	<div class="stack-18">
		<?php rs_eyebrow( rs_e( 'praxis_eyebrow' ) ); ?>
		<h2 class="h2"><?php echo rs_r( 'praxis_titel' ); ?></h2>
		<p class="body"><?php echo rs_r( 'praxis_text' ); ?></p>
		<a class="link-strong" href="<?php echo esc_url( $kontakt ); ?>#anreise"><?php echo rs_e( 'praxis_link' ); ?></a>
	</div>
	<?php rs_karte( 'karte--340' ); ?>
</section>

<?php get_footer(); ?>
