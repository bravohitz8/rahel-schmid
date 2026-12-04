<?php
/**
 * Über mich – Werdegang, Praxis, Diplome, Grundsatz.
 */
get_header();
$bild_id  = absint( rs_t( 'praxis_bild' ) );
$bild_url = $bild_id ? wp_get_attachment_image_url( $bild_id, 'large' ) : '';
$diplome  = [];
foreach ( [ 1 => [ 'vsh-mitgliedschaft.webp', 426, 600 ], 2 => [ 'vsh-diplom.webp', 800, 553 ], 3 => [ 'ngh-diplom.webp', 800, 600 ] ] as $n => [ $file, $w, $hh ] ) {
	$aid  = absint( rs_t( "diplom_{$n}_bild" ) );
	$name = trim( rs_t( "diplom_{$n}_name" ) );
	if ( '' === $name && ! $aid ) {
		continue;
	}
	$diplome[] = $aid
		? [ (string) wp_get_attachment_image_url( $aid, 'medium_large' ), (string) wp_get_attachment_image_url( $aid, 'full' ), $name, $w, $hh ]
		: [ rs_asset( 'img/' . $file ), rs_asset( 'img/' . $file ), $name, $w, $hh ];
}
?>
<section class="wrap hero hero--ueber">
	<div class="hero__text stack-24">
		<?php rs_eyebrow( rs_e( 'hero_eyebrow' ) ); ?>
		<h1 class="h1 h1--thema"><?php echo rs_e( 'hero_titel' ); ?></h1>
		<p class="lead"><?php echo rs_e( 'hero_text' ); ?></p>
	</div>
	<img class="portrait" src="<?php echo esc_url( rs_portrait_url() ); ?>" alt="Dr. Rahel Schmid, Hypnosetherapeutin in St. Gallen" width="420" height="525" fetchpriority="high" decoding="async">
</section>

<section class="wrap section grid grid--2 grid--gap72">
	<div class="stack-16"><?php echo rs_text( 'text_links', '', 'body' ); // phpcs:ignore ?></div>
	<div class="stack-16">
		<?php echo rs_text( 'text_rechts', '', 'body' ); // phpcs:ignore ?>
		<p class="signatur"><?php echo rs_e( 'signatur' ); ?></p>
	</div>
</section>

<section class="wrap section media-row media-row--praxis">
	<img class="praxis-foto" src="<?php echo esc_url( $bild_url ?: rs_asset( 'img/praxis.webp' ) ); ?>"<?php echo rs_live_img( 'page', rs_ctx()[0], 'praxis_bild' ); ?> alt="Praxisraum von Rahel Schmid an der Linsebühlstrasse 48 in St. Gallen" width="560" height="644" loading="lazy" decoding="async">
	<div class="media-row__text stack-18">
		<?php rs_eyebrow( rs_e( 'praxis_eyebrow' ) ); ?>
		<h2 class="h2"><?php echo rs_e( 'praxis_titel' ); ?></h2>
		<p class="body"><?php echo rs_r( 'praxis_text' ); ?></p>
		<a class="link-strong" href="<?php echo esc_url( rs_url( 'kontakt' ) ); ?>#anreise"><?php echo rs_e( 'praxis_link' ); ?></a>
	</div>
</section>

<section class="wrap section stack-28">
	<div class="stack-10"><?php rs_eyebrow( rs_e( 'diplome_eyebrow' ) ); ?><h2 class="h2"><?php echo rs_e( 'diplome_titel' ); ?></h2></div>
	<div class="grid grid--diplome">
		<?php foreach ( $diplome as [ $src, $full, $name, $w, $h ] ) : ?>
			<figure class="diplom">
				<a href="<?php echo esc_url( $full ); ?>" target="_blank" rel="noopener"><img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $name . ' – Rahel Schmid' ); ?>" width="<?php echo (int) $w; ?>" height="<?php echo (int) $h; ?>" loading="lazy" decoding="async"></a>
				<figcaption><?php echo esc_html( $name ); ?></figcaption>
			</figure>
		<?php endforeach; ?>
		<?php foreach ( array_filter( array_map( 'absint', explode( ',', rs_t( 'diplome' ) ) ) ) as $aid ) : ?>
			<figure class="diplom">
				<a href="<?php echo esc_url( (string) wp_get_attachment_image_url( $aid, 'full' ) ); ?>" target="_blank" rel="noopener"><?php echo wp_get_attachment_image( $aid, 'medium_large', false, [ 'loading' => 'lazy' ] ); ?></a>
				<figcaption><?php echo esc_html( wp_get_attachment_caption( $aid ) ?: get_the_title( $aid ) ); ?></figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
</section>

<section class="wrap section">
	<div class="sage-block on-dark grid grid--2-wide">
		<div class="stack-16">
			<h2 class="h2 h2--sm"><?php echo rs_e( 'grundsatz_titel' ); ?></h2>
			<p class="small-tint"><?php echo rs_r( 'grundsatz_hinweis' ); ?></p>
		</div>
		<p class="body"><?php echo rs_r( 'grundsatz_text' ); ?></p>
	</div>
</section>
<?php get_footer(); ?>
