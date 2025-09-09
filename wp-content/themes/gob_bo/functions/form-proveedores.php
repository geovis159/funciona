<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_proveedores_672cd9d413345',
		'title' => 'Provedores',
		'fields' => array(

			array(
				'key' => 'field_prove_672ce03b5e0c0',
				'label' => 'Nombre proveedor',
				'name' => 'proveedor',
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
				'key' => 'field_prove_672ce0445e0c1',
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


		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'proveedor',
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
	register_post_type('proveedor', array(
		'labels' => array(
			'name' => 'Proveedores',
			'singular_name' => 'Proveedor',
			'menu_name' => 'proveedores',
			'all_items' => 'Todos proveedores',
			'edit_item' => 'Editar Proveedor',
			'view_item' => 'Ver Proveedor',
			'view_items' => 'Ver proveedores',
			'add_new_item' => 'Añadir nuevo Proveedor',
			'add_new' => 'Añadir nuevo Proveedor',
			'new_item' => 'Nuevo Proveedor',
			'parent_item_colon' => 'Proveedor superior:',
			'search_items' => 'Buscar proveedores',
			'not_found' => 'No se han encontrado audotorias',
			'not_found_in_trash' => 'No hay audotorias en la papelera',
			'archives' => 'Archivo de Proveedor',
			'attributes' => 'Atributos de Proveedor',
			'insert_into_item' => 'Insertar en proveedor',
			'uploaded_to_this_item' => 'Subido a este proveedor',
			'filter_items_list' => 'Filtrar lista de audotorias',
			'filter_by_date' => 'Filtrar audotorias por fecha',
			'items_list_navigation' => 'Navegación por la lista de proveedores',
			'items_list' => 'Lista de proveedores',
			'item_published' => 'Proveedor publicado.',
			'item_published_privately' => 'Proveedor publicado de forma privada.',
			'item_reverted_to_draft' => 'Proveedor devuelto a borrador.',
			'item_scheduled' => 'Proveedor programados.',
			'item_updated' => 'Proveedor actualizado.',
			'item_link' => 'Enlace a Proveedor',
			'item_link_description' => 'Un enlace a un proveedor.',
		),
		'public' => true,
		'show_in_rest' => true,
		'menu_icon' => 'dashicons-admin-post',
		'supports' => array(
			0 => 'title',
			2 => 'thumbnail',
			3 => 'custom-fields',
		),
		'delete_with_user' => false,
		'show_in_menu'          => $key === false ? true : false,
	));
});
