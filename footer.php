</main>
<div class="juosta juosta--tight" role="presentation"></div>

<footer class="site-footer">
	<div class="container footer-grid">

		<div class="footer-brand">
			<strong><?php bloginfo( 'name' ); ?></strong>
			<p>126 N. Lake Street<br>Mundelein, IL 60060</p>
		</div>

		<div class="footer-contact">
			<p>
				<a href="mailto:glm.ilinojus@gmail.com">glm.ilinojus@gmail.com</a><br>
				<a href="tel:+12247232616">(224) 723-2616</a>
			</p>
		</div>

		<div class="footer-sponsor">
			<img
				src="<?php echo esc_url( get_template_directory_uri() . '/assets/glm-sponsors.png' ); ?>"
				alt="GLM rėmėjai"
				loading="lazy"
				style="width:500px !important; height:300px !important; max-width:600px !important; object-fit:contain;"
			>
		</div>

		<div class="footer-social">
			<a href="https://www.facebook.com/gmokykla" target="_blank" rel="noopener">Facebook</a>
			<a href="https://www.instagram.com/gedimino_lituanistine" target="_blank" rel="noopener">Instagram</a>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>

</body>
</html>