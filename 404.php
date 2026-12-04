<?php get_header(); ?>
<section class="wrap page-hero stack-24">
	<?php rs_eyebrow( 'Seite nicht gefunden' ); ?>
	<h1 class="h1">Diese Seite gibt es nicht (mehr).</h1>
	<p class="body body--18">Vielleicht findest du hier, was du suchst:</p>
	<div class="btn-row">
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Zur Startseite</a>
		<a class="btn btn--outline" href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>">Alle Themen</a>
	</div>
</section>
<?php get_footer(); ?>
