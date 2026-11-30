<?php
if (function_exists('acf_add_local_field_group')) {

    acf_add_local_field_group(array(
        'key' => 'group_nosotros_page',
        'title' => 'Configuración de Página: Sobre Nosotros',
        'fields' => array(
            // Hero Section
            array(
                'key' => 'field_nosotros_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_nosotros_hero_titulo',
                'label' => 'Título Principal',
                'name' => 'nosotros_hero_titulo',
                'type' => 'text',
                'default_value' => 'Nuestra Esencia',
            ),
            array(
                'key' => 'field_nosotros_hero_subtitulo',
                'label' => 'Subtítulo',
                'name' => 'nosotros_hero_subtitulo',
                'type' => 'textarea',
                'default_value' => 'Descubre la historia de pasión y respeto que nos une a La Macarena y a sus aguas cristalinas.',
            ),

            // Historia Section
            array(
                'key' => 'field_nosotros_historia_tab',
                'label' => 'Nuestras Raíces',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_nosotros_historia_titulo',
                'label' => 'Título',
                'name' => 'nosotros_historia_titulo',
                'type' => 'text',
                'default_value' => 'Nuestras Raíces',
            ),
            array(
                'key' => 'field_nosotros_historia_p1',
                'label' => 'Párrafo 1',
                'name' => 'nosotros_historia_p1',
                'type' => 'textarea',
                'default_value' => 'Nacimos del profundo respeto por la Sierra de la Macarena. Lo que comenzó como un pequeño grupo de guías locales apasionados por mostrar la belleza oculta de su hogar, ha evolucionado en una experiencia de lujo consciente.',
            ),
            array(
                'key' => 'field_nosotros_historia_p2',
                'label' => 'Párrafo 2',
                'name' => 'nosotros_historia_p2',
                'type' => 'textarea',
                'default_value' => 'Creemos firmemente que el turismo puede ser una fuerza regenerativa. Cada expedición está diseñada no solo para maravillar, sino para educar y proteger el frágil ecosistema de la Macarenia clavigera.',
            ),
            array(
                'key' => 'field_nosotros_historia_img',
                'label' => 'Imagen Historia',
                'name' => 'nosotros_historia_img',
                'type' => 'image',
                'return_format' => 'url',
            ),

            // Misión y Visión
            array(
                'key' => 'field_nosotros_mision_vision_tab',
                'label' => 'Misión y Visión',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_nosotros_vision_titulo',
                'label' => 'Título Visión',
                'name' => 'nosotros_vision_titulo',
                'type' => 'text',
                'default_value' => 'Nuestra Visión',
            ),
            array(
                'key' => 'field_nosotros_vision_desc',
                'label' => 'Descripción Visión',
                'name' => 'nosotros_vision_desc',
                'type' => 'textarea',
                'default_value' => 'Ser el referente global de ecoturismo de lujo en Colombia, demostrando que la exclusividad y la conservación ambiental pueden coexistir en perfecta armonía, preservando la magia de Caño Cristales para las futuras generaciones.',
            ),
            array(
                'key' => 'field_nosotros_mision_titulo',
                'label' => 'Título Misión',
                'name' => 'nosotros_mision_titulo',
                'type' => 'text',
                'default_value' => 'Nuestra Misión',
            ),
            array(
                'key' => 'field_nosotros_mision_desc',
                'label' => 'Descripción Misión',
                'name' => 'nosotros_mision_desc',
                'type' => 'textarea',
                'default_value' => 'Ofrecer experiencias inmersivas y transformadoras que conecten a los viajeros con la naturaleza profunda, empoderando a las comunidades locales de La Macarena y financiando proyectos directos de conservación.',
            ),

            // Sostenibilidad
            array(
                'key' => 'field_nosotros_sost_tab',
                'label' => 'Sostenibilidad',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_nosotros_sost_titulo',
                'label' => 'Título',
                'name' => 'nosotros_sost_titulo',
                'type' => 'text',
                'default_value' => 'Compromiso Profundo',
            ),
            array(
                'key' => 'field_nosotros_sost_desc',
                'label' => 'Descripción',
                'name' => 'nosotros_sost_desc',
                'type' => 'textarea',
                'default_value' => 'La sostenibilidad no es un departamento, es el núcleo de nuestra existencia. Cada paso que damos en la sierra está medido y compensado.',
            ),
            array(
                'key' => 'field_nosotros_sost_img',
                'label' => 'Imagen Sostenibilidad',
                'name' => 'nosotros_sost_img',
                'type' => 'image',
                'return_format' => 'url',
            ),
            array(
                'key' => 'field_nosotros_sost_items',
                'label' => 'Pilares de Sostenibilidad',
                'name' => 'nosotros_sost_items',
                'type' => 'repeater',
                'button_label' => 'Añadir Pilar',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_nosotros_sost_item_icono',
                        'label' => 'Icono (Material Symbols)',
                        'name' => 'icono',
                        'type' => 'text',
                        'default_value' => 'check_circle',
                        'instructions' => 'Nombre del icono en Google Material Symbols (ej. check_circle, group, eco)'
                    ),
                    array(
                        'key' => 'field_nosotros_sost_item_titulo',
                        'label' => 'Título Pilar',
                        'name' => 'titulo',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_nosotros_sost_item_desc',
                        'label' => 'Descripción Pilar',
                        'name' => 'descripcion',
                        'type' => 'textarea',
                    ),
                ),
            ),

            // Equipo
            array(
                'key' => 'field_nosotros_equipo_tab',
                'label' => 'Equipo (Guardianes)',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_nosotros_equipo_titulo',
                'label' => 'Título Equipo',
                'name' => 'nosotros_equipo_titulo',
                'type' => 'text',
                'default_value' => 'Guardianes del Río',
            ),
            array(
                'key' => 'field_nosotros_equipo_desc',
                'label' => 'Descripción Equipo',
                'name' => 'nosotros_equipo_desc',
                'type' => 'textarea',
                'default_value' => 'Conoce a los expertos locales que te guiarán a través de los secretos mejor guardados de la serranía.',
            ),
            array(
                'key' => 'field_nosotros_equipo_miembros',
                'label' => 'Miembros del Equipo',
                'name' => 'nosotros_equipo_miembros',
                'type' => 'repeater',
                'button_label' => 'Añadir Miembro',
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_nosotros_equipo_miembro_img',
                        'label' => 'Foto',
                        'name' => 'foto',
                        'type' => 'image',
                        'return_format' => 'url',
                    ),
                    array(
                        'key' => 'field_nosotros_equipo_miembro_nombre',
                        'label' => 'Nombre',
                        'name' => 'nombre',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_nosotros_equipo_miembro_cargo',
                        'label' => 'Cargo',
                        'name' => 'cargo',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_nosotros_equipo_miembro_bio',
                        'label' => 'Biografía Corta',
                        'name' => 'biografia',
                        'type' => 'textarea',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-nosotros.php',
                ),
            ),
        ),
    ));

}
