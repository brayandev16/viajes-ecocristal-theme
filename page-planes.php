<?php
/**
 * Template Name: Planes
 */

// Hero Fields
$hero_titulo = get_field('planes_hero_titulo') ?: 'Expediciones al Corazón del Arcoíris';
$hero_subtitulo = get_field('planes_hero_subtitulo') ?: 'Descubre la majestuosidad del río de los cinco colores con nuestros planes diseñados para ofrecer una experiencia inmersiva, confortable y en armonía con la naturaleza.';
$hero_fondo = get_template_directory_uri() . '/assets/images/hero-bg.jpg';

// Planes Section Fields
$seccion_titulo = get_field('planes_seccion_titulo') ?: 'Nuestros Planes';
$seccion_desc = get_field('planes_seccion_desc') ?: 'Seleccione la experiencia que mejor se adapte a su ritmo. Cada expedición está cuidadosamente curada para garantizar una conexión profunda con La Macarena.';

$planes_items = get_field('planes_items');
if (!$planes_items) {
    $planes_items = array(
        array(
            'titulo' => 'Plan Relámpago',
            'precio' => '$1.200.000 COP',
            'descripcion' => 'Una inmersión rápida pero intensa en los paisajes más emblemáticos de Caño Cristales.',
            'duracion' => '2 Días / 1 Noche',
            'alojamiento' => 'Hotel Estándar',
            'transporte' => 'Vuelo Incluido',
            'actividad' => 'Caminatas Cortas',
            'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCIhYg-U8_pppNAQGh6nYLR_N1VQX1WDiYTFSKyN8VeL06ReVJPiEg9jjFxZv8CGDSn6EtUfz5c7XQrTwgNvKWkYjXrHTdlr70Zh0llf8yPsUVJ7GH3nJKL2MRLA1LLdFgsetr7azg-790tPPaOSWq95sjGAgFpAeq2NmyI8-TnWnV1mLSWzoqVfYRBmV5v43Rab4WgbxiwpdVyLAvWA16kueJshI7HAL1QVusCLOKGF_zpxBPbKmZwuhY2Pd8EO33FTj1iptc54Na9',
            'estilo_visual' => 'mitad',
            'es_popular' => false
        ),
        array(
            'titulo' => 'Aventura Macarena',
            'precio' => '$1.650.000 COP',
            'descripcion' => 'El equilibrio perfecto entre exploración y descanso en el corazón de la serranía.',
            'duracion' => '3 Días / 2 Noches',
            'alojamiento' => 'Hotel Boutique',
            'transporte' => 'Vuelo Incluido',
            'actividad' => 'Rutas Medias',
            'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD5ERnsyifCrN63Yr5xASBNOIMJG0a3d8dhBWoVkzmceV3sGPm3M-DMPYM7p_ycWeTUtQQ4-WtlISyRMeMNfQXqsr6_pV_Hn7F-fY81MPDDRTcKJXC0dwVOF8ETgomMfnl25zmYRXNz1gldt9VJIMN1zwFMkYeOiWE_ITMqvvYh7gJuUHcMuEUAkxRodLTSiku9TMXpqiPuEhn5MieNCx2Nn85Zk453UeOVS1IVxU8LQdVFYwm-qsjaNeNevVkq9hXb7I-eFhWTO0i2',
            'estilo_visual' => 'mitad',
            'es_popular' => false
        ),
        array(
            'titulo' => 'Expedición Arcoíris',
            'precio' => '$2.100.000 COP',
            'descripcion' => 'Nuestra experiencia insignia. Una travesía completa para descubrir los rincones más escondidos y espectaculares del río, con tiempo para fotografiar y contemplar la magia del lugar.',
            'duracion' => '4 Días / 3 Noches',
            'alojamiento' => 'Lodge Superior',
            'transporte' => 'Vuelo + Bote Privado',
            'actividad' => 'Inmersión Total',
            'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCH8LHteBT9y082T3jeShFwf3GCljV-8NmjBMb3bnTF7QBzhP_k8wbbAGLlAnEbQKLTxJMO-6pfetTmak321Tz08v2OucDE5eZ7tRILTITNl26eTOWVVf_8gOPDU5LBzvG5UXLEr4zNMSTuZRYYu7m2Jy96pRSpFZBc4vLJCjyKPP1k5yNhVl-XmyrJuigQFzzfv5C8l9BH39crvJ7rBmEXANFgxDjf5WIsKFztIICjqgU7WYTzL1HvWcp5eli_RuXogBILVQtKjPd0',
            'estilo_visual' => 'destacado',
            'es_popular' => true
        ),
        array(
            'titulo' => 'Ruta del Guayabero',
            'precio' => '$2.800.000 COP',
            'descripcion' => 'El viaje definitivo para verdaderos exploradores. Navegue las aguas del río Guayabero, visite proyectos de conservación local y adéntrese en lo más profundo de La Macarena.',
            'duracion' => '5 Días / 4 Noches',
            'alojamiento' => 'Eco-Lodge Premium',
            'transporte' => 'Navegación Extensa',
            'actividad' => 'Contacto Local',
            'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCa3s4gmniYW_9YRbdk9MNzzkU7rS4BDW-PxO6nziSki1mN2jqVlPAi7JYguu5AFq58VGxlfjRLpADBrgymQv2in6G8YpOhsuYSGsbSQsFtoZ0MTZIGj2W85NHIKX7FpyUI_MUv7KkFoisJQUijcxDlPslG6mNMiY3pLRNXZ4c2YGEXJIzdpBYtS7AY8X0xYlZvN35ZoNJVnxU0DXYzIausJVeRsuCjrR2KMGBST4IUGdSLsvghkllrlSX_gw7vYRBI7ehECmjroc8A',
            'estilo_visual' => 'invertido',
            'es_popular' => false
        )
    );
}

// Inclusiones Section Fields
$inc_titulo = get_field('planes_inclusiones_titulo') ?: 'Qué incluyen nuestras expediciones';
$inc_desc = get_field('planes_inclusiones_desc') ?: 'Diseñamos cada viaje pensando en su comodidad y seguridad absoluta. Desde el momento en que aborda, nosotros nos encargamos de cada detalle para que usted solo se dedique a disfrutar.';

$inc_items = get_field('planes_inclusiones_items');
if (!$inc_items) {
    $inc_items = array(
        array('icono' => 'flight', 'titulo' => 'Vuelos Aéreos', 'descripcion' => 'Tiquetes aéreos ida y regreso desde Bogotá, Medellín o Villavicencio en vuelos chárter directos.'),
        array('icono' => 'explore', 'titulo' => 'Guías Locales', 'descripcion' => 'Acompañamiento experto de guías nativos certificados que conocen los secretos mejor guardados del río.'),
        array('icono' => 'restaurant', 'titulo' => 'Alimentación', 'descripcion' => 'Pensión completa: desayunos, almuerzos tipo fiambre en las excursiones y cenas con gastronomía local.'),
        array('icono' => 'health_and_safety', 'titulo' => 'Seguros y Permisos', 'descripcion' => 'Pólizas de asistencia médica total e ingresos pagos a Parques Nacionales Naturales y Cormacarena.')
    );
}

?>
<!DOCTYPE html><html lang="es" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title><?php the_title(); ?> | Caño Cristales</title>
<?php get_template_part( 'template-parts/head-tailwind' ); ?>
<?php wp_head(); ?>
</head>
<body class="bg-background text-on-background font-body-md antialiased selection:bg-primary-container selection:text-on-primary-container flex flex-col min-h-screen">

<?php get_template_part( 'template-parts/navbar' ); ?>

<main class="flex-grow">
<?php
// Hero with CTA
ob_start();
?>
<a href="#planes" class="inline-flex bg-primary text-on-primary px-8 py-4 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-md items-center gap-2 group">
        Explorar Paquetes
        <span class="material-symbols-outlined group-hover:translate-y-1 transition-transform">arrow_downward</span>
</a>
<?php
$hero_cta = ob_get_clean();

get_template_part( 'template-parts/hero', null, array(
    'title'      => $hero_titulo,
    'subtitle'   => $hero_subtitulo,
    'background' => $hero_fondo,
    'cta'        => $hero_cta,
) );
?>

<!-- Planes Section -->
<section id="planes" class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<div class="text-center mb-16">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-4"><?php echo esc_html( $seccion_titulo ); ?></h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">
    <?php echo nl2br( esc_html( $seccion_desc ) ); ?>
</p>
</div>

<!-- Bento Grid Layout for Plans -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter">
<?php foreach ( $planes_items as $plan ) : 
    $estilo = $plan['estilo_visual'];
    $enlace = !empty($plan['enlace_pago']) ? esc_url($plan['enlace_pago']) : home_url('/contacto');
    
    if ($estilo === 'destacado') {
        $article_classes = "col-span-1 lg:col-span-12 bg-surface-container-lowest rounded-xl shadow-[0_15px_40px_rgba(134,0,28,0.06)] overflow-hidden hover:-translate-y-1 transition-transform duration-300 border border-primary/20 flex flex-col md:flex-row relative";
        $img_wrapper_classes = "md:w-2/5 h-64 md:h-auto bg-surface-variant relative overflow-hidden";
        $content_wrapper_classes = "p-8 md:p-10 flex flex-col justify-center flex-grow bg-white";
    } elseif ($estilo === 'invertido') {
        $article_classes = "col-span-1 lg:col-span-12 bg-surface-container-lowest rounded-xl shadow-[0_10px_30px_rgba(134,0,28,0.04)] overflow-hidden hover:-translate-y-1 transition-transform duration-300 border border-surface-variant/30 flex flex-col md:flex-row-reverse relative";
        $img_wrapper_classes = "md:w-1/3 h-64 md:h-auto bg-surface-variant relative overflow-hidden";
        $content_wrapper_classes = "p-8 md:p-10 flex flex-col justify-center flex-grow bg-white";
    } else {
        $article_classes = "col-span-1 lg:col-span-6 bg-surface-container-lowest rounded-xl shadow-[0_10px_30px_rgba(134,0,28,0.04)] overflow-hidden hover:-translate-y-1 transition-transform duration-300 border border-surface-variant/30 flex flex-col";
        $img_wrapper_classes = "h-48 md:h-64 bg-surface-variant w-full relative overflow-hidden";
        $content_wrapper_classes = "p-8 flex flex-col flex-grow bg-white";
    }
?>
<!-- Plan Item -->
<article class="<?php echo esc_attr( $article_classes ); ?>">
    <?php if ($estilo === 'destacado'): ?>
        <div class="absolute top-0 left-0 w-1 bg-primary h-full"></div>
    <?php endif; ?>

    <div class="<?php echo esc_attr( $img_wrapper_classes ); ?>" style="background-image: url('<?php echo esc_url( $plan['imagen'] ); ?>'); background-size: cover; background-position: center;">
        <?php if ($estilo === 'mitad'): ?>
            <div class="absolute top-4 right-4 bg-surface-container-lowest/90 backdrop-blur-sm px-4 py-2 rounded-full font-label-md text-label-md text-primary shadow-sm">
                <?php echo esc_html( $plan['precio'] ); ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="<?php echo esc_attr( $content_wrapper_classes ); ?>">
        <?php if ($estilo === 'destacado' || $estilo === 'invertido'): ?>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <?php if ($plan['es_popular']): ?>
                        <span class="inline-block px-3 py-1 bg-secondary-container text-on-secondary-container font-label-md text-xs rounded-full mb-3">Más Popular</span>
                    <?php endif; ?>
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-2"><?php echo esc_html( $plan['titulo'] ); ?></h3>
                </div>
                <div class="bg-surface-container-low px-4 py-2 rounded-full font-label-md text-label-md text-primary border border-outline-variant/30">
                    <?php echo esc_html( $plan['precio'] ); ?>
                </div>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant mb-8 max-w-2xl"><?php echo nl2br( esc_html( $plan['descripcion'] ) ); ?></p>
        <?php else: ?>
            <div class="mb-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-2"><?php echo esc_html( $plan['titulo'] ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant"><?php echo nl2br( esc_html( $plan['descripcion'] ) ); ?></p>
            </div>
        <?php endif; ?>

        <!-- Features Grid -->
        <?php if ($estilo === 'destacado'): ?>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8 border-t border-outline-variant/20 pt-6">
                <div class="flex flex-col gap-1">
                    <span class="material-symbols-outlined text-primary text-[28px]">schedule</span>
                    <span class="font-label-md text-sm text-on-surface mt-1">Duración</span>
                    <span class="font-body-md text-sm text-on-surface-variant"><?php echo esc_html( $plan['duracion'] ); ?></span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="material-symbols-outlined text-primary text-[28px]">bed</span>
                    <span class="font-label-md text-sm text-on-surface mt-1">Alojamiento</span>
                    <span class="font-body-md text-sm text-on-surface-variant"><?php echo esc_html( $plan['alojamiento'] ); ?></span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="material-symbols-outlined text-primary text-[28px]">directions_boat</span>
                    <span class="font-label-md text-sm text-on-surface mt-1">Transporte</span>
                    <span class="font-body-md text-sm text-on-surface-variant"><?php echo esc_html( $plan['transporte'] ); ?></span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="material-symbols-outlined text-primary text-[28px]">hiking</span>
                    <span class="font-label-md text-sm text-on-surface mt-1">Actividad</span>
                    <span class="font-body-md text-sm text-on-surface-variant"><?php echo esc_html( $plan['actividad'] ); ?></span>
                </div>
            </div>
            <a href="<?php echo $enlace; ?>" <?php echo !empty($plan['enlace_pago']) ? 'target="_blank"' : ''; ?> class="self-start bg-primary text-on-primary px-8 py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-md flex items-center gap-2">
                Reservar Expedición
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        <?php else: ?>
            <div class="<?php echo ($estilo === 'invertido') ? 'flex flex-wrap gap-6 mb-8' : 'grid grid-cols-2 gap-4 mb-8 mt-auto'; ?>">
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-secondary">schedule</span>
                    <span class="font-body-md text-sm"><?php echo esc_html( $plan['duracion'] ); ?></span>
                </div>
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-secondary">bed</span>
                    <span class="font-body-md text-sm"><?php echo esc_html( $plan['alojamiento'] ); ?></span>
                </div>
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-secondary"><?php echo ($estilo === 'invertido') ? 'directions_boat' : 'flight_takeoff'; ?></span>
                    <span class="font-body-md text-sm"><?php echo esc_html( $plan['transporte'] ); ?></span>
                </div>
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-secondary"><?php echo ($estilo === 'invertido') ? 'nature_people' : 'hiking'; ?></span>
                    <span class="font-body-md text-sm"><?php echo esc_html( $plan['actividad'] ); ?></span>
                </div>
            </div>
            <?php if ($estilo === 'invertido'): ?>
                <a href="<?php echo $enlace; ?>" <?php echo !empty($plan['enlace_pago']) ? 'target="_blank"' : ''; ?> class="self-start bg-surface-container-low text-primary border border-outline-variant/50 hover:bg-primary hover:text-on-primary hover:border-primary px-6 py-3 rounded-lg font-label-md text-label-md transition-all duration-300 block text-center">
                    Reservar Ahora
                </a>
            <?php else: ?>
                <a href="<?php echo $enlace; ?>" <?php echo !empty($plan['enlace_pago']) ? 'target="_blank"' : ''; ?> class="w-full bg-surface-container-low text-primary border border-outline-variant/50 hover:bg-primary hover:text-on-primary hover:border-primary px-6 py-3 rounded-lg font-label-md text-label-md transition-all duration-300 block text-center">
                    Reservar Ahora
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</article>
<?php endforeach; ?>
</div>
</section>

<!-- Contraste Section (Inclusions) -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop relative overflow-hidden">
<!-- Subtle organic shapes in background -->
<div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-10 pointer-events-none">
<svg class="absolute -top-20 -left-20 w-96 h-96 fill-current" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
<path d="M44.7,-76.4C58.3,-69.2,70,-56.1,78.8,-41.3C87.6,-26.5,93.5,-10.1,91.8,5.6C90.1,21.3,80.8,36.3,69.5,48.4C58.2,60.5,44.9,69.7,30.3,75.4C15.7,81.1,-0.2,83.4,-15.7,80.3C-31.2,77.2,-46.3,68.7,-58.5,56.7C-70.7,44.7,-80,29.2,-84.4,12.3C-88.8,-4.6,-88.3,-22.9,-80.4,-38.2C-72.5,-53.5,-57.2,-65.8,-41.7,-72.1C-26.2,-78.4,-10.5,-78.7,4.3,-83.8C19.1,-88.9,31.1,-83.6,44.7,-76.4Z" transform="translate(100 100)"></path>
</svg>
</div>
<div class="max-w-container-max mx-auto relative z-10">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
<div>
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg mb-6 text-primary"><?php echo esc_html( $inc_titulo ); ?></h2>
<p class="font-body-lg text-body-lg mb-8 max-w-lg text-primary">
    <?php echo nl2br( esc_html( $inc_desc ) ); ?>
</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<?php foreach ( $inc_items as $item ) : ?>
<!-- Inclusion Item -->
<div class="bg-surface-container-low border border-outline-variant/30 p-6 rounded-xl shadow-sm">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center mb-4">
<span class="material-symbols-outlined text-primary"><?php echo esc_html( $item['icono'] ); ?></span>
</div>
<h4 class="font-headline-sm text-headline-sm mb-2 text-on-surface"><?php echo esc_html( $item['titulo'] ); ?></h4>
<p class="font-body-md text-sm text-on-surface-variant"><?php echo esc_html( $item['descripcion'] ); ?></p>
</div>
<?php endforeach; ?>
</div>
</div>
</div>
</section>

</main>

<?php get_template_part( 'template-parts/footer-main' ); ?>
<?php wp_footer(); ?>
</body></html>
