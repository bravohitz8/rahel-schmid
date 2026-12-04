<?php get_header(); ?>
<section class="wrap page-hero stack-24">
	<?php rs_eyebrow( esc_html( rs_t( 'nf_eyebrow', 'startseite' ) ) ); ?>
	<h1 class="h1"><?php echo esc_html( rs_t( 'nf_titel', 'startseite' ) ); ?></h1>
	<p class="body body--18"><?php echo esc_html( rs_t( 'nf_text', 'startseite' ) ); ?></p>
	<div class="btn-row">
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Zur Startseite</a>
		<a class="btn btn--outline" href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>">Alle Themen</a>
	</div>
</section>
<?php get_footer(); ?>
