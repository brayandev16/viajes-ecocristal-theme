<?php
/**
 * Reusable footer template part.
 *
 * Usage: get_template_part( 'template-parts/footer-main' );
 *
 * @package Viajes_EcoCristal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_bg = get_template_directory_uri() . '/assets/images/footer-bg.jpeg';
$logo_url  = 'https://lh3.googleusercontent.com/aida-public/AB6AXuAny76oJedGW7N4_GhyRgHnbT5u-50VFe5lTN8dWMwt8Gwh7cpDJHQZ-6ZJhGhBxTgVvadrL3S7GlViWefV3Rw8Z9KNKeZaF9pbfxxgkWJjqx02U1twTnVPF3O8mh_URQKbbxvetyYPKVHjiSB5XTc8P_JXIWq_J7ra9ufOZaqKzpH7YVly4P2ts8imSFeqIrqLT9YGJmQfiqbqIs2Tnx3TQwXbXb74MDAO99XKIR7alK4mOWLNLotP0uhUf0R9_5VqofxL98T0SiXY';
?>
<!-- Footer -->
<footer class="w-full px-margin-desktop py-section-gap text-white" style="background-image: linear-gradient(rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.7) 100%), linear-gradient(rgba(134, 0, 28, 0.4), rgba(134, 0, 28, 0.6)), url('<?php echo esc_url( $footer_bg ); ?>'); background-size: cover; background-position: center bottom; clip-path: polygon(0% 15%, 5% 12%, 10% 18%, 15% 10%, 20% 20%, 25% 15%, 30% 25%, 35% 20%, 40% 30%, 45% 25%, 50% 35%, 55% 28%, 60% 32%, 65% 22%, 70% 28%, 75% 18%, 80% 25%, 85% 12%, 90% 20%, 95% 10%, 100% 15%, 100% 100%, 0% 100%); margin-top: -80px; position: relative; z-index: 10;">
	<div class="max-w-container-max mx-auto pt-24 pb-12 flex flex-col md:flex-row justify-between items-center gap-8">
		<div class="flex items-center gap-4">
			<img alt="Caño Cristales Logo" class="h-12 w-12 rounded-full object-cover border-2 border-white/20" src="<?php echo esc_url( $logo_url ); ?>">
			<span class="text-headline-sm font-headline-md font-bold text-white drop-shadow-sm">Caño Cristales</span>
		</div>
		<div class="flex flex-wrap justify-center gap-8 text-label-md font-label-md text-white/80 drop-shadow-sm">
			<a class="hover:text-white transition-colors" href="#">Política de Privacidad</a>
			<a class="hover:text-white transition-colors" href="#">Términos y Condiciones</a>
			<a class="hover:text-white transition-colors" href="<?php echo esc_url( home_url( '/nosotros' ) ); ?>">Sobre Nosotros</a>
		</div>
		<div class="flex gap-4">
			<a class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center hover:bg-white/10 transition-all text-white" href="#">
				<span class="material-symbols-outlined text-xl">public</span>
			</a>
			<a class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center hover:bg-white/10 transition-all text-white" href="#">
				<span class="material-symbols-outlined text-xl">mail</span>
			</a>
		</div>
	</div>
	<div class="max-w-container-max mx-auto pb-8 text-center text-label-md text-white/40 drop-shadow-sm">
		&nbsp;<?php echo esc_html( gmdate( 'Y' ) ); ?> Caño Cristales Experiencia Serena. Todos los derechos reservados.
	</div>
</footer>
