<?php
if (function_exists('acf_add_local_field_group')) {

    acf_add_local_field_group(array(
        'key' => 'group_contacto_page',
        'title' => 'Configuración de Página: Contacto',
        'fields' => array(
            // Hero Section
            array(
                'key' => 'field_contacto_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ),
            array(
                'key' => 'field_contacto_hero_title',
                'label' => 'Título del Hero',
                'name' => 'contacto_hero_title',
                'type' => 'text',
                'default_value' => 'Contáctanos',
            ),
            array(
                'key' => 'field_contacto_hero_subtitle',
                'label' => 'Subtítulo del Hero',
                'name' => 'contacto_hero_subtitle',
                'type' => 'textarea',
                'rows' => 3,
                'default_value' => 'Estamos aquí para guiarte en tu próxima aventura al río de los cinco colores.',
            ),
            
            // Info Section
            array(
                'key' => 'field_contacto_info_tab',
                'label' => 'Información de Contacto',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ),
            array(
                'key' => 'field_contacto_info_title',
                'label' => 'Título de Sección',
                'name' => 'contacto_info_title',
                'type' => 'text',
                'default_value' => 'Comienza tu travesía',
            ),
            array(
                'key' => 'field_contacto_info_desc',
                'label' => 'Descripción de Sección',
                'name' => 'contacto_info_desc',
                'type' => 'textarea',
                'rows' => 3,
                'default_value' => 'Nuestro equipo de expertos locales está listo para ayudarte a planificar una experiencia transformadora y sostenible.',
            ),
            array(
                'key' => 'field_contacto_address',
                'label' => 'Dirección',
                'name' => 'contacto_address',
                'type' => 'textarea',
                'rows' => 2,
                'default_value' => 'Calle 6 # 5-45, Barrio Centro' . "\n" . 'La Macarena, Meta, Colombia',
            ),
            array(
                'key' => 'field_contacto_phone',
                'label' => 'Teléfono / WhatsApp',
                'name' => 'contacto_phone',
                'type' => 'text',
                'default_value' => '+57 320 123 4567',
            ),
            array(
                'key' => 'field_contacto_hours',
                'label' => 'Horario de Atención',
                'name' => 'contacto_hours',
                'type' => 'text',
                'default_value' => 'Lun - Sab, 8am - 6pm',
            ),
            array(
                'key' => 'field_contacto_email',
                'label' => 'Correo Electrónico',
                'name' => 'contacto_email',
                'type' => 'email',
                'default_value' => 'reservas@canocristalesexp.com',
            ),

            // Form Section
            array(
                'key' => 'field_contacto_form_tab',
                'label' => 'Formulario',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ),
            array(
                'key' => 'field_contacto_form_shortcode',
                'label' => 'Shortcode de Contact Form 7',
                'name' => 'contacto_form_shortcode',
                'type' => 'text',
                'instructions' => 'Pega aquí el shortcode generado por el plugin Contact Form 7. Ej: [contact-form-7 id="123" title="Contacto"]',
                'default_value' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-contacto.php',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => array(
            0 => 'the_content',
        ),
        'active' => true,
        'description' => 'Campos para la página de Contacto',
    ));

}
