</main>
<footer class="site-footer on-dark">
	<div class="wrap site-footer__inner">
		<div class="site-footer__cta">
			<p class="site-footer__title">Ein erstes Gespräch – unverbindlich.</p>
			<a class="btn btn--tint" href="<?php echo esc_url( rs_url( 'kontakt' ) ); ?>">Termin vereinbaren</a>
		</div>
		<div class="site-footer__cols">
			<div class="site-footer__col">
				<span class="site-footer__head">Praxis</span>
				<span><?php echo esc_html( rs_kontakt( 'strasse' ) ); ?><br><?php echo esc_html( rs_kontakt( 'ort' ) ); ?></span>
			</div>
			<div class="site-footer__col">
				<span class="site-footer__head">Kontakt</span>
				<span><a href="<?php echo esc_attr( rs_tel_href() ); ?>"><?php echo esc_html( rs_kontakt( 'telefon' ) ); ?></a><br><a href="mailto:<?php echo esc_attr( rs_kontakt( 'email' ) ); ?>"><?php echo esc_html( rs_kontakt( 'email' ) ); ?></a></span>
			</div>
			<div class="site-footer__col">
				<span class="site-footer__head">Seiten</span>
				<span><a href="<?php echo esc_url( rs_url( 'hypnosetherapie' ) ); ?>">Hypnosetherapie</a> · <a href="<?php echo esc_url( rs_url( 'angebot' ) ); ?>">Angebot</a><br><a href="<?php echo esc_url( rs_url( 'ueber-mich' ) ); ?>">Über mich</a> · <a href="<?php echo esc_url( rs_url( 'faq' ) ); ?>">FAQ</a></span>
			</div>
			<div class="site-footer__col">
				<span class="site-footer__head">Folge mir</span>
				<?php rs_social_links( 'dunkel' ); ?>
			</div>
		</div>
		<div class="site-footer__bottom">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Rahel Schmid · Hypnose in St. Gallen und Region Wil bis Rorschach</span>
			<a href="<?php echo esc_url( rs_url( 'impressum' ) ); ?>">Impressum</a>
			<a href="<?php echo esc_url( rs_url( 'datenschutz' ) ); ?>">Datenschutzbestimmung</a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
