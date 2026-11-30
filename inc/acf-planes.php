<?php
if (function_exists('acf_add_local_field_group')) {

    acf_add_local_field_group(array(
        'key' => 'group_planes_page',
        'title' => 'Configuración de Página: Planes',
        'fields' => array(
            // Hero
            array(
                'key' => 'field_planes_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_planes_hero_titulo',
                'label' => 'Título Hero',
                'name' => 'planes_hero_titulo',
                'type' => 'text',
                'default_value' => 'Expediciones al Corazón del Arcoíris',
            ),
            array(
                'key' => 'field_planes_hero_subtitulo',
                'label' => 'Subtítulo Hero',
                'name' => 'planes_hero_subtitulo',
                'type' => 'textarea',
                'default_value' => 'Descubre la majestuosidad del río de los cinco colores con nuestros planes diseñados para ofrecer una experiencia inmersiva, confortable y en armonía con la naturaleza.',
            ),

            // Planes Section
            array(
                'key' => 'field_planes_lista_tab',
                'label' => 'Nuestros Planes',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_planes_seccion_titulo',
                'label' => 'Título Sección Planes',
                'name' => 'planes_seccion_titulo',
                'type' => 'text',
                'default_value' => 'Nuestros Planes',
            ),
            array(
                'key' => 'field_planes_seccion_desc',
                'label' => 'Descripción Sección Planes',
                'name' => 'planes_seccion_desc',
                'type' => 'textarea',
                'default_value' => 'Seleccione la experiencia que mejor se adapte a su ritmo. Cada expedición está cuidadosamente curada para garantizar una conexión profunda con La Macarena.',
            ),
            array(
                'key' => 'field_planes_items',
                'label' => 'Paquetes Turísticos',
                'name' => 'planes_items',
                'type' => 'repeater',
                'button_label' => 'Añadir Paquete',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_planes_item_estilo',
                        'label' => 'Estilo Visual',
                        'name' => 'estilo_visual',
                        'type' => 'select',
                        'choices' => array(
                            'mitad' => 'Tarjeta Pequeña (Mitad de pantalla)',
                            'destacado' => 'Destacado (Ancho completo)',
                            'invertido' => 'Ruta Extensa (Ancho completo invertido)'
                        ),
                        'default_value' => 'mitad',
                    ),
                    array(
                        'key' => 'field_planes_item_es_popular',
                        'label' => '¿Es Popular?',
                        'name' => 'es_popular',
                        'type' => 'true_false',
                        'message' => 'Mostrar etiqueta "Más Popular"',
                        'default_value' => 0,
                    ),
                    array(
                        'key' => 'field_planes_item_titulo',
                        'label' => 'Nombre del Plan',
                        'name' => 'titulo',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_planes_item_precio',
                        'label' => 'Precio',
                        'name' => 'precio',
                        'type' => 'text',
                        'placeholder' => '$1.200.000 COP',
                    ),
                    array(
                        'key' => 'field_planes_item_enlace_pago',
                        'label' => 'Enlace de Pago',
                        'name' => 'enlace_pago',
                        'type' => 'url',
                        'instructions' => 'Pega aquí el link de tu pasarela de pago (ej. Wompi). Si lo dejas vacío, el botón redirigirá al formulario de contacto.',
                    ),
                    array(
                        'key' => 'field_planes_item_desc',
                        'label' => 'Descripción corta',
                        'name' => 'descripcion',
                        'type' => 'textarea',
                    ),
                    array(
                        'key' => 'field_planes_item_img',
                        'label' => 'Imagen',
                        'name' => 'imagen',
                        'type' => 'image',
                        'return_format' => 'url',
                    ),
                    array(
                        'key' => 'field_planes_item_duracion',
                        'label' => 'Duración',
                        'name' => 'duracion',
                        'type' => 'text',
                        'placeholder' => '2 Días / 1 Noche',
                    ),
                    array(
                        'key' => 'field_planes_item_alojamiento',
                        'label' => 'Alojamiento',
                        'name' => 'alojamiento',
                        'type' => 'text',
                        'placeholder' => 'Hotel Estándar',
                    ),
                    array(
                        'key' => 'field_planes_item_transporte',
                        'label' => 'Transporte',
                        'name' => 'transporte',
                        'type' => 'text',
                        'placeholder' => 'Vuelo Incluido',
                    ),
                    array(
                        'key' => 'field_planes_item_actividad',
                        'label' => 'Nivel de Actividad',
                        'name' => 'actividad',
                        'type' => 'text',
                        'placeholder' => 'Caminatas Cortas',
                    ),
                ),
            ),

            // Inclusiones
            array(
                'key' => 'field_planes_inclusiones_tab',
                'label' => 'Qué Incluyen',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_planes_inclusiones_titulo',
                'label' => 'Título Inclusiones',
                'name' => 'planes_inclusiones_titulo',
                'type' => 'text',
                'default_value' => 'Qué incluyen nuestras expediciones',
            ),
            array(
                'key' => 'field_planes_inclusiones_desc',
                'label' => 'Descripción Inclusiones',
                'name' => 'planes_inclusiones_desc',
                'type' => 'textarea',
                'default_value' => 'Diseñamos cada viaje pensando en su comodidad y seguridad absoluta. Desde el momento en que aborda, nosotros nos encargamos de cada detalle para que usted solo se dedique a disfrutar.',
            ),
            array(
                'key' => 'field_planes_inclusiones_items',
                'label' => 'Lista de Inclusiones',
                'name' => 'planes_inclusiones_items',
                'type' => 'repeater',
                'button_label' => 'Añadir Inclusión',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_planes_inc_item_icono',
                        'label' => 'Icono (Material Symbols)',
                        'name' => 'icono',
                        'type' => 'text',
                        'default_value' => 'flight',
                    ),
                    array(
                        'key' => 'field_planes_inc_item_titulo',
                        'label' => 'Título',
                        'name' => 'titulo',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_planes_inc_item_desc',
                        'label' => 'Descripción',
                        'name' => 'descripcion',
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
                    'value' => 'page-planes.php',
                ),
            ),
        ),
    ));
}
