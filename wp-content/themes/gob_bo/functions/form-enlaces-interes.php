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
                'key' => 'field_67c629a2758',
                'label' => 'Tipo de página',
                'name' => 'tipo_pagina',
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
    //Buscando el rol activo
    $roles = wp_get_current_user()->roles;
    $key = array_search('administrator', $roles);
    $capabilities = array(
        // Capacidades plural
        'edit_posts' => 'edit_enlaces',
        'edit_others_posts' => 'edit_others_enlaces',
        'delete_posts' => 'delete_enlaces',
        'publish_posts' => 'publish_enlaces',
        'read_private_posts' => 'read_private_enlaces',

        // Capacidades singular
        'edit_post' => 'edit_enlace',
        'delete_post' => 'delete_enlace',
        'read_post' => 'read_enlace',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_enlaces',
        'delete_published_posts' => 'delete_published_enlaces',
        'delete_others_posts' => 'delete_others_enlaces',
        'edit_private_posts' => 'edit_private_enlaces',
        'edit_published_posts' => 'edit_published_enlaces'
    );
    register_post_type('enlace_interes', array(
        'labels' => array(
            'name' => 'Enlaces',
            'singular_name' => 'enlace',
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
        'menu_icon' => 'dashicons-info',
        'delete_with_user' => false,
        'show_ui'               => true,
        'show_in_menu'          => $key === false ? true : false,
        'map_meta_cap' => true,
        'capability_type' => 'enlace',
        'capabilities' => $capabilities,
    ));
});


function mi_tema_asignar_capacidades_enlaces()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_enlaces');
    $role->add_cap('edit_others_enlaces');
    $role->add_cap('delete_enlaces');
    $role->add_cap('publish_enlaces');
    $role->add_cap('read_private_enlaces');

    // Capacidades singular
    $role->add_cap('edit_enlace');
    $role->add_cap('delete_enlace');
    $role->add_cap('read_enlace');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_enlaces');
    $role->add_cap('delete_published_enlaces');
    $role->add_cap('delete_others_enlaces');
    $role->add_cap('edit_private_enlaces');
    $role->add_cap('edit_published_enlaces');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_enlaces');



function enlaces_taxonomia_personalizada() {
    $labels = array(
        'name'              => _x('Enlaces', 'taxonomy general name'),
        'singular_name'     => _x('Enlace', 'taxonomy singular name'),
        'search_items'      => __('Buscar tipos de Enlaces'),
        'all_items'         => __('Tipos de Enlaces'),
        'parent_item'       => __('Enlace tipo Padre'),
        'parent_item_colon' => __('Enlace tipo Padre:'),
        'edit_item'         => __('Editar tipo de enlace'),
        'update_item'       => __('Actualizar Enlace'),
        'add_new_item'      => __('Añadir Nuevo tipo de Enlace'),
        'new_item_name'     => __('Nuevo Nombre de tipo de Enlace'),
        'menu_name'         => __('Enlaces'),
    );

    $args = array(
        'hierarchical'      => true, // true para hacerla jerárquica como categorías, false para etiquetas
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'tipo_enlace'),
    );

    // Reemplaza 'mi_post_type' con el nombre de tu tipo de contenido personalizado
    register_taxonomy('tipo_enlace', array('enlace_interes'), $args);
}
add_action('init', 'enlaces_taxonomia_personalizada');