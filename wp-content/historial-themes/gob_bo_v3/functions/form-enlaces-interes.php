<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_65c629a1f2fds56',
        'title' => 'Enlace de interes',
        'fields' => array(
            array(
                'key' => 'field_65z629e77eb',
                'label' => 'Imagen',
                'name' => 'imagen',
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
            ),
            array(
                'key' => 'field_67c629a27be56',
                'label' => 'Texto para el enlace',
                'name' => 'enlace_texto',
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
                'key' => 'field_65c62beb90',
                'label' => 'Enlace',
                'name' => 'enlace_item',
                'aria-label' => '',
                'type' => 'link',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
            ),
          
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'enlace_interes',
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
    register_post_type('enlace_interes', array(
        'labels' => array(
            'name' => 'Enlaces',
            'singular_name' => 'enlaces',
            'menu_name' => 'Enlaces de interes',
            'all_items' => 'Todos los enlaces de interes',
            'edit_item' => 'Editar enlaces de interes',
            'view_item' => 'Ver enlaces de interes',
            'view_items' => 'Ver enlaces de interes',
            'add_new_item' => 'Añadir nuevo enlaces de interes',
            'add_new' => 'Añadir nuevo enlaces de interes',
            'new_item' => 'Nuevo enlaces de interes',
            'parent_item_colon' => 'enlaces de interes superior:',
            'search_items' => 'Buscar enlaces de interes',
            'not_found' => 'No se han encontrado enlaces de interes',
            'not_found_in_trash' => 'No hay enlaces de interes en la papelera',
            'archives' => 'Archivo de enlaces de interes',
            'attributes' => 'Atributos de enlaces de interes',
            'insert_into_item' => 'Insertar en enlaces de interes',
            'uploaded_to_this_item' => 'Subido a este enlaces de interes',
            'filter_items_list' => 'Filtrar lista de enlaces de interes',
            'filter_by_date' => 'Filtrar enlaces de interes por fecha',
            'items_list_navigation' => 'Navegación por lista de enlaces de interes',
            'items_list' => 'Lista de enlaces de interes',
            'item_published' => 'enlaces de interes publicado.',
            'item_published_privately' => 'enlaces de interes publicado de forma privada.',
            'item_reverted_to_draft' => 'enlaces de interes devuelto a borrador.',
            'item_scheduled' => 'enlaces de interes programados.',
            'item_updated' => 'enlaces de interes actualizado.',
            'item_link' => 'Enlace a enlaces de interes',
            'item_link_description' => 'Un enlace a un enlaces de interes.',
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