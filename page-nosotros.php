<?php
/**
 * Template Name: Sobre Nosotros
 */

// ACF Fields - Hero
$hero_titulo = get_field('nosotros_hero_titulo') ?: 'Nuestra Esencia';
$hero_subtitulo = get_field('nosotros_hero_subtitulo') ?: 'Descubre la historia de pasión y respeto que nos une a La Macarena y a sus aguas cristalinas.';
$hero_fondo = get_template_directory_uri() . '/assets/images/hero-bg.jpg';

// ACF Fields - Historia
$historia_titulo = get_field('nosotros_historia_titulo') ?: 'Nuestras Raíces';
$historia_p1 = get_field('nosotros_historia_p1') ?: 'Nacimos del profundo respeto por la Sierra de la Macarena. Lo que comenzó como un pequeño grupo de guías locales apasionados por mostrar la belleza oculta de su hogar, ha evolucionado en una experiencia de lujo consciente.';
$historia_p2 = get_field('nosotros_historia_p2') ?: 'Creemos firmemente que el turismo puede ser una fuerza regenerativa. Cada expedición está diseñada no solo para maravillar, sino para educar y proteger el frágil ecosistema de la Macarenia clavigera.';
$historia_img = get_field('nosotros_historia_img') ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuB_4Srpp4xYwCha5fS0ynsJOOFQaU2qjdZvQHOe0SY6MFPlqmkrwSv5-zZfpi711VvrEEgMAfUHmo3wAFYj3orACymvb7doPhYITXJx3LWZFrA70Iqx5lfOwqewzKNXh0RC5d6i3Vq4y5f4bORantD-01qA5x2rH_jP61lLMlvA3-mOrAzaMJmALsSwq-mcxGflD6PsYAr0LxXpI6D8C5qgFVa0XMjum6vgKk6ii02Pyd6Ecb0aSUtkGHzhULhdznfLwmoHQXS-TCCr';

// ACF Fields - Misión y Visión
$vision_titulo = get_field('nosotros_vision_titulo') ?: 'Nuestra Visión';
$vision_desc = get_field('nosotros_vision_desc') ?: 'Ser el referente global de ecoturismo de lujo en Colombia, demostrando que la exclusividad y la conservación ambiental pueden coexistir en perfecta armonía, preservando la magia de Caño Cristales para las futuras generaciones.';
$mision_titulo = get_field('nosotros_mision_titulo') ?: 'Nuestra Misión';
$mision_desc = get_field('nosotros_mision_desc') ?: 'Ofrecer experiencias inmersivas y transformadoras que conecten a los viajeros con la naturaleza profunda, empoderando a las comunidades locales de La Macarena y financiando proyectos directos de conservación.';

// ACF Fields - Sostenibilidad
$sost_titulo = get_field('nosotros_sost_titulo') ?: 'Compromiso Profundo';
$sost_desc = get_field('nosotros_sost_desc') ?: 'La sostenibilidad no es un departamento, es el núcleo de nuestra existencia. Cada paso que damos en la sierra está medido y compensado.';
$sost_img = get_field('nosotros_sost_img') ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaJGbILfJGDA6np1XCAAXUa3Un6i8Uy0tzX8rT3XeU9k-egJkB4Ba2x81lMj8I3MChOj942juzCrpvQql44mJIaD4QQil4D4BpvFMwcP_RrBKa3sA8l-EXQcrT3vZdgFGWt8eKvrq3d-vN-JFymdHW9wOXwuxVNX04hfItgou29GpsojjmFoOswozhUsDSV7NrEggdPUc0cAla28dYDjC0xdYu_JQBaK4eoyPx6zpCDGyhoJlnfxIdKaq-WSQU3nxcg31I_qhPzBCCC9o';
$sost_items = get_field('nosotros_sost_items');
if (!$sost_items) {
    $sost_items = array(
        array(
            'icono' => 'check_circle',
            'titulo' => 'Cero Plásticos',
            'descripcion' => 'Eliminación total de plásticos de un solo uso en todas nuestras expediciones.'
        ),
        array(
            'icono' => 'group',
            'titulo' => 'Desarrollo Local',
            'descripcion' => 'El 100% de nuestros guías y equipo logístico son residentes de La Macarena.'
        ),
        array(
            'icono' => 'eco',
            'titulo' => 'Conservación Directa',
            'descripcion' => 'Donamos el 5% de nuestros ingresos a la reforestación de la zona de amortiguación.'
        )
    );
}

// ACF Fields - Equipo
$equipo_titulo = get_field('nosotros_equipo_titulo') ?: 'Guardianes del Río';
$equipo_desc = get_field('nosotros_equipo_desc') ?: 'Conoce a los expertos locales que te guiarán a través de los secretos mejor guardados de la serranía.';
$equipo_miembros = get_field('nosotros_equipo_miembros');
if (!$equipo_miembros) {
    $equipo_miembros = array(
        array(
            'foto' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDqcjVuyQUlcVIoMZAdRFuH4dgGzCu18zNQqh8uuGVgl9DTV--2AGeJ9TGubVAacQsAzHNsBelTAMl7BUZXzb_jKjQLhnJkKRo8Fi1MlO9rWmfFdPU8O7ww9QtMepKPyQOh84t1QrMnYcIl7Ff9ZigLD1ulwHBmZajaQX5xReeGu0e5cM93OqJYHwVACHKqkQDkW7edzdL4QI_rBYkDRNO2mqK4U0KYesUAFm36cB5wReUbG66WqByuQb12Idvw0Q1mk3lyCqowFBqR',
            'nombre' => 'Carlos Mendoza',
            'cargo' => 'Guía Naturalista Senior',
            'biografia' => 'Nacido en La Macarena, Carlos conoce cada recodo del río. Especialista en ornitología y flora endémica.'
        ),
        array(
            'foto' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBV_RYF18JwuEkSikJZyPMrM39hJ_mp_RZqVQ5b8W9cI-IIFvg5ehS3HwMLpGT0mtrFRWdQaAS0tbaHOC77BO56G6dS6Yto2PFbssXbpsVZq7XjuNP9DoXht0eW9EFrbrvzuaCqZaa_pdM209ylGzcx73xaGZ9vvYQyD344NY6de7efnqe9kntkeuz5AwL0uLlV_x52nzgG1Oz7IwxORl7GIcXXDeHjLBl9CwomAIktG3E_DtRFI9aqL_kJtfH_BPLuoPwdhgNo7E21',
            'nombre' => 'Elena Ramírez',
            'cargo' => 'Especialista en Conservación',
            'biografia' => 'Bióloga apasionada por la Macarenia clavigera. Lidera nuestros esfuerzos de monitoreo ambiental y educación.'
        ),
        array(
            'foto' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCNFpSPKqWKEJlvs1QLjpmyxsU85VTvpCyQLR0_ZkIW7SiKdJpmGgaVXUEhhQhzttOgYXtBjhKFMVQcHXF97ZusKdMW1RV8b02uYXTwth_RfaE_6HJuTEgcKdnv65OhmvSkwl8GuJ0RTVu1As2C_trpm1KELFpI5KrTt1lPN0GDDvRwnNPLDfZg-gfv6HKRJdlwA2F5Yjq3Bv9ftY4k7EjTrzPGK42EeoLkOWCZC5J_W145VhXe3rBnBFQi7mkWfwYNajZiP8CVCk7_',
            'nombre' => 'Mateo Silva',
            'cargo' => 'Director de Operaciones',
            'biografia' => 'Asegura que cada expedición fluya con la tranquilidad del río, manteniendo los más altos estándares de lujo y seguridad.'
        )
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
<body class="bg-surface-bright text-on-surface font-body-md antialiased overflow-x-hidden selection:bg-primary-fixed selection:text-on-primary-fixed">

<?php get_template_part( 'template-parts/navbar' ); ?>

<?php
// Hero
get_template_part( 'template-parts/hero', null, array(
    'title'      => $hero_titulo,
    'subtitle'   => $hero_subtitulo,
    'background' => $hero_fondo,
) );
?>

<main class="flex-grow">

<!-- Historia Section -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<div class="rounded-xl p-8 md:p-16 soft-shadow flex flex-col md:flex-row items-center gap-12 bg-white">
<div class="md:w-1/2">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-6"><?php echo esc_html( $historia_titulo ); ?></h2>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-6">
    <?php echo nl2br( esc_html( $historia_p1 ) ); ?>
</p>
<p class="font-body-md text-body-md text-on-surface-variant">
    <?php echo nl2br( esc_html( $historia_p2 ) ); ?>
</p>
</div>
<div class="md:w-1/2 w-full h-80 rounded-lg overflow-hidden soft-shadow relative">
<img alt="Nuestras raíces" class="w-full h-full object-cover" src="<?php echo esc_url( $historia_img ); ?>">
</div>
</div>
</section>

<!-- Misión y Visión Section -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-surface-bright">
<div class="grid grid-cols-1 md:grid-cols-2 gap-16">
<div class="flex flex-col items-center text-center p-8 bg-surface-container-lowest rounded-xl soft-shadow border border-surface-variant">
<span class="material-symbols-outlined text-primary text-5xl mb-6" style="font-variation-settings: 'FILL' 1;">visibility</span>
<h3 class="font-headline-md text-headline-md text-primary mb-4"><?php echo esc_html( $vision_titulo ); ?></h3>
<p class="font-body-md text-body-md text-on-surface-variant">
    <?php echo nl2br( esc_html( $vision_desc ) ); ?>
</p>
</div>
<div class="flex flex-col items-center text-center p-8 bg-surface-container-lowest rounded-xl soft-shadow border border-surface-variant">
<span class="material-symbols-outlined text-primary text-5xl mb-6" style="font-variation-settings: 'FILL' 1;">flag</span>
<h3 class="font-headline-md text-headline-md text-primary mb-4"><?php echo esc_html( $mision_titulo ); ?></h3>
<p class="font-body-md text-body-md text-on-surface-variant">
    <?php echo nl2br( esc_html( $mision_desc ) ); ?>
</p>
</div>
</div>
</section>

<!-- Sostenibilidad Section -->
<section class="py-section-gap text-on-primary relative overflow-hidden" style="background-image: url('https://lh3.googleusercontent.com/aida/ADBb0uiUZLScu5Aw970wzu3ypX2nyhM0zTz9H9DU4IECDDHYw97AZr6WfoFtDbuyv0WY2jhpPpR_bq0ovg5vyp2dWzlNHhDMwMF9puxup3EpB5t20Me-pWy08YzHjU4hJTNZ7QhpTxFAnHzkhWNSdl0hJnyUEIgKuEyEVWNYt_oQiEyYGDzoPh_LfV-Xs7LgiISJsj8pJmFCu4YRDcStYQbBR9RWUQWSQ2swRLH2ylnR2XaYYWibzUNZlljlrrIl'); background-size: cover; background-position: center center;">
<!-- Abstract wave background shape -->
<div class="absolute inset-0 opacity-10 pointer-events-none">
<svg class="absolute bottom-0 w-full h-auto" viewBox="0 0 1440 320">
<path d="M0,288L48,272C96,256,192,224,288,197.3C384,171,480,149,576,165.3C672,181,768,235,864,250.7C960,267,1056,245,1152,213.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z" fill="#ffffff" fill-opacity="1"></path>
</svg>
</div>
<div class="relative z-10 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto flex flex-col md:flex-row items-center gap-12">
<div class="md:w-1/2">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg mb-6"><?php echo esc_html( $sost_titulo ); ?></h2>
<p class="font-body-lg text-body-lg text-primary-fixed mb-6">
    <?php echo nl2br( esc_html( $sost_desc ) ); ?>
</p>
<ul class="space-y-4">
<?php foreach ( $sost_items as $item ) : ?>
<li class="flex items-start gap-4">
<span class="material-symbols-outlined text-secondary-container mt-1"><?php echo esc_html( $item['icono'] ); ?></span>
<div>
<h4 class="font-label-md text-label-md font-bold mb-1"><?php echo esc_html( $item['titulo'] ); ?></h4>
<p class="font-body-md text-body-md text-surface-container-high"><?php echo esc_html( $item['descripcion'] ); ?></p>
</div>
</li>
<?php endforeach; ?>
</ul>
</div>
<div class="md:w-1/2 w-full h-[400px] rounded-xl overflow-hidden soft-shadow relative">
<img alt="Sostenibilidad" class="w-full h-full object-cover" src="<?php echo esc_url( $sost_img ); ?>">
</div>
</div>
</section>

<!-- Equipo Section -->
<section class="py-section-gap w-full relative">
<div class="absolute top-0 left-0 w-full overflow-hidden leading-[0] -mt-[60px] md:-mt-[100px] transform rotate-180">
<svg class="relative block w-[calc(100%+1.3px)] h-[60px] md:h-[100px]" data-name="Layer 1" preserveAspectRatio="none" viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg">
<path class="shape-fill" d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#fef9f0"></path>
</svg>
</div>
<div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto relative z-10 pt-16">
<div class="text-center mb-16">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-4"><?php echo esc_html( $equipo_titulo ); ?></h2>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto"><?php echo esc_html( $equipo_desc ); ?></p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
<?php foreach ( $equipo_miembros as $miembro ) : ?>
<!-- Team Member -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden soft-shadow border border-surface-variant group">
<div class="h-64 overflow-hidden">
<img alt="<?php echo esc_attr( $miembro['nombre'] ); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="<?php echo esc_url( $miembro['foto'] ); ?>">
</div>
<div class="p-6">
<h3 class="font-headline-sm text-headline-sm text-primary mb-1"><?php echo esc_html( $miembro['nombre'] ); ?></h3>
<p class="font-label-md text-label-md text-secondary mb-4"><?php echo esc_html( $miembro['cargo'] ); ?></p>
<p class="font-body-md text-body-md text-on-surface-variant"><?php echo esc_html( $miembro['biografia'] ); ?></p>
</div>
</div>
<?php endforeach; ?>
</div>
</div>
</section>

</main>

<?php get_template_part( 'template-parts/footer-main' ); ?>

<?php wp_footer(); ?>
</body></html>
