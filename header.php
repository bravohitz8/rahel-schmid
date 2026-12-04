<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Zum Inhalt springen</a>
<?php if ( rs_t( 'rabatt_aktiv', 'startseite' ) ) : ?>
	<div class="rabatt">
		<strong><?php echo rs_e( 'rabatt_wert', 'startseite' ); ?></strong>
		<span><?php echo rs_e( 'rabatt_text', 'startseite' ); ?></span>
		<a href="<?php echo esc_url( rs_url( 'kontakt' ) ); ?>"><?php echo rs_e( 'rabatt_link', 'startseite' ); ?></a>
	</div>
<?php endif; ?>
<header class="site-header">
	<div class="wrap site-header__inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Startseite Rahel Schmid Hypnosetherapie"><?php echo rs_logo(); // phpcs:ignore -- SVG aus dem Theme ?></a>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
			<span class="nav-toggle__bars" aria-hidden="true"></span>
			<span class="screen-reader-text">Menü</span>
		</button>
		<?php get_template_part( 'template-parts/site-nav' ); ?>
	</div>
</header>
<main id="main" class="site-main">
