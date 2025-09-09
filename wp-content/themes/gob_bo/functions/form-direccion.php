<?php
add_action('acf/include_fields', function () {
	if (!function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_65d3cf1d720a8',
		'title' => 'Direcciones',
		'fields' => array(
			array(
				'key' => 'field_65d3cf1d9e35e',
				'label' => 'Nombre de oficina',
				'name' => 'nombre_de_oficina',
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
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_65d3cf4b9e35f',
				'label' => 'Dirección',
				'name' => 'direccion',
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
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_65d3cf5a9e360',
				'label' => 'Número de teléfono',
				'name' => 'numero_de_telefono',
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
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_65d52012dc483',
				'label' => 'Departamento',
				'name' => 'departamento',
				'aria-label' => '',
				'type' => 'select',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'choices' => array(
					'La Paz' => 'La Paz',
					'Cochabamba' => 'Cochabamba',
					'Santa Cruz' => 'Santa Cruz',
					'Oruro' => 'Oruro',
					'Potosí' => 'Potosí',
					'Chuquisaca' => 'Chuquisaca',
					'Tarija' => 'Tarija',
					'Beni' => 'Beni',
					'Pando' => 'Pando',
				),
				'default_value' => 'La Paz',
				'return_format' => 'value',
				'multiple' => 0,
				'allow_null' => 0,
				'ui' => 0,
				'ajax' => 0,
				'placeholder' => '',
			),
			// array(
			// 	'key' => 'field_65d3cf6e9e361',
			// 	'label' => 'Coordenadas (Iframe)',
			// 	'name' => 'coordenadas_iframe',
			// 	'aria-label' => '',
			// 	'type' => 'text',
			// 	'instructions' => '',
			// 	'required' => 0,
			// 	'conditional_logic' => 0,
			// 	'wrapper' => array(
			// 		'width' => '',
			// 		'class' => '',
			// 		'id' => '',
			// 	),
			// 	'default_value' => '',
			// 	'maxlength' => '',
			// 	'placeholder' => '',
			// 	'prepend' => '',
			// 	'append' => '',
			// ),
			array(
				'key' => 'field_65e1f247c967d',
				'label' => 'Latitud',
				'name' => 'latitud',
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
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_65e1f2511938f',
				'label' => 'Longitud',
				'name' => 'longitud',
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
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),

		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'direccion',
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
	//Buscando el rol activo
	$roles = wp_get_current_user()->roles;
	$key = array_search('administrator', $roles);
	$capabilities = array(
		// Capacidades plural
		'edit_posts' => 'edit_direcciones',
		'edit_others_posts' => 'edit_others_direcciones',
		'delete_posts' => 'delete_direcciones',
		'publish_posts' => 'publish_direcciones',
		'read_private_posts' => 'read_private_direcciones',

		// Capacidades singular
		'edit_post' => 'edit_direccion',
		'delete_post' => 'delete_direccion',
		'read_post' => 'read_direccion',
		// Otras capacidades

		'read' => 'read',
		'delete_private_posts' => 'delete_private_direcciones',
		'delete_published_posts' => 'delete_published_direcciones',
		'delete_others_posts' => 'delete_others_direcciones',
		'edit_private_posts' => 'edit_private_direcciones',
		'edit_published_posts' => 'edit_published_direcciones'
	);
	register_post_type('direccion', array(
		'labels' => array(
			'name' => 'Direcciones',
			'singular_name' => 'Direccion',
			'menu_name' => 'Direcciones',
			'all_items' => 'Todos Direcciones',
			'edit_item' => 'Editar Direccion',
			'view_item' => 'Ver Direccion',
			'view_items' => 'Ver Direcciones',
			'add_new_item' => 'Añadir nuevo Direccion',
			'add_new' => 'Añadir nuevo Direccion',
			'new_item' => 'Nuevo Direccion',
			'parent_item_colon' => 'Direccion superior:',
			'search_items' => 'Buscar Direcciones',
			'not_found' => 'No se han encontrado direcciones',
			'not_found_in_trash' => 'No hay direcciones en la papelera',
			'archives' => 'Archivo de Direccion',
			'attributes' => 'Atributos de Direccion',
			'insert_into_item' => 'Insertar en direccion',
			'uploaded_to_this_item' => 'Subido a este direccion',
			'filter_items_list' => 'Filtrar lista de direcciones',
			'filter_by_date' => 'Filtrar direcciones por fecha',
			'items_list_navigation' => 'Navegación por la lista de Direcciones',
			'items_list' => 'Lista de Direcciones',
			'item_published' => 'Direccion publicado.',
			'item_published_privately' => 'Direccion publicado de forma privada.',
			'item_reverted_to_draft' => 'Direccion devuelto a borrador.',
			'item_scheduled' => 'Direccion programados.',
			'item_updated' => 'Direccion actualizado.',
			'item_link' => 'Enlace a Direccion',
			'item_link_description' => 'Un enlace a un direccion.',
		),
		'public' => true,
		'show_in_rest' => true,
		'supports' => array(
			0 => 'title',
			// 1 => 'editor',
			2 => 'thumbnail',
		),
		'menu_icon' => 'dashicons-building',
		'delete_with_user' => false,
		'show_ui'               => true,
		'show_in_menu'          => $key === false ? true : false,
		'map_meta_cap' => true,
		'capability_type' => 'direccion',
		'capabilities' => $capabilities,
	));
});


function mi_tema_asignar_capacidades_direcciones()
{
	// Obtiene el rol de administrador
	$role = get_role('administrator');
	// Capacidades plural
	$role->add_cap('edit_direcciones');
	$role->add_cap('edit_others_direcciones');
	$role->add_cap('delete_direcciones');
	$role->add_cap('publish_direcciones');
	$role->add_cap('read_private_direcciones');

	// Capacidades singular
	$role->add_cap('edit_direccion');
	$role->add_cap('delete_direccion');
	$role->add_cap('read_direccion');
	// Otras capacidades

	$role->add_cap('read');
	$role->add_cap('delete_private_direcciones');
	$role->add_cap('delete_published_direcciones');
	$role->add_cap('delete_others_direcciones');
	$role->add_cap('edit_private_direcciones');
	$role->add_cap('edit_published_direcciones');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_direcciones');
