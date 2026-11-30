<?php
/**
 * Register ACF Fields for the Gallery Page
 */

if( function_exists('acf_add_local_field_group') ):

	acf_add_local_field_group(array(
		'key' => 'group_gallery_page',
		'title' => 'Configuración de Galería',
		'fields' => array(
			// TAB HERO
			array(
				'key' => 'field_tab_gallery_hero',
				'label' => 'Hero Section',
				'name' => '',
				'type' => 'tab',
			),
			array(
				'key' => 'field_gallery_hero_titulo',
				'label' => 'Título del Hero',
				'name' => 'galeria_hero_titulo',
				'type' => 'text',
				'default_value' => 'Galería de Colores',
			),
			array(
				'key' => 'field_gallery_hero_subtitulo',
				'label' => 'Subtítulo del Hero',
				'name' => 'galeria_hero_subtitulo',
				'type' => 'textarea',
				'rows' => 3,
				'default_value' => 'Una colección visual que captura la vibrante esencia de Caño Cristales y los secretos de La Macarena. Déjate inspirar por los colores.',
			),
			array(
				'key' => 'field_gallery_hero_fondo',
				'label' => 'Imagen de Fondo',
				'name' => 'galeria_hero_fondo',
				'type' => 'image',
				'return_format' => 'url',
				'preview_size' => 'medium',
			),

			// TAB SECCIÓN CENTRAL
			array(
				'key' => 'field_tab_gallery_seccion',
				'label' => 'Sección Intermedia',
				'name' => '',
				'type' => 'tab',
			),
			array(
				'key' => 'field_gallery_seccion_titulo',
				'label' => 'Título de la Sección',
				'name' => 'galeria_seccion_titulo',
				'type' => 'text',
				'default_value' => 'Sé parte del paisaje',
			),
			array(
				'key' => 'field_gallery_seccion_desc',
				'label' => 'Descripción de la Sección',
				'name' => 'galeria_seccion_desc',
				'type' => 'textarea',
				'rows' => 4,
				'default_value' => 'La verdadera magia de Caño Cristales no se puede capturar solo en imágenes; debe vivirse. Descubre nuestras expediciones de lujo diseñadas para conectarte con la naturaleza en su estado más puro.',
			),
			array(
				'key' => 'field_gallery_btn_texto',
				'label' => 'Texto del Botón',
				'name' => 'galeria_btn_texto',
				'type' => 'text',
				'default_value' => 'Reservar Expedición',
			),
			array(
				'key' => 'field_gallery_btn_link',
				'label' => 'Enlace del Botón',
				'name' => 'galeria_btn_link',
				'type' => 'text',
				'default_value' => '#',
			),

			// TAB GALERÍA
			array(
				'key' => 'field_tab_gallery_carrusel',
				'label' => 'Carrusel de Galería',
				'name' => '',
				'type' => 'tab',
			),
			array(
				'key' => 'field_gallery_imagenes',
				'label' => 'Imágenes de la Galería',
				'name' => 'galeria_imagenes',
				'type' => 'repeater',
				'instructions' => 'Agrega las fotos para la galería cinemática interactiva.',
				'collapsed' => 'field_gallery_titulo_img',
				'min' => 1,
				'max' => 20,
				'layout' => 'row',
				'button_label' => 'Agregar Diapositiva',
				'sub_fields' => array(
					array(
						'key' => 'field_gallery_imagen',
						'label' => 'Imagen',
						'name' => 'imagen',
						'type' => 'image',
						'return_format' => 'url',
						'preview_size' => 'thumbnail',
						'required' => 1,
					),
					array(
						'key' => 'field_gallery_titulo_img',
						'label' => 'Título de la Imagen',
						'name' => 'titulo',
						'type' => 'text',
						'required' => 1,
					),
					array(
						'key' => 'field_gallery_categoria',
						'label' => 'Categoría',
						'name' => 'categoria',
						'type' => 'select',
						'choices' => array(
							'paisajes' => 'Paisajes',
							'flora_fauna' => 'Flora y Fauna',
							'experiencias' => 'Experiencias',
						),
						'default_value' => 'paisajes',
						'required' => 1,
					),
				),
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'page_template',
					'operator' => '==',
					'value' => 'page-galeria.php',
				),
			),
		),
		'menu_order' => 1,
		'position' => 'normal',
		'style' => 'default',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen' => array(
			0 => 'the_content',
		),
		'active' => true,
		'description' => 'Campos administrables para la página de Galería.',
	));

endif;
