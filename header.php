<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="site-nav" id="site-nav">
	<div class="site-nav__container">
		<div class="site-nav__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-nav__logo-text">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<div class="site-nav__menu md-show" id="primary-menu-container">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'site-nav__list',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>

		<div class="site-nav__cta md-show">
			<a href="#reservar" class="btn btn--primary">Reservar Ahora</a>
		</div>

		<button class="site-nav__toggle md-hide" id="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'viajes-ecocristal' ); ?>">
			<span class="material-symbols-outlined">menu</span>
		</button>
	</div>
	
	<!-- Mobile Menu Dropdown -->
	<div class="mobile-menu" id="mobile-menu">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'menu_class'     => 'mobile-menu__list',
				'container'      => false,
				'fallback_cb'    => false,
			)
		);
		?>
		<div class="mobile-menu__cta">
			<a href="#reservar" class="btn btn--primary">Reservar Ahora</a>
		</div>
	</div>
</nav>

<main id="primary" class="site-main">
