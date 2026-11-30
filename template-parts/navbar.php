<?php
/**
 * Reusable navbar template part.
 *
 * Auto-detects the current page to highlight the active nav item.
 * All pages include this via: get_template_part( 'template-parts/navbar' );
 *
 * @package Viajes_EcoCristal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Detect active page from the assigned page template.
$active = '';
$slug   = get_page_template_slug();

if ( is_front_page() ) {
	$active = 'inicio';
} elseif ( $slug === 'page-planes.php' ) {
	$active = 'planes';
} elseif ( $slug === 'page-galeria.php' ) {
	$active = 'galeria';
} elseif ( $slug === 'page-nosotros.php' ) {
	$active = 'nosotros';
} elseif ( $slug === 'page-contacto.php' ) {
	$active = 'contacto';
}

// CSS classes.
$class_active = 'text-label-md font-label-md text-primary-fixed-dim font-bold border-b-2 border-primary-fixed-dim pb-1 hover:opacity-80 transition-opacity duration-300';
$class_normal = 'text-label-md font-label-md text-on-primary hover:text-tertiary-fixed-dim transition-colors duration-300 hover:opacity-80';

// Navigation items — edit ONCE, reflected everywhere.
$nav_items = array(
	array( 'label' => 'Inicio',         'url' => home_url( '/' ),         'key' => 'inicio' ),
	array( 'label' => 'Planes 2026',    'url' => home_url( '/planes' ),   'key' => 'planes' ),
	array( 'label' => 'Galería',        'url' => home_url( '/galeria' ),  'key' => 'galeria' ),
	array( 'label' => 'Sobre Nosotros', 'url' => home_url( '/nosotros' ), 'key' => 'nosotros' ),
	array( 'label' => 'Contacto',       'url' => home_url( '/contacto' ), 'key' => 'contacto' ),
);

$logo_url = 'https://lh3.googleusercontent.com/aida-public/AB6AXuAny76oJedGW7N4_GhyRgHnbT5u-50VFe5lTN8dWMwt8Gwh7cpDJHQZ-6ZJhGhBxTgVvadrL3S7GlViWefV3Rw8Z9KNKeZaF9pbfxxgkWJjqx02U1twTnVPF3O8mh_URQKbbxvetyYPKVHjiSB5XTc8P_JXIWq_J7ra9ufOZaqKzpH7YVly4P2ts8imSFeqIrqLT9YGJmQfiqbqIs2Tnx3TQwXbXb74MDAO99XKIR7alK4mOWLNLotP0uhUf0R9_5VqofxL98T0SiXY';
?>
<!-- TopNavBar -->
<nav class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-margin-desktop py-4 bg-transparent backdrop-blur-md dark:bg-transparent">
	<div class="flex items-center gap-4">
		<img alt="Caño Cristales Logo" class="h-10 w-10 rounded-full object-cover shadow-sm" src="<?php echo esc_url( $logo_url ); ?>">
		<span class="text-headline-sm font-headline-md font-bold text-on-primary dark:text-primary-fixed-dim">Caño Cristales</span>
	</div>

	<div class="hidden md:flex items-center gap-8">
		<?php foreach ( $nav_items as $item ) : ?>
			<a class="<?php echo ( $active === $item['key'] ) ? esc_attr( $class_active ) : esc_attr( $class_normal ); ?>" href="<?php echo ( $active === $item['key'] ) ? '#' : esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
		<?php endforeach; ?>
	</div>

	<div class="hidden md:block">
		<a class="inline-flex items-center justify-center bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-lg hover:opacity-80 transition-opacity duration-300 shadow-[0_10px_30px_rgba(134,0,28,0.2)] hover:shadow-[0_15px_40px_rgba(134,0,28,0.3)] hover:-translate-y-0.5 transform" href="<?php echo esc_url( home_url( '/planes' ) ); ?>">
			Reservar Ahora
		</a>
	</div>

	<button class="md:hidden text-on-primary" id="mobile-nav-toggle" aria-label="Abrir menú">
		<span class="material-symbols-outlined text-3xl">menu</span>
	</button>
</nav>
