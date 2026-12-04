</main>
<footer class="site-footer on-dark">
	<div class="wrap site-footer__inner">
		<div class="site-footer__cta">
			<p class="site-footer__title"><?php echo rs_e( 'footer_titel', 'startseite' ); ?></p>
			<a class="btn btn--tint" href="<?php echo esc_url( rs_url( 'kontakt' ) ); ?>"><?php echo rs_e( 'footer_btn', 'startseite' ); ?></a>
		</div>
		<div class="site-footer__cols">
			<div class="site-footer__col">
				<span class="site-footer__head"><?php echo rs_e( 'footer_praxis', 'startseite' ); ?></span>
				<span><?php echo esc_html( rs_kontakt( 'strasse' ) ); ?><br><?php echo esc_html( rs_kontakt( 'ort' ) ); ?></span>
			</div>
			<div class="site-footer__col">
				<span class="site-footer__head"><?php echo rs_e( 'footer_kontakt', 'startseite' ); ?></span>
				<span><a href="<?php echo esc_attr( rs_tel_href() ); ?>"><?php echo esc_html( rs_kontakt( 'telefon' ) ); ?></a><br><a href="mailto:<?php echo esc_attr( rs_kontakt( 'email' ) ); ?>"><?php echo esc_html( rs_kontakt( 'email' ) ); ?></a></span>
			</div>
			<div class="site-footer__col">
				<span class="site-footer__head"><?php echo rs_e( 'footer_seiten', 'startseite' ); ?></span>
				<span><a href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>"><?php echo esc_html( get_the_title( get_page_by_path( 'hypnosetherapie' ) ) ?: 'Hypnosetherapie' ); ?></a> · <a href="<?php echo esc_url( rs_url( 'angebot' ) ); ?>"><?php echo esc_html( get_the_title( get_page_by_path( 'angebot' ) ) ?: 'Angebot' ); ?></a><br><a href="<?php echo esc_url( rs_url( 'ueber-mich' ) ); ?>"><?php echo esc_html( get_the_title( get_page_by_path( 'ueber-mich' ) ) ?: 'Über mich' ); ?></a> · <a href="<?php echo esc_url( rs_url( 'faq' ) ); ?>"><?php echo esc_html( get_the_title( get_page_by_path( 'faq' ) ) ?: 'FAQ' ); ?></a></span>
			</div>
			<div class="site-footer__col">
				<span class="site-footer__head"><?php echo rs_e( 'footer_social', 'startseite' ); ?></span>
				<?php rs_social_links( 'dunkel' ); ?>
			</div>
		</div>
		<div class="site-footer__bottom">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo rs_e( 'footer_copy', 'startseite' ); ?></span>
			<a href="<?php echo esc_url( rs_url( 'impressum' ) ); ?>"><?php echo esc_html( get_the_title( get_page_by_path( 'impressum' ) ) ?: 'Impressum' ); ?></a>
			<a href="<?php echo esc_url( rs_url( 'datenschutz' ) ); ?>"><?php echo esc_html( get_the_title( get_page_by_path( 'datenschutz' ) ) ?: 'Datenschutzbestimmung' ); ?></a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
