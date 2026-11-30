<?php
/**
 * Template Name: Front Page
 */

// ACF Fields - Hero
$hero_titulo = get_field('hero_titulo') ?: 'El Arcoíris que Cayó del Cielo.';
$hero_subtitulo = get_field('hero_subtitulo') ?: 'Explora la magia de Caño Cristales y los tesoros ocultos de La Macarena. Experiencias auténticas guiadas por expertos locales en el corazón del Meta.';
$hero_fondo = get_field('hero_fondo') ?: get_template_directory_uri() . '/assets/images/hero-bg.jpg';

// ACF Fields - Destinos
$destinos_titulo = get_field('destinos_titulo') ?: 'Destinos Destacados';
$destinos_subtitulo = get_field('destinos_subtitulo') ?: 'Lugares prístinos donde la naturaleza muestra su paleta más vibrante. Descubre los rincones secretos de La Macarena.';

$d1_titulo = get_field('d1_titulo') ?: 'Los Ochos';
$d1_badge = get_field('d1_badge') ?: 'Eco-Ruta';
$d1_desc = get_field('d1_desc') ?: 'Formaciones rocosas únicas talladas por el agua durante milenios, creando piscinas naturales perfectas para admirar las macarenias.';
$d1_imagen = get_field('d1_imagen') ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCwyCYcb4O0d34cn6DJwKChEdP2rjNTV5YS4BCWdUSnC3TqzHYxvS50GVeYSzVliTt225UfSANgokeUuZT7bsPvV9EYL7_H8cDbefl8fhO599JHqw189R0V69cm--_KPVtCBKwKPMl5IgGlQRhcVuezYMEfj-oFdmIT5LPs9mV21ETQYnDa_8ZfhT6bXfhgF-zE3fb0xwShdQutaUjQVlzzMRk8uJ8K_ZFmqH6xEYxcZARC4cCNP5A248X1ldsgsRcN7fZumBwhNt-w';

$d2_titulo = get_field('d2_titulo') ?: 'El Sillón del Buda';
$d2_badge = get_field('d2_badge') ?: 'Cascadas';
$d2_desc = get_field('d2_desc') ?: 'Una majestuosa cascada escondida en la selva, ofreciendo un santuario de paz y la oportunidad de un refrescante baño en aguas cristalinas.';
$d2_imagen = get_field('d2_imagen') ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDVSMpvTP7JpLQAEoIuRkK1E9Dzbx7nGJtHlWDo-EIVe_jagLzjdiFsvyKJkz6FgROSAoRYHHqotWf8DOZbxzoYS6YRpBniL71nTljFIj22AP3ey_gYI5h7YpIq6hjJfxvqx5A4XhL3rDoMRGY-FufZdLSC9eThJxBQrsjACaKoMrG4VTq_3liUHBHjIGE3hOTmsPde6GbTGz5mgKe9TV8q61uyY0Au32awxw42FwxXDV4267DtbrFYycy15N6XU6j5nOZxG9_ZxP9T';

$d3_titulo = get_field('d3_titulo') ?: 'Caño Escondido';
$d3_badge = get_field('d3_badge') ?: 'Exclusivo';
$d3_desc = get_field('d3_desc') ?: 'Un sector menos transitado donde los colores se intensifican, ideal para la contemplación silenciosa y la fotografía de naturaleza.';
$d3_imagen = get_field('d3_imagen') ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuC4gZre30jhJ7XRhuY4sRIZ1OjtOhXCt9qHUlliIeq7WNoJWvfmGzI1xX8RZ80szeoBTy1kOQzMuQHqWmdMjf0DOnGUqGi51NN1PoKZsRb1C6Lu8s-J9jtxdgi3BPZ6K96tnJPUfzhOC7J0VYSOrsIQH6NEEse_1mkkSEiKx3mj_bZqKcGfPh_qVV-N2mcG1-I4QPvatxXbzjK3pgBQecVcxlcBbVf-k9OD-_TbCDUoCIGwhVECb4q1h4UMNOrzIyC1rafBJH-xHUIc';

$d4_titulo = get_field('d4_titulo') ?: 'Salto del Ángel';
$d4_badge = get_field('d4_badge') ?: 'Cascadas';
$d4_desc = get_field('d4_desc') ?: 'Una majestuosa caída de agua cristalina escondida en el corazón de la selva, donde el sonido de la naturaleza te invita a una desconexión total.';
$d4_imagen = get_field('d4_imagen') ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuC95rblfUZijIPPsTbbs85jP31VaJb5ty94TsNPCT5RrjCm7sX3KokZ-LkeLPdH-bhGyIMwtCNX0U7fTxe_PPV74YBvfHjZbyjhomqn7Ryo4Gfm0oD_E7HtAC23z5bTu53SNXUm5h8z05M4EZx9L1zluwPfsTtZM3AaBs1y7Exe-jFBKdUt5Rs-Da7pxW41UgWLWxj98PsVirPHNq7c4nAamLvAGc_SpI40Q3rVdl58I8ueEUQ9G8qqfJ12Gsag4oBRAoT54SSxSYmC';

// ACF Fields - ¿Por qué elegirnos?
$elegirnos_titulo = get_field('elegirnos_titulo') ?: '¿Por qué elegirnos?';
$elegirnos_desc = get_field('elegirnos_desc') ?: 'Más que una agencia, somos tus anfitriones en el corazón de Colombia, dedicados a brindar experiencias auténticas con impacto positivo.';
$elegirnos_p1_t = get_field('elegirnos_punto1_titulo') ?: 'Guías Locales Certificados';
$elegirnos_p1_d = get_field('elegirnos_punto1_desc') ?: 'Apoyo al desarrollo de la comunidad en La Macarena. Expertos que conocen cada secreto de la selva.';
$elegirnos_p2_t = get_field('elegirnos_punto2_titulo') ?: 'Turismo Sostenible';
$elegirnos_p2_d = get_field('elegirnos_punto2_desc') ?: 'Compromiso real con el cuidado del parque nacional. Operamos bajo estrictos protocolos ambientales.';
$elegirnos_p3_t = get_field('elegirnos_punto3_titulo') ?: 'Todo Incluido Real';
$elegirnos_p3_d = get_field('elegirnos_punto3_desc') ?: 'Sin sorpresas ni cobros ocultos en el destino. Todo lo que necesitas está contemplado desde el inicio.';

// ACF Fields - Planes
$planes_titulo = get_field('planes_titulo') ?: 'Nuestros Planes';
$planes_desc = get_field('planes_desc') ?: 'Elige la aventura que mejor se adapte a tu espíritu explorador.';
$p1_n = get_field('plan1_nombre') ?: 'Plan Relámpago';
$p1_d = get_field('plan1_duracion') ?: '2 Días / 1 Noche';
$p1_p = get_field('plan1_precio') ?: '$1.200.000 COP';
$p1_dest = get_field('plan1_destinos') ?: 'Caño Cristales (Sector Principal).';
$p1_inc = get_field('plan1_incluye') ?: 'Transporte local, hospedaje, guía y seguros.';
$p1_dif = get_field('plan1_dificultad') ?: 'Baja.';

$p2_n = get_field('plan2_nombre') ?: 'Aventura Macarena';
$p2_d = get_field('plan2_duracion') ?: '3 Días / 2 Noches';
$p2_p = get_field('plan2_precio') ?: '$1.650.000 COP';
$p2_dest = get_field('plan2_destinos') ?: 'Los Ochos, El Sillón y más.';
$p2_inc = get_field('plan2_incluye') ?: 'Pensión completa, traslados fluviales.';
$p2_dif = get_field('plan2_dificultad') ?: 'Media.';

$p3_n = get_field('plan3_nombre') ?: 'Expedición Arcoíris';
$p3_d = get_field('plan3_duracion') ?: '4 Días / 3 Noches';
$p3_p = get_field('plan3_precio') ?: '$2.100.000 COP';
$p3_dest = get_field('plan3_destinos') ?: 'Recorrido profundo por Caño Cristales.';
$p3_inc = get_field('plan3_incluye') ?: 'Fotógrafo guía, talleres culturales.';
$p3_dif = get_field('plan3_dificultad') ?: 'Media.';

$p4_n = get_field('plan4_nombre') ?: 'Ruta del Guayabero';
$p4_d = get_field('plan4_duracion') ?: '5 Días / 4 Noches';
$p4_p = get_field('plan4_precio') ?: '$2.800.000 COP';
$p4_dest = get_field('plan4_destinos') ?: 'Delfines rosados y Ciudad de Piedra.';
$p4_inc = get_field('plan4_incluye') ?: 'Todo incluido, experiencias VIP.';
$p4_dif = get_field('plan4_dificultad') ?: 'Alta.';
$p4_b = get_field('plan4_badge') ?: 'Más comprado';

// ACF Fields - 4 Pasos
$pasos_titulo = get_field('pasos_titulo') ?: 'Tu viaje en 4 pasos';
$pasos_desc = get_field('pasos_desc') ?: 'Hacemos que tu experiencia sea fluida y sin complicaciones desde el primer contacto.';
$paso1_t = get_field('paso1_titulo') ?: 'Elige tu plan';
$paso1_d = get_field('paso1_desc') ?: 'Selecciona el paquete que mejor se adapte a tu tiempo y presupuesto.';
$paso2_t = get_field('paso2_titulo') ?: 'Reserva fácil';
$paso2_d = get_field('paso2_desc') ?: 'Envíanos tu documento; nosotros gestionamos todos los permisos ambientales.';
$paso3_t = get_field('paso3_titulo') ?: 'Coordinamos todo';
$paso3_d = get_field('paso3_desc') ?: 'Definimos los puntos de encuentro y transporte para tu llegada a La Macarena.';
$paso4_t = get_field('paso4_titulo') ?: '¡Disfrutas!';
$paso4_d = get_field('paso4_desc') ?: 'Vive la magia del río de los siete colores con la tranquilidad de estar en buenas manos.';

// ACF Fields - FAQ
$faq_titulo = get_field('faq_titulo') ?: 'Respuestas que te ayudan a decidir con confianza';
$faq_desc = get_field('faq_desc') ?: 'Nuestras respuestas a tus dudas más comunes para que prepares tu viaje al río de los siete colores.';
$faq_btn_t = get_field('faq_btn_texto') ?: 'Contactar';
$faq_btn_l = get_field('faq_btn_link') ?: '#';

function get_badge_icon($badge_text) {
	$badge_text_lower = strtolower($badge_text);
	if (strpos($badge_text_lower, 'eco') !== false) return 'eco';
	if (strpos($badge_text_lower, 'cascada') !== false || strpos($badge_text_lower, 'agua') !== false) return 'water_drop';
	if (strpos($badge_text_lower, 'exclusivo') !== false || strpos($badge_text_lower, 'premium') !== false) return 'star';
	return 'label';
}
?>

<!DOCTYPE html><html lang="es" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Caño Cristales | Experiencia Serena</title>
<?php get_template_part( 'template-parts/head-tailwind' ); ?>
<style>
/* Front page specific styles */
.flip-card {
    perspective: 1200px;
    width: 100%;
    max-width: 320px;
    height: 400px;
}
.flip-card-inner {
    position: relative;
    width: 100%;
    height: 100%;
    transition: transform 0.7s cubic-bezier(0.4, 0.2, 0.2, 1);
    transform-style: preserve-3d;
}
.flip-card:hover .flip-card-inner {
    transform: rotateY(180deg);
}
.flip-card-front, .flip-card-back {
    position: absolute;
    width: 100%;
    height: 100%;
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 32px;
    border: 1px solid rgba(225, 190, 189, 0.3);
    background: white;
}
.flip-card-back {
    transform: rotateY(180deg);
    background: linear-gradient(135deg, #86001c 0%, #a82030 100%);
    color: white;
}
</style>
<?php wp_head(); ?>
</head>
<body class="bg-background text-on-background font-body-md antialiased overflow-x-hidden selection:bg-primary-container selection:text-on-primary-container">

<?php get_template_part( 'template-parts/navbar' ); ?>

<?php
// Hero with CTAs
ob_start();
?>
<div class="flex flex-col sm:flex-row gap-4">
<a class="inline-flex items-center justify-center bg-primary text-on-primary font-label-md text-label-md px-8 py-4 rounded-lg hover:opacity-80 transition-all duration-300 shadow-[0_10px_30px_rgba(134,0,28,0.2)] hover:shadow-[0_15px_40px_rgba(134,0,28,0.3)] hover:-translate-y-1 transform group" href="#planes">
    Ver Planes 2026
    <span class="material-symbols-outlined ml-2 group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
<a class="inline-flex items-center justify-center border-2 border-on-primary text-on-primary font-label-md text-label-md px-8 py-4 rounded-lg hover:bg-on-primary hover:text-primary transition-all duration-300 backdrop-blur-sm group" href="#whatsapp">
<span class="material-symbols-outlined mr-2">chat</span>
    Hablemos por WhatsApp
</a>
</div>
<?php
$hero_cta = ob_get_clean();

get_template_part( 'template-parts/hero', null, array(
    'title'      => $hero_titulo,
    'subtitle'   => $hero_subtitulo,
    'background' => $hero_fondo,
    'cta'        => $hero_cta,
) );
?>

<!-- Destinos Destacados -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto relative">
<div class="text-center mb-16">
<h2 class="text-headline-lg font-headline-md text-primary mb-4"><?php echo esc_html( $destinos_titulo ); ?></h2>
<p class="text-body-lg font-body-md text-on-surface-variant max-w-2xl mx-auto"><?php echo nl2br( esc_html( $destinos_subtitulo ) ); ?></p>
</div>
<div class="relative group/carousel">
<!-- Navigation Buttons -->
<button class="absolute -left-4 md:-left-12 top-1/2 -translate-y-1/2 z-20 bg-white/80 hover:bg-white text-primary p-3 rounded-full shadow-lg transition-all opacity-0 group-hover/carousel:opacity-100 hidden md:flex items-center justify-center border border-outline-variant" onclick="manualScroll('prev')">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<button class="absolute -right-4 md:-right-12 top-1/2 -translate-y-1/2 z-20 bg-white/80 hover:bg-white text-primary p-3 rounded-full shadow-lg transition-all opacity-0 group-hover/carousel:opacity-100 hidden md:flex items-center justify-center border border-outline-variant" onclick="manualScroll('next')">
<span class="material-symbols-outlined">chevron_right</span>
</button>
<!-- Carousel Container -->
<div class="flex overflow-x-auto gap-8 pb-8 snap-x snap-mandatory no-scrollbar scroll-smooth" id="destinos-carousel">
<!-- Card 1 -->
<div class="min-w-full md:min-w-[calc(50%-16px)] lg:min-w-[calc(33.333%-22px)] snap-start">
<div class="relative h-[550px] rounded-[32px] overflow-hidden shadow-lg group cursor-pointer transition-transform duration-500 hover:-translate-y-2">
<img alt="Los Ochos" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?php echo esc_url( $d1_imagen ); ?>">
<div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
<div class="absolute top-6 left-6 bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full flex items-center gap-2 border border-white/10">
<span class="material-symbols-outlined text-sm text-white">eco</span>
<span class="text-label-md font-label-md text-white">Eco-Ruta</span>
</div>
<div class="absolute bottom-0 left-0 w-full p-8 flex flex-col gap-4">
<div>
<h3 class="text-headline-sm font-headline-md text-white mb-2"><?php echo esc_html( $d1_titulo ); ?></h3>
<p class="text-body-md font-body-md text-white/80 line-clamp-3"><?php echo nl2br( esc_html( $d1_desc ) ); ?></p>
</div>
<a class="w-full bg-white text-on-surface font-label-md text-label-md py-4 rounded-full text-center hover:bg-surface-container transition-colors shadow-lg" href="#">Explorar ahora</a>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="min-w-full md:min-w-[calc(50%-16px)] lg:min-w-[calc(33.333%-22px)] snap-start">
<div class="relative h-[550px] rounded-[32px] overflow-hidden shadow-lg group cursor-pointer transition-transform duration-500 hover:-translate-y-2">
<img alt="El Sillón del Buda" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?php echo esc_url( $d2_imagen ); ?>">
<div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
<div class="absolute top-6 left-6 bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full flex items-center gap-2 border border-white/10">
<span class="material-symbols-outlined text-sm text-white">water_drop</span>
<span class="text-label-md font-label-md text-white">Cascadas</span>
</div>
<div class="absolute bottom-0 left-0 w-full p-8 flex flex-col gap-4">
<div>
<h3 class="text-headline-sm font-headline-md text-white mb-2"><?php echo esc_html( $d2_titulo ); ?></h3>
<p class="text-body-md font-body-md text-white/80 line-clamp-3"><?php echo nl2br( esc_html( $d2_desc ) ); ?></p>
</div>
<a class="w-full bg-white text-on-surface font-label-md text-label-md py-4 rounded-full text-center hover:bg-surface-container transition-colors shadow-lg" href="#">Explorar ahora</a>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="min-w-full md:min-w-[calc(50%-16px)] lg:min-w-[calc(33.333%-22px)] snap-start">
<div class="relative h-[550px] rounded-[32px] overflow-hidden shadow-lg group cursor-pointer transition-transform duration-500 hover:-translate-y-2">
<img alt="Caño Escondido" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?php echo esc_url( $d3_imagen ); ?>">
<div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
<div class="absolute top-6 left-6 bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full flex items-center gap-2 border border-white/10">
<span class="material-symbols-outlined text-sm text-white">star</span>
<span class="text-label-md font-label-md text-white">Exclusivo</span>
</div>
<div class="absolute bottom-0 left-0 w-full p-8 flex flex-col gap-4">
<div>
<h3 class="text-headline-sm font-headline-md text-white mb-2"><?php echo esc_html( $d3_titulo ); ?></h3>
<p class="text-body-md font-body-md text-white/80 line-clamp-3"><?php echo nl2br( esc_html( $d3_desc ) ); ?></p>
</div>
<a class="w-full bg-white text-on-surface font-label-md text-label-md py-4 rounded-full text-center hover:bg-surface-container transition-colors shadow-lg" href="#">Explorar ahora</a>
</div>
</div>
</div>
<!-- Card 4 -->
<div class="min-w-full md:min-w-[calc(50%-16px)] lg:min-w-[calc(33.333%-22px)] snap-start">
<div class="relative h-[550px] rounded-[32px] overflow-hidden shadow-lg group cursor-pointer transition-transform duration-500 hover:-translate-y-2">
<img alt="Salto del Ángel" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?php echo esc_url( $d4_imagen ); ?>">
<div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
<div class="absolute top-6 left-6 bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full flex items-center gap-2 border border-white/10">
<span class="material-symbols-outlined text-sm text-white">water_drop</span>
<span class="text-label-md font-label-md text-white">Cascadas</span>
</div>
<div class="absolute bottom-0 left-0 w-full p-8 flex flex-col gap-4">
<div>
<h3 class="text-headline-sm font-headline-md text-white mb-2"><?php echo esc_html( $d4_titulo ); ?></h3>
<p class="text-body-md font-body-md text-white/80 line-clamp-3"><?php echo nl2br( esc_html( $d4_desc ) ); ?></p>
</div>
<a class="w-full bg-white text-on-surface font-label-md text-label-md py-4 rounded-full text-center hover:bg-surface-container transition-colors shadow-lg" href="#">Explorar ahora</a>
</div>
</div>
</div></div>
<!-- Pagination Dots -->
<div class="flex justify-center gap-2 mt-8" id="carousel-dots">
<div class="h-2 w-8 rounded-full bg-primary transition-all cursor-pointer" onclick="scrollToIndex(0)"></div>
<div class="h-2 w-2 rounded-full bg-outline-variant hover:bg-primary/50 transition-all cursor-pointer" onclick="scrollToIndex(1)"></div>
<div class="h-2 w-2 rounded-full bg-outline-variant hover:bg-primary/50 transition-all cursor-pointer" onclick="scrollToIndex(2)"></div>
<div class="h-2 w-2 rounded-full bg-outline-variant hover:bg-primary/50 transition-all cursor-pointer" onclick="scrollToIndex(3)"></div></div>
</div>
</section>
<!-- Why Choose Us Section -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop text-on-primary bg-[#a82030]">
<div class="max-w-container-max mx-auto">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- Left: Heading Section -->
<div class="lg:col-span-5 mb-12 lg:mb-0">
<h2 class="text-headline-xl font-headline-md text-white mb-8 max-w-md"><?php echo esc_html( $elegirnos_titulo ); ?></h2>
<p class="text-body-lg font-body-md text-white max-w-sm">
          Más que una agencia, somos tus anfitriones en el corazón de Colombia, dedicados a brindar experiencias auténticas con impacto positivo.
        </p>
</div>
<!-- Right: Differentials Section -->
<div class="lg:col-span-7">
<div class="grid grid-cols-1 md:grid-cols-2 gap-12">
<!-- Item 1 -->
<div class="flex flex-col gap-4">
<span class="material-symbols-outlined text-4xl font-extralight text-white">groups_3</span>
<h3 class="text-headline-sm font-headline-md text-white">Guías Locales Certificados</h3>
<p class="text-body-md font-body-md text-white/80">
              Apoyo al desarrollo de la comunidad en La Macarena. Expertos que conocen cada secreto de la selva.
            </p>
</div>
<!-- Item 2 -->
<div class="flex flex-col gap-4">
<span class="material-symbols-outlined text-4xl font-extralight text-white">eco</span>
<h3 class="text-headline-sm font-headline-md text-white">Turismo Sostenible</h3>
<p class="text-body-md font-body-md text-white/80">
              Compromiso real con el cuidado del parque nacional. Operamos bajo estrictos protocolos ambientales.
            </p>
</div>
<!-- Item 3 -->
<div class="flex flex-col gap-4 md:col-span-2 lg:col-span-1">
<span class="material-symbols-outlined text-4xl font-extralight text-white">verified</span>
<h3 class="text-headline-sm font-headline-md text-white">Todo Incluido Real</h3>
<p class="text-body-md font-body-md text-white/80">
              Sin sorpresas ni cobros ocultos en el destino. Todo lo que necesitas está contemplado desde el inicio.
            </p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Plans Section -->
<section class="px-margin-mobile md:px-margin-desktop bg-surface-container-low relative pt-32 pb-section-gap" id="planes">
<div class="absolute top-0 left-0 w-full overflow-hidden leading-[0] transform rotate-180 -translate-y-[99%]">
<svg class="relative block w-[calc(100%+1.3px)] h-[80px]" data-name="Layer 1" preserveAspectRatio="none" viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg">
<path class="fill-surface-container-low" d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"></path>
</svg>
</div>
<div class="max-w-container-max mx-auto">
<div class="text-center mb-16">
<h2 class="text-headline-lg font-headline-md text-primary mb-4"><?php echo esc_html( $planes_titulo ); ?></h2>
<p class="text-body-lg font-body-md text-on-surface-variant max-w-2xl mx-auto">Elige la aventura que mejor se adapte a tu espíritu explorador.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-gutter justify-items-center">
<!-- Card 1: Relámpago -->
<div class="flip-card">
<div class="flip-card-inner">
<div class="flip-card-front shadow-sm">
<span class="material-symbols-outlined text-5xl text-primary mb-6">schedule</span>
<h3 class="text-headline-sm font-headline-md mb-2"><?php echo esc_html( $p1_n ); ?></h3>
<p class="text-label-md text-on-surface-variant mb-4">2 Días / 1 Noche</p>
<p class="text-headline-sm font-bold text-primary">$1.200.000 COP</p>
</div>
<div class="flip-card-back shadow-xl">
<h4 class="font-headline-md text-xl mb-4">Detalles del Viaje</h4>
<ul class="text-body-md text-left space-y-2 mb-6">
<li class=""><strong class="font-bold">Destinos:</strong> Caño Cristales (Sector Principal).</li>
<li class=""><strong class="font-bold">Incluye:</strong> Transporte local, hospedaje, guía y seguros.</li>
<li class=""><strong class="font-bold">Dificultad:</strong> Baja.</li>
</ul>
<button class="bg-white text-primary px-6 py-2 rounded-full font-label-md hover:bg-surface-container transition-colors">Saber más</button>
</div>
</div>
</div>
<!-- Card 2: Aventura Macarena -->
<div class="flip-card">
<div class="flip-card-inner">
<div class="flip-card-front shadow-sm">
<span class="material-symbols-outlined text-5xl text-primary mb-6">directions_boat</span>
<h3 class="text-headline-sm font-headline-md mb-2"><?php echo esc_html( $p2_n ); ?></h3>
<p class="text-label-md text-on-surface-variant mb-4">3 Días / 2 Noches</p>
<p class="text-headline-sm font-bold text-primary">$1.650.000 COP</p>
</div>
<div class="flip-card-back shadow-xl">
<h4 class="font-headline-md text-xl mb-4">Detalles del Viaje</h4>
<ul class="text-body-md text-left space-y-2 mb-6">
<li class=""><strong class="font-bold">Destinos:</strong> Los Ochos, El Sillón y más.</li>
<li class=""><strong class="font-bold">Incluye:</strong> Pensión completa, traslados fluviales.</li>
<li class=""><strong class="font-bold">Dificultad:</strong> Media.</li>
</ul>
<button class="bg-white text-primary px-6 py-2 rounded-full font-label-md hover:bg-surface-container transition-colors">Saber más</button>
</div>
</div>
</div>
<!-- Card 3: Expedición Arcoíris -->
<div class="flip-card">
<div class="flip-card-inner">
<div class="flip-card-front shadow-sm">
<span class="material-symbols-outlined text-5xl text-primary mb-6">photo_camera</span>
<h3 class="text-headline-sm font-headline-md mb-2"><?php echo esc_html( $p3_n ); ?></h3>
<p class="text-label-md text-on-surface-variant mb-4">4 Días / 3 Noches</p>
<p class="text-headline-sm font-bold text-primary">$2.100.000 COP</p>
</div>
<div class="flip-card-back shadow-xl">
<h4 class="font-headline-md text-xl mb-4">Detalles del Viaje</h4>
<ul class="text-body-md text-left space-y-2 mb-6">
<li class=""><strong class="font-bold">Destinos:</strong> Recorrido profundo por Caño Cristales.</li>
<li class=""><strong class="font-bold">Incluye:</strong> Fotógrafo guía, talleres culturales.</li>
<li class=""><strong class="font-bold">Dificultad:</strong> Media.</li>
</ul>
<button class="bg-white text-primary px-6 py-2 rounded-full font-label-md hover:bg-surface-container transition-colors">Saber más</button>
</div>
</div>
</div>
<!-- Card 4: Ruta del Guayabero -->
<div class="flip-card">
<div class="flip-card-inner">
<div class="flip-card-front relative">
<div class="absolute top-6 right-6 bg-primary text-on-primary text-[10px] py-1 px-3 rounded-full font-bold uppercase tracking-wider shadow-sm z-30">
                    Más comprado
                </div>
<span class="material-symbols-outlined text-5xl text-primary mb-6">nature_people</span>
<h3 class="text-headline-sm font-headline-md mb-2"><?php echo esc_html( $p4_n ); ?></h3>
<p class="text-label-md text-on-surface-variant mb-4">5 Días / 4 Noches</p>
<p class="text-headline-sm font-bold text-primary">$2.800.000 COP</p>
</div>
<div class="flip-card-back">
<h4 class="font-headline-md text-xl mb-4">Detalles del Viaje</h4>
<ul class="text-body-md text-left space-y-2 mb-6">
<li class=""><strong class="font-bold">Destinos:</strong> Delfines rosados y Ciudad de Piedra.</li>
<li class=""><strong class="font-bold">Incluye:</strong> Todo incluido, experiencias VIP.</li>
<li class=""><strong class="font-bold">Dificultad:</strong> Alta.</li>
</ul>
<button class="bg-white text-primary px-8 py-2.5 rounded-full font-label-md hover:bg-surface-container transition-colors shadow-md">Saber más</button>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Your Trip in 4 Steps Section -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop relative bg-[#a82030]">
<div class="absolute top-0 left-0 w-full overflow-hidden leading-[0] transform rotate-180 -translate-y-[99%]">
<svg class="relative block w-[calc(100%+1.3px)] h-[80px]" data-name="Layer 1" preserveAspectRatio="none" viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg">
<path class="fill-[#a82030]" d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"></path>
</svg>
</div>
<div class="max-w-container-max mx-auto">
<div class="text-center mb-20">
<h2 class="text-headline-lg font-headline-md text-white mb-4"><?php echo esc_html( $pasos_titulo ); ?></h2>
<p class="text-body-lg font-body-md text-white/90 max-w-2xl mx-auto">Hacemos que tu experiencia sea fluida y sin complicaciones desde el primer contacto.</p>
</div>
<div class="relative">
<!-- Progress Line (Desktop) -->
<div class="hidden md:block absolute top-12 left-[10%] right-[10%] h-0.5 bg-white/20"></div>
<div class="grid grid-cols-1 md:grid-cols-4 gap-12 md:gap-8">
<!-- Step 1 -->
<div class="relative flex flex-col items-center text-center group">
<div class="w-24 h-24 rounded-full bg-white shadow-lg flex items-center justify-center mb-6 relative z-10 transition-transform duration-300 group-hover:-translate-y-2">
<span class="material-symbols-outlined text-4xl text-primary-container">explore</span>
<div class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-white text-primary-container text-label-md flex items-center justify-center font-bold shadow-md border border-primary-container/10">1</div>
</div>
<h3 class="text-headline-sm font-headline-md mb-2 text-white"><?php echo esc_html( $paso1_t ); ?></h3>
<p class="text-body-md font-body-md text-white/80">Selecciona el paquete que mejor se adapte a tu tiempo y presupuesto.</p>
</div>
<!-- Step 2 -->
<div class="relative flex flex-col items-center text-center group">
<div class="w-24 h-24 rounded-full bg-white shadow-lg flex items-center justify-center mb-6 relative z-10 transition-transform duration-300 group-hover:-translate-y-2">
<span class="material-symbols-outlined text-4xl text-primary-container">assignment_ind</span>
<div class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-white text-primary-container text-label-md flex items-center justify-center font-bold shadow-md border border-primary-container/10">2</div>
</div>
<h3 class="text-headline-sm font-headline-md mb-2 text-white"><?php echo esc_html( $paso2_t ); ?></h3>
<p class="text-body-md font-body-md text-white/80">Envíanos tu documento; nosotros gestionamos todos los permisos ambientales.</p>
</div>
<!-- Step 3 -->
<div class="relative flex flex-col items-center text-center group">
<div class="w-24 h-24 rounded-full bg-white shadow-lg flex items-center justify-center mb-6 relative z-10 transition-transform duration-300 group-hover:-translate-y-2">
<span class="material-symbols-outlined text-4xl text-primary-container">flight_takeoff</span>
<div class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-white text-primary-container text-label-md flex items-center justify-center font-bold shadow-md border border-primary-container/10">3</div>
</div>
<h3 class="text-headline-sm font-headline-md mb-2 text-white"><?php echo esc_html( $paso3_t ); ?></h3>
<p class="text-body-md font-body-md text-white/80">Definimos los puntos de encuentro y transporte para tu llegada a La Macarena.</p>
</div>
<!-- Step 4 -->
<div class="relative flex flex-col items-center text-center group">
<div class="w-24 h-24 rounded-full bg-white shadow-lg flex items-center justify-center mb-6 relative z-10 transition-transform duration-300 group-hover:-translate-y-2">
<span class="material-symbols-outlined text-4xl text-primary-container">auto_awesome</span>
<div class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-white text-primary-container text-label-md flex items-center justify-center font-bold shadow-md border border-primary-container/10">4</div>
</div>
<h3 class="text-headline-sm font-headline-md mb-2 text-white"><?php echo esc_html( $paso4_t ); ?></h3>
<p class="text-body-md font-body-md text-white/80">Vive la magia del río de los siete colores con la tranquilidad de estar en buenas manos.</p>
</div>
</div>
</div>
</div>
</section>
<!-- FAQ / Footer Contact Section -->
<section class="pt-32 pb-section-gap px-margin-mobile md:px-margin-desktop relative bg-surface text-on-surface">
<div class="max-w-container-max mx-auto">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
<div class="max-w-xl">
<h2 class="text-headline-xl font-headline-md mb-6 leading-tight text-primary"><?php echo esc_html( $faq_titulo ); ?></h2>
<p class="text-body-lg mb-10 text-on-surface-variant">Nuestras respuestas a tus dudas más comunes para que prepares tu viaje al río de los siete colores.</p>
<a class="inline-flex items-center justify-center font-label-md text-label-md px-8 py-4 rounded-lg hover:bg-surface-container transition-all duration-300 shadow-lg bg-primary text-on-primary" href="#">
          Contactar&nbsp;<span class="material-symbols-outlined ml-2">chat_bubble</span>
</a>
</div>
<div class="space-y-0">
<div class="border-b py-6 group cursor-pointer border-outline-variant">
<div class="flex justify-between items-center">
<h3 class="text-body-lg font-semibold text-primary"> Cuál es la mejor época para visitar Caño Cristales?</h3>
<span class="material-symbols-outlined text-primary">add</span>
</div>
</div>
<div class="border-b py-6 group cursor-pointer border-outline-variant">
<div class="flex justify-between items-center">
<h3 class="text-body-lg font-semibold text-primary"> Se puede nadar en el río?</h3>
<span class="material-symbols-outlined text-primary">add</span>
</div>
</div>
<div class="border-b py-6 group cursor-pointer border-outline-variant">
<div class="flex justify-between items-center">
<h3 class="text-body-lg font-semibold text-primary"> Por qué está prohibido el uso de bloqueador solar?</h3>
<span class="material-symbols-outlined text-primary">add</span>
</div>
</div>
<div class="border-b py-6 group cursor-pointer border-outline-variant">
<div class="flex justify-between items-center">
<h3 class="text-body-lg font-semibold text-primary"> Qué tipo de ropa debo llevar?</h3>
<span class="material-symbols-outlined text-primary">add</span>
</div>
</div>
<div class="border-b py-6 group cursor-pointer border-outline-variant">
<div class="flex justify-between items-center">
<h3 class="text-body-lg font-semibold text-primary"> Es seguro viajar a La Macarena?</h3>
<span class="material-symbols-outlined text-primary">add</span>
</div>
</div>
<div class="border-b py-6 group cursor-pointer border-outline-variant">
<div class="flex justify-between items-center">
<h3 class="text-body-lg font-semibold text-primary"> Necesito vacunas especiales?</h3>
<span class="material-symbols-outlined text-primary">add</span>
</div>
</div>
</div>
</div>
</div>
</section>

<?php get_template_part( 'template-parts/footer-main' ); ?>

<script>
    const carousel = document.getElementById('destinos-carousel');
    const dotsContainer = document.getElementById('carousel-dots');
    const dots = dotsContainer.children;
    let isUserInteracting = false;

    function manualScroll(direction) {
        isUserInteracting = true;
        const scrollAmount = carousel.offsetWidth;
        if (direction === 'next') {
            carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        } else {
            carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        }
    }

    function scrollToIndex(index) {
        isUserInteracting = true;
        const scrollAmount = carousel.offsetWidth;
        carousel.scrollTo({ left: scrollAmount * index, behavior: 'smooth' });
    }

    carousel.addEventListener('scroll', () => {
        const index = Math.round(carousel.scrollLeft / carousel.offsetWidth);
        updateDots(index);
    });

    function updateDots(activeIndex) {
        Array.from(dots).forEach((dot, idx) => {
            if (idx === activeIndex) {
                dot.classList.remove('w-2', 'bg-outline-variant');
                dot.classList.add('w-8', 'bg-primary');
            } else {
                dot.classList.remove('w-8', 'bg-primary');
                dot.classList.add('w-2', 'bg-outline-variant');
            }
        });
    }
</script>

<?php wp_footer(); ?>
</body></html>