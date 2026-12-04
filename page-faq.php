<?php
/**
 * FAQ – häufige Fragen als Akkordeon (ohne JavaScript, mit <details>).
 */
get_header();
$first = true;
?>
<section class="wrap page-hero grid grid--faq">
	<div class="stack-24">
		<?php rs_eyebrow( rs_e( 'hero_eyebrow' ) ); ?>
		<h1 class="h1"><?php echo rs_e( 'hero_titel' ); ?></h1>
		<p class="body body--18"><?php echo rs_e( 'hero_text' ); ?> <a class="link-inline" href="<?php echo esc_url( rs_url( 'kontakt' ) ); ?>"><?php echo rs_e( 'hero_link' ); ?></a> <?php echo rs_e( 'hero_text2' ); ?></p>
	</div>
	<div class="faq">
		<?php foreach ( rs_faqs() as $k => [ $q, $a ] ) : ?>
			<details class="faq__item"<?php echo $first ? ' open' : ''; ?>>
				<summary class="faq__q"><span><?php echo rs_e( "faq_{$k}_q" ); ?></span><span class="faq__sign" aria-hidden="true"></span></summary>
				<div class="faq__a"><?php echo rs_text( "faq_{$k}_a", '', 'body' ); // phpcs:ignore ?></div>
			</details>
		<?php $first = false; endforeach; ?>
	</div>
</section>
<?php get_footer(); ?>
