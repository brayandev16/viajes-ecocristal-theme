</main><!-- #main -->

<footer class="site-footer">
	<div class="site-footer__container">
		<div class="site-footer__brand-info">
			<span class="site-footer__title"><?php bloginfo( 'name' ); ?></span>
			<p class="site-footer__copyright">
				&copy; <?php echo date('Y'); ?> <?php bloginfo( 'name' ); ?> Experiencia Serena. Todos los derechos reservados.
			</p>
		</div>
		
		<div class="site-footer__links">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_class'     => 'site-footer__nav-list',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
