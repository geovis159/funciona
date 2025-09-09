<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_nsp_672cd9d4138f3',
		'title' => 'Nómina de Servidores Públicos',
		'fields' => array(

			array(
				'key' => 'field_nsp_672ce0445e0c1',
				'label' => 'Área/Unidad',
				'name' => 'unidad',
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
				'key' => 'field_nsp_672ce03b5e0c0',
				'label' => 'Cargo',
				'name' => 'cargo',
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
				'key' => 'field_nsp_672ce03b5e111',
				'label' => 'Nombre',
				'name' => 'nombre',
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
					'value' => 'servidor_publico',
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
	register_post_type('servidor_publico', array(
		'labels' => array(
			'name' => 'Servidor público',
			'singular_name' => 'Servidor público',
			'menu_name' => 'Servidores públicos',
			'all_items' => 'Todas Servidores públicos',
			'edit_item' => 'Editar Servidor público',
			'view_item' => 'Ver Servidor público',
			'view_items' => 'Ver Servidores públicos',
			'add_new_item' => 'Añadir nuevo Servidor público',
			'add_new' => 'Añadir nuevo Servidor público',
			'new_item' => 'Nuevo Servidor público',
			'parent_item_colon' => 'Servidor público superior:',
			'search_items' => 'Buscar Servidores públicos',
			'not_found' => 'No se han encontrado Servidores públicos',
			'not_found_in_trash' => 'No hay Servidores públicos en la papelera',
			'archives' => 'Archivo de Servidor público',
			'attributes' => 'Atributos de Servidor público',
			'insert_into_item' => 'Insertar en Servidor público',
			'uploaded_to_this_item' => 'Subido a este Servidor público',
			'filter_items_list' => 'Filtrar lista de Servidores públicos',
			'filter_by_date' => 'Filtrar Servidores públicos por fecha',
			'items_list_navigation' => 'Navegación por la lista de Servidores públicos',
			'items_list' => 'Lista de Servidores públicos',
			'item_published' => 'Servidor público publicado.',
			'item_published_privately' => 'Servidor público publicado de forma privada.',
			'item_reverted_to_draft' => 'Servidor público devuelto a borrador.',
			'item_scheduled' => 'Servidor público programados.',
			'item_updated' => 'Servidor público actualizado.',
			'item_link' => 'Enlace a Servidor público',
			'item_link_description' => 'Un enlace a un Servidor público.',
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
