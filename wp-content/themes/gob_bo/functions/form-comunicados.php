<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_65c629a1f21r56',
        'title' => 'Comunicado',
        'fields' => array(
            array(
                'key' => 'field_67c629a27be34',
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
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_69c629a27beb89',
                'label' => 'Resumen',
                'name' => 'resumen',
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
            // array(
            //     'key' => 'field_69c629a256eb89',
            //     'label' => 'Contenido',
            //     'name' => 'contenido',
            //     'aria-label' => '',
            //     'type' => 'textarea',
            //     'instructions' => '',
            //     'required' => 0,
            //     'conditional_logic' => 0,
            //     'wrapper' => array(
            //         'width' => '',
            //         'class' => '',
            //         'id' => '',
            //     ),
            //     'default_value' => '',
            //     'maxlength' => '',
            //     'placeholder' => '',
            //     'prepend' => '',
            //     'append' => '',
            // ),
            array(
                'key' => 'field_795c629da7be78',
                'label' => 'Fecha',
                'name' => 'fecha',
                'aria-label' => '',
                'type' => 'date_picker',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ),
                'display_format' => 'd/m/Y',
                'return_format' => 'd/m/Y',
                'first_day' => 1,
            ),
            array(
                'key' => 'field_34c629a27beb56',
                'label' => 'Lugar',
                'name' => 'lugar',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50%',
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
                'key' => 'field_65c29987beb497',
                'label' => 'Subir archivo PDF',
                'name' => 'archivo_pdf',
                'aria-label' => '',
                'type' => 'file',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'array',
                'library' => 'all',
                'min_size' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            // array(
            //     'key' => 'field_54c629a27be45',
            //     'label' => 'Enlace lista de comunicados ',
            //     'name' => 'enlace_list',
            //     'aria-label' => '',
            //     'type' => 'link',
            //     'instructions' => '',
            //     'required' => 0,
            //     'conditional_logic' => 0,
            //     'wrapper' => array(
            //         'width' => '50%',
            //         'class' => '',
            //         'id' => '',
            //     ),
            // ),

        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'comunicados',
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
        'edit_posts' => 'edit_comunicados',
        'edit_others_posts' => 'edit_others_comunicados',
        'delete_posts' => 'delete_comunicados',
        'publish_posts' => 'publish_comunicados',
        'read_private_posts' => 'read_private_comunicados',

        // Capacidades singular
        'edit_post' => 'edit_comunicado',
        'delete_post' => 'delete_comunicado',
        'read_post' => 'read_comunicado',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_comunicados',
        'delete_published_posts' => 'delete_published_comunicados',
        'delete_others_posts' => 'delete_others_comunicados',
        'edit_private_posts' => 'edit_private_comunicados',
        'edit_published_posts' => 'edit_published_comunicados'
    );
    register_post_type('comunicados', array(
        'labels' => array(
            'name' => 'Comunicados',
            'singular_name' => 'comunicado',
            'menu_name' => 'Comunicados',
            'all_items' => 'Todos los comunicados',
            'edit_item' => 'Editar comunicado',
            'view_item' => 'Ver comunicado',
            'view_items' => 'Ver comunicados',
            'add_new_item' => 'Añadir nuevo comunicado',
            'add_new' => 'Añadir nuevo comunicado',
            'new_item' => 'Nuevo Comunicado',
            'parent_item_colon' => 'Comunicado superior:',
            'search_items' => 'Buscar comunicados',
            'not_found' => 'No se han encontrado comunicados',
            'not_found_in_trash' => 'No hay comunicados en la papelera',
            'archives' => 'Archivo de comunicado',
            'attributes' => 'Atributos de comunicado',
            'insert_into_item' => 'Insertar en comunicados',
            'uploaded_to_this_item' => 'Subido a este comunicado',
            'filter_items_list' => 'Filtrar lista de comunicados',
            'filter_by_date' => 'Filtrar comunicados por fecha',
            'items_list_navigation' => 'Navegación por lista de comunicados',
            'items_list' => 'Lista de comunicados',
            'item_published' => 'Comunicado publicado.',
            'item_published_privately' => 'Comunicado publicado de forma privada.',
            'item_reverted_to_draft' => 'Comunicado devuelto a borrador.',
            'item_scheduled' => 'Comunicados programados.',
            'item_updated' => 'Comunicado actualizado.',
            'item_link' => 'Enlace a comunicado',
            'item_link_description' => 'Un enlace a un comunicado.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'supports' => array(
            0 => 'title',
            1 => 'editor',
            2 => 'thumbnail',
        ),
        'menu_icon' => 'dashicons-info',
        'delete_with_user' => false,
        'show_ui'               => true,
        'show_in_menu'          => $key === false ? true : false,
        'map_meta_cap' => true,
        'capability_type' => 'comunicado',
        'capabilities' => $capabilities,
    ));
});

function mi_tema_asignar_capacidades_comunicados()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_comunicados');
    $role->add_cap('edit_others_comunicados');
    $role->add_cap('delete_comunicados');
    $role->add_cap('publish_comunicados');
    $role->add_cap('read_private_comunicados');

    // Capacidades singular
    $role->add_cap('edit_comunicado');
    $role->add_cap('delete_comunicado');
    $role->add_cap('read_comunicado');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_comunicados');
    $role->add_cap('delete_published_comunicados');
    $role->add_cap('delete_others_comunicados');
    $role->add_cap('edit_private_comunicados');
    $role->add_cap('edit_published_comunicados');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_comunicados');
