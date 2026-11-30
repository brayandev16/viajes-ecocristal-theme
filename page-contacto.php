<?php
/**
 * Template Name: Contacto
 */
?>
<!DOCTYPE html><html lang="es" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title><?php the_title(); ?> | Caño Cristales</title>
<?php get_template_part( 'template-parts/head-tailwind' ); ?>
<style>
/* Fix para los inputs de CF7 para que tomen el 100% del width y los estilos correctos */
.wpcf7-form-control-wrap {
    display: block;
    width: 100%;
}
</style>
<?php wp_head(); ?>
</head>
<body class="bg-background text-on-background antialiased min-h-screen flex flex-col selection:bg-primary-fixed selection:text-on-primary-fixed">

<?php get_template_part( 'template-parts/navbar' ); ?>

<main class="flex-grow">
<?php
// Hero
get_template_part( 'template-parts/hero', null, array(
    'title'      => get_field('contacto_hero_title') ?: 'Contáctanos',
    'subtitle'   => get_field('contacto_hero_subtitle') ?: 'Estamos aquí para guiarte en tu próxima aventura al río de los cinco colores.',
    'background' => get_template_directory_uri() . '/assets/images/hero-bg.jpg',
) );
?>

<!-- Contact Content Section -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-surface-container-low/50 relative overflow-hidden">
    <div class="relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-headline-lg font-headline-md text-primary mb-4"><?php echo esc_html(get_field('contacto_info_title') ?: 'Comienza tu travesía'); ?></h2>
            <p class="text-body-lg font-body-md text-on-surface-variant">
                <?php echo esc_html(get_field('contacto_info_desc') ?: 'Nuestro equipo de expertos locales está listo para ayudarte a planificar una experiencia transformadora y sostenible.'); ?>
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30 text-center flex flex-col items-center hover:shadow-lg transition-shadow duration-300">
                <div class="w-14 h-14 rounded-full bg-primary-fixed-dim/20 flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-3xl">location_on</span>
                </div>
                <h3 class="text-headline-sm font-headline-md text-on-surface mb-2">Oficina Principal</h3>
                <p class="text-body-md text-on-surface-variant"><?php echo nl2br(esc_html(get_field('contacto_address') ?: "Calle 6 # 5-45, Barrio Centro\nLa Macarena, Meta, Colombia")); ?></p>
            </div>
            
            <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30 text-center flex flex-col items-center hover:shadow-lg transition-shadow duration-300">
                <div class="w-14 h-14 rounded-full bg-primary-fixed-dim/20 flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-3xl">chat</span>
                </div>
                <h3 class="text-headline-sm font-headline-md text-on-surface mb-2">WhatsApp / Teléfono</h3>
                <p class="text-body-md text-on-surface-variant"><?php echo esc_html(get_field('contacto_phone') ?: '+57 320 123 4567'); ?></p>
                <span class="text-label-md text-secondary font-bold mt-2"><?php echo esc_html(get_field('contacto_hours') ?: 'Lun - Sab, 8am - 6pm'); ?></span>
            </div>
            
            <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30 text-center flex flex-col items-center hover:shadow-lg transition-shadow duration-300">
                <div class="w-14 h-14 rounded-full bg-primary-fixed-dim/20 flex items-center justify-center mb-6 text-primary">
                    <span class="material-symbols-outlined text-3xl">mail</span>
                </div>
                <h3 class="text-headline-sm font-headline-md text-on-surface mb-2">Correo Electrónico</h3>
                <p class="text-body-md text-on-surface-variant"><?php echo esc_html(get_field('contacto_email') ?: 'reservas@canocristalesexp.com'); ?></p>
            </div>
        </div>

        <div class="max-w-4xl mx-auto bg-surface-container-lowest rounded-2xl p-8 md:p-16 shadow-xl border border-surface-container-high relative">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-primary via-primary-container to-primary rounded-t-2xl"></div>
            
            <?php 
            $cf7_shortcode = get_field('contacto_form_shortcode');
            if ( ! empty( $cf7_shortcode ) ) {
                echo do_shortcode( $cf7_shortcode );
            } else {
                ?>
                <div class="text-center mb-8 bg-primary/10 border border-primary p-4 rounded-lg">
                    <p class="text-primary font-bold">¡Casi listo!</p>
                    <p class="text-on-surface-variant text-sm">Instala el plugin <strong>Contact Form 7</strong>, crea tu formulario y pega el Shortcode en las opciones de ACF de esta página.</p>
                </div>
                
                <div class="opacity-50 pointer-events-none">
                    <!-- Formulario de Prueba (estático) -->
                    <form class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <label class="text-label-md font-bold text-on-surface ml-1" for="name">Nombre Completo</label>
                                <input class="w-full bg-surface-container-low/30 border border-outline-variant rounded-full px-6 py-4 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all" id="name" placeholder="Tu nombre" type="text" disabled>
                            </div>
                            <div class="space-y-3">
                                <label class="text-label-md font-bold text-on-surface ml-1" for="email">Correo Electrónico</label>
                                <input class="w-full bg-surface-container-low/30 border border-outline-variant rounded-full px-6 py-4 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all" id="email" placeholder="tucorreo@ejemplo.com" type="email" disabled>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <label class="text-label-md font-bold text-on-surface ml-1" for="subject">Asunto de Interés</label>
                            <select class="w-full bg-surface-container-low/30 border border-outline-variant rounded-full px-6 py-4 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all appearance-none" id="subject" disabled>
                                <option>Información de Expediciones</option>
                                <option>Reserva de Alojamiento</option>
                                <option>Consultas Generales</option>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label class="text-label-md font-bold text-on-surface ml-1" for="message">Tu Mensaje</label>
                            <textarea class="w-full bg-surface-container-low/30 border border-outline-variant rounded-[2rem] px-6 py-5 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all resize-none" id="message" placeholder="¿Cómo podemos ayudarte?" rows="5" disabled></textarea>
                        </div>
                        <button class="w-full bg-primary text-on-primary rounded-full px-8 py-5 text-label-md font-bold flex items-center justify-center transition-all duration-500" type="button" disabled>
                            <span>Enviar Mensaje</span>
                            <span class="material-symbols-outlined ml-3 text-2xl">arrow_forward_ios</span>
                        </button>
                    </form>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>
</main>

<?php get_template_part( 'template-parts/footer-main' ); ?>

<?php wp_footer(); ?>
</body></html>
