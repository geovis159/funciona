<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_pc_672cd9d4138f3',
		'title' => 'grupo_perfiles_cargo',
		'fields' => array(

			array(
				'key' => 'field_pc_672ce0445e0c1',
				'label' => 'Título',
				'name' => 'titulo',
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
				'key' => 'field_pc_672ce03b5e0c0',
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
				'key' => 'field_pc_672ce0445e0d1',
				'label' => 'Fecha de aprobación',
				'name' => 'fecha_aprobacion',
				'aria-label' => '',
				'type' => 'date_picker',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'display_format' => 'd/m/Y',
				'return_format' => 'd/m/Y',
				'first_day' => 1,
				'allow_in_bindings' => 0,
			),

			array(
				'key' => 'field_pc_672ce0765e0c4',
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
					'value' => 'perfiles_cargo',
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
	register_post_type('perfiles_cargo', array(
		'labels' => array(
			'name' => 'Perfil Cargo',
			'singular_name' => 'Perfil Cargo',
			'menu_name' => 'Perfiles de cargos',
			'all_items' => 'Todas Perfiles de cargos',
			'edit_item' => 'Editar Perfil Cargo',
			'view_item' => 'Ver Perfil Cargo',
			'view_items' => 'Ver Perfiles de cargos',
			'add_new_item' => 'Añadir nuevo Perfil Cargo',
			'add_new' => 'Añadir nuevo Perfil Cargo',
			'new_item' => 'Nuevo Perfil Cargo',
			'parent_item_colon' => 'Perfil Cargo superior:',
			'search_items' => 'Buscar Perfiles de cargos',
			'not_found' => 'No se han encontrado Perfiles de cargos',
			'not_found_in_trash' => 'No hay Perfiles de cargos en la papelera',
			'archives' => 'Archivo de Perfil Cargo',
			'attributes' => 'Atributos de Perfil Cargo',
			'insert_into_item' => 'Insertar en Perfil Cargo',
			'uploaded_to_this_item' => 'Subido a este Perfil Cargo',
			'filter_items_list' => 'Filtrar lista de Perfiles de cargos',
			'filter_by_date' => 'Filtrar Perfiles de cargos por fecha',
			'items_list_navigation' => 'Navegación por la lista de Perfiles de cargos',
			'items_list' => 'Lista de Perfiles de cargos',
			'item_published' => 'Perfil Cargo publicado.',
			'item_published_privately' => 'Perfil Cargo publicado de forma privada.',
			'item_reverted_to_draft' => 'Perfil Cargo devuelto a borrador.',
			'item_scheduled' => 'Perfil Cargo programados.',
			'item_updated' => 'Perfil Cargo actualizado.',
			'item_link' => 'Enlace a Perfil Cargo',
			'item_link_description' => 'Un enlace a un Perfil Cargo.',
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
