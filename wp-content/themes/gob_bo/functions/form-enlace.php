<?php
add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_672bba5cedfe0',
	'title' => 'grupo_enlace',
	'fields' => array(
		array(
			'key' => 'field_672bba5d60966',
			'label' => 'Entidad/Servicio',
			'name' => 'entidad_servicio',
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
			'key' => 'field_672bba9b60967',
			'label' => 'Tipo',
			'name' => 'tipo',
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
			'key' => 'field_672bbaad60968',
			'label' => 'Enlace',
			'name' => 'url',
			'aria-label' => '',
			'type' => 'url',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'enlace',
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
) );
} );

add_action( 'init', function() {
	register_post_type( 'enlace', array(
	'labels' => array(
		'name' => 'Enlaces',
		'singular_name' => 'Enlace',
		'menu_name' => 'Enlaces',
		'all_items' => 'Todos Enlaces',
		'edit_item' => 'Editar enlace',
		'view_item' => 'Ver enlace',
		'view_items' => 'Ver Enlaces',
		'add_new_item' => 'Añadir nuevo enlace',
		'add_new' => 'Añadir nuevo enlace',
		'new_item' => 'Nuevo enlace',
		'parent_item_colon' => 'enlace superior:',
		'search_items' => 'Buscar Enlaces',
		'not_found' => 'No se han encontrado enlaces',
		'not_found_in_trash' => 'No hay enlaces en la papelera',
		'archives' => 'Archivo de enlace',
		'attributes' => 'Atributos de enlace',
		'insert_into_item' => 'Insertar en enlace',
		'uploaded_to_this_item' => 'Subido a este enlace',
		'filter_items_list' => 'Filtrar lista de enlaces',
		'filter_by_date' => 'Filtrar enlaces por fecha',
		'items_list_navigation' => 'Navegación por la lista de Enlaces',
		'items_list' => 'Lista de Enlaces',
		'item_published' => 'enlace publicado.',
		'item_published_privately' => 'enlace publicado de forma privada.',
		'item_reverted_to_draft' => 'enlace devuelto a borrador.',
		'item_scheduled' => 'enlace programados.',
		'item_updated' => 'enlace actualizado.',
		'item_link' => 'Enlace a enlace',
		'item_link_description' => 'Un enlace a un enlace.',
	),
	'public' => true,
	'show_in_rest' => true,
	'menu_icon' => 'dashicons-admin-post',
	'supports' => array(
		0 => 'title',
		1 => 'editor',
		2 => 'thumbnail',
		3 => 'custom-fields',
	),
	'delete_with_user' => false,
) );
} );

