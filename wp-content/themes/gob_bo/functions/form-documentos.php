<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_doc_672cd9d4138f3',
		'title' => 'Documentos',
		'fields' => array(
			array(
				'key' => 'field_doc_672ce03b5e0c0',
				'label' => 'Año',
				'name' => 'anio',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'maxlength' => '',
				'allow_in_bindings' => 0,
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_doc_672ce0445e0c1',
				'label' => 'Descripción',
				'name' => 'descripcion',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'maxlength' => '',
				'allow_in_bindings' => 0,
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_doc_672ce0765e0c4',
				'label' => 'Documento',
				'name' => 'documento',
				'aria-label' => '',
				'type' => 'file',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'return_format' => 'array',
				'library' => 'all',
				'min_size' => '',
				'max_size' => '',
				'mime_types' => '',
				'allow_in_bindings' => 0,
			),

		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'documentos',
				),
			),
		),
		'menu_order' => 0,
		'position' => 'normal',
		'style' => 'default',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen' => '',
		'active' => true,
		'description' => '',
		'show_in_rest' => 0,
	));
});

add_action('init', function () {
	$roles = wp_get_current_user()->roles;
	$key = array_search('administrator', $roles);
	register_post_type('documentos', array(
		'labels' => array(
			'name' => 'Documento',
			'singular_name' => 'Documento',
			'menu_name' => 'Documentos',
			'all_items' => 'Todas Documentos',
			'edit_item' => 'Editar Documento',
			'view_item' => 'Ver Documento',
			'view_items' => 'Ver Documentos',
			'add_new_item' => 'Añadir nuevo Documento',
			'add_new' => 'Añadir nuevo Documento',
			'new_item' => 'Nuevo Documento',
			'parent_item_colon' => 'Documento superior:',
			'search_items' => 'Buscar Documentos',
			'not_found' => 'No se han encontrado Documentos',
			'not_found_in_trash' => 'No hay Documentos en la papelera',
			'archives' => 'Archivo de Documento',
			'attributes' => 'Atributos de Documento',
			'insert_into_item' => 'Insertar en Documento',
			'uploaded_to_this_item' => 'Subido a este Documento',
			'filter_items_list' => 'Filtrar lista de Documentos',
			'filter_by_date' => 'Filtrar Documentos por fecha',
			'items_list_navigation' => 'Navegación por la lista de Documentos',
			'items_list' => 'Lista de Documentos',
			'item_published' => 'Documento publicado.',
			'item_published_privately' => 'Documento publicado de forma privada.',
			'item_reverted_to_draft' => 'Documento devuelto a borrador.',
			'item_scheduled' => 'Documento programados.',
			'item_updated' => 'Documento actualizado.',
			'item_link' => 'Enlace a Documento',
			'item_link_description' => 'Un enlace a un Documento.',
		),
		'public' => true,
		'show_in_rest' => true,
		'menu_icon' => 'dashicons-admin-post',
		'supports' => array(
			0 => 'title',
			2 => 'thumbnail',
			3 => 'custom-fields',
		),
		// 'delete_with_user' => false,
		// 'show_in_menu'          => $key === false ? true : false,
	));
});


function documentos_taxonomia_personalizada() {
    $labels = array(
        'name'              => _x('Documentos', 'taxonomy general name'),
        'singular_name'     => _x('Documento', 'taxonomy singular name'),
        'search_items'      => __('Buscar tipos de Documentos'),
        'all_items'         => __('Tipos de Documentos'),
        'parent_item'       => __('Documento tipo Padre'),
        'parent_item_colon' => __('Documento tipo Padre:'),
        'edit_item'         => __('Editar tipo de Documento'),
        'update_item'       => __('Actualizar Documento'),
        'add_new_item'      => __('Añadir Nuevo tipo de Documento'),
        'new_item_name'     => __('Nuevo Nombre de tipo de Documento'),
        'menu_name'         => __('Documentos'),
    );

    $args = array(
        'hierarchical'      => true, 
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'tipo_documento'),
    );

    register_taxonomy('tipo_documento', array('documentos'), $args);
}
add_action('init', 'documentos_taxonomia_personalizada');