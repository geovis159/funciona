<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group(array(
        'key' => 'grupo_servicios',
        'title' => 'Servicios',
        'fields' => array(
            array(
                'key' => 'field_1_s',
                'label' => 'Titulo',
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
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
           
            array(
                'key' => 'field_2_s',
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
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_3_s',
                'label' => 'Icono',
                'name' => 'icono',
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
                'mime_types' => 'jpg,jpeg,png,gif',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'servicio',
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
    register_post_type('servicio', array(
        'labels' => array(
            'name' => 'Servicios',
            'singular_name' => 'servicio',
            'menu_name' => 'Servicios',
            'all_items' => 'Todos los servicios',
            'edit_item' => 'Editar servicio',
            'view_item' => 'Ver servicio',
            'view_items' => 'Ver servicios',
            'add_new_item' => 'Añadir nuevo servicio',
            'add_new' => 'Añadir nuevo servicio',
            'new_item' => 'Nuevo servicio',
            'parent_item_colon' => 'Servicio superior:',
            'search_items' => 'Buscar servicio',
            'not_found' => 'No se han encontrado servicios',
            'not_found_in_trash' => 'No servicios en la papelera',
            'archives' => 'Archivo de servicios',
            'attributes' => 'Atributos de servicio',
            'insert_into_item' => 'Insertar en servicio',
            'uploaded_to_this_item' => 'Subido a este servicio',
            'filter_items_list' => 'Filtrar lista de servicios',
            'filter_by_date' => 'Filtrar por fecha',
            'items_list_navigation' => 'Navegación por la lista de servicios',
            'items_list' => 'Lista de servicios',
            'item_published' => 'servicio publicado.',
            'item_published_privately' => 'Servicio publicado de forma privada.',
            'item_reverted_to_draft' => 'Servicio devuelta a borrador.',
            'item_scheduled' => 'servicio programado',
            'item_updated' => 'servicio actualizado',
            'item_link' => 'Enlace a servicio',
            'item_link_description' => 'Un enlace a un servicio.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'supports' => array(
            0 => 'title',
            2 => 'thumbnail',
        ),
        'delete_with_user' => false,
    ));
});
?>