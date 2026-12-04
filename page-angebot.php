<?php
/**
 * Angebot – Privatpersonen, Unternehmen, Sportvereine.
 */
get_header();
$kontakt = rs_url( 'kontakt' );
?>
<section class="wrap page-hero stack-24">
	<?php rs_eyebrow( rs_e( 'hero_eyebrow' ) ); ?>
	<h1 class="h1"><?php echo rs_e( 'hero_titel' ); ?></h1>
	<nav class="seg mt-8" aria-label="Bereiche">
		<a class="seg__item is-active" href="#privat"><?php echo rs_e( 'seg_1' ); ?></a>
		<a class="seg__item" href="#unternehmen"><?php echo rs_e( 'seg_2' ); ?></a>
		<a class="seg__item" href="#sport"><?php echo rs_e( 'seg_3' ); ?></a>
	</nav>
</section>

<section class="wrap section stack-28" id="privat">
	<div class="stack-10"><?php rs_eyebrow( '01' ); ?><h2 class="h2"><?php echo rs_e( 'privat_titel' ); ?></h2></div>
	<div class="grid grid--2">
		<div class="card card--40">
			<h3 class="h3 h3--30"><?php echo rs_e( 'hyp_titel' ); ?></h3>
			<?php echo rs_text( 'hyp_text', '', 'body body--16' ); // phpcs:ignore ?>
			<div class="chips chips--sm">
				<?php foreach ( rs_themen() as $t ) : ?>
					<a class="chip chip--sand" href="<?php echo esc_url( rs_thema_url( $t ) ); ?>"><?php echo esc_html( rs_thema_feld( $t, 'label' ) ); ?></a>
				<?php endforeach; ?>
			</div>
			<?php echo rs_text( 'hyp_text2', '', 'body body--16' ); // phpcs:ignore ?>
			<a class="btn btn--start mt-auto" href="<?php echo esc_url( $kontakt ); ?>"><?php echo rs_e( 'hyp_btn' ); ?></a>
		</div>
		<div class="card card--40 card--sand">
			<span class="badge"><?php echo rs_e( 'well_badge' ); ?></span>
			<h3 class="h3 h3--30"><?php echo rs_e( 'well_titel' ); ?></h3>
			<?php echo rs_text( 'well_text', '', 'body body--16' ); // phpcs:ignore ?>
			<a class="btn btn--start mt-auto" href="<?php echo esc_url( $kontakt ); ?>"><?php echo rs_e( 'well_btn' ); ?></a>
		</div>
	</div>
	<div class="card card--preise"><?php rs_preise( rs_zeilen( 'privat_preise' ) ); ?></div>
</section>

<section class="wrap section" id="unternehmen">
	<div class="sage-block sage-block--32 on-dark stack-32">
		<div class="stack-10"><span class="kicker kicker--num">02</span><h2 class="h2"><?php echo rs_e( 'unt_titel' ); ?></h2></div>
		<div class="grid grid--2">
			<div class="card card--40 card--light">
				<span class="badge badge--sage"><?php echo rs_e( 'vw_badge' ); ?></span>
				<h3 class="h3 h3--30"><?php echo rs_e( 'vw_titel' ); ?></h3>
				<?php echo rs_text( 'vw_text', '', 'body body--16' ); // phpcs:ignore ?>
				<?php rs_preise( rs_zeilen( 'vw_preise' ) ); ?>
				<a class="btn btn--start mt-8" href="<?php echo esc_url( $kontakt ); ?>"><?php echo rs_e( 'vw_btn' ); ?></a>
			</div>
			<div class="card card--40 card--moss">
				<h3 class="h3 h3--30 white"><?php echo rs_e( 'ma_titel' ); ?></h3>
				<?php echo rs_text( 'ma_text', '', 'body body--16' ); // phpcs:ignore ?>
				<?php rs_preise( rs_zeilen( 'ma_preise' ), true ); ?>
				<a class="btn btn--white btn--start mt-8" href="<?php echo esc_url( $kontakt ); ?>"><?php echo rs_e( 'ma_btn' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="wrap section stack-28" id="sport">
	<div class="stack-10"><?php rs_eyebrow( '03' ); ?><h2 class="h2"><?php echo rs_e( 'sport_titel' ); ?></h2></div>
	<div class="grid grid--2 grid--start">
		<div class="card card--40">
			<h3 class="h3 h3--30"><?php echo rs_e( 'sp_titel' ); ?></h3>
			<?php echo rs_text( 'sp_text', '', 'body body--16' ); // phpcs:ignore ?>
			<a class="link-strong" href="<?php echo esc_url( rs_url( 'hypnosetherapie/hypnose-im-sport' ) ); ?>"><?php echo rs_e( 'sp_link' ); ?></a>
			<a class="btn btn--start mt-8" href="<?php echo esc_url( $kontakt ); ?>"><?php echo rs_e( 'sp_btn' ); ?></a>
		</div>
		<div class="card card--40 card--sand">
			<h3 class="h3 h3--30"><?php echo rs_e( 'sp_preise_titel' ); ?></h3>
			<?php rs_preise( rs_zeilen( 'sp_preise' ) ); ?>
			<a class="btn btn--start mt-8" href="<?php echo esc_url( $kontakt ); ?>"><?php echo rs_e( 'sp_preise_btn' ); ?></a>
		</div>
	</div>
	<p class="fine fine--14"><?php echo rs_r( 'hinweis' ); ?></p>
</section>
<?php get_footer(); ?>
