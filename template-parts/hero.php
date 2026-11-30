<?php
/**
 * Reusable hero parallax section.
 *
 * Usage:
 *   get_template_part( 'template-parts/hero', null, array(
 *       'title'      => 'Hero Title',
 *       'subtitle'   => 'Hero subtitle text.',
 *       'background' => 'https://example.com/image.jpg',
 *       'cta'        => '<a href="#">Optional CTA HTML</a>',   // optional
 *   ) );
 *
 * @package Viajes_EcoCristal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title      = $args['title'] ?? '';
$subtitle   = $args['subtitle'] ?? '';
$background = $args['background'] ?? '';
$cta        = $args['cta'] ?? '';
?>
<header class="relative w-full h-screen min-h-[800px] flex items-center justify-start overflow-hidden pt-20 parallax-bg" style="background-image: linear-gradient(to right, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.2)), url('<?php echo esc_url( $background ); ?>');">
	<div class="relative z-10 w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop text-on-primary">
		<div class="max-w-2xl">
			<h1 class="text-headline-xl font-headline-md mb-6 leading-tight drop-shadow-lg"><?php echo esc_html( $title ); ?></h1>
			<p class="text-body-lg font-body-md mb-10 text-on-primary/90 drop-shadow-md">
				<?php echo nl2br( esc_html( $subtitle ) ); ?>
			</p>
			<?php if ( ! empty( $cta ) ) : ?>
				<?php echo $cta; // phpcs:ignore WordPress.Security.EscapeOutput -- CTA is pre-escaped by caller. ?>
			<?php endif; ?>
		</div>
	</div>
	<div class="fluid-divider">
		<svg data-name="Layer 1" preserveAspectRatio="none" viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg">
			<path class="shape-fill" d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"></path>
		</svg>
	</div>
</header>
