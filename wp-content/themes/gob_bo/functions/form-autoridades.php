<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_autoridad_65c629a1f21f68',
        'title' => 'Nómina de autoridades',
        'fields' => array(
            array(
                'key' => 'field_autoridad_65c629a27beb11',
                'label' => 'Nombre Completo',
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
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_autoridad_65c629a27beb12',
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
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_autoridad_65c629cc7beb28',
                'label' => 'Resumen de ejecutivo',
                'name' => 'resumen',
                'aria-label' => '',
                'type' => 'wysiwyg',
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
                'key' => 'field_autoridad_65c629e77beb497',
                'label' => 'Imagen',
                'name' => 'imagen',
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


        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'autoridad',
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
        'edit_posts' => 'edit_autoridades',
        'edit_others_posts' => 'edit_others_autoridades',
        'delete_posts' => 'delete_autoridades',
        'publish_posts' => 'publish_autoridades',
        'read_private_posts' => 'read_private_autoridades',

        // Capacidades singular
        'edit_post' => 'edit_autoridad',
        'delete_post' => 'delete_autoridad',
        'read_post' => 'read_autoridad',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_autoridades',
        'delete_published_posts' => 'delete_published_autoridades',
        'delete_others_posts' => 'delete_others_autoridades',
        'edit_private_posts' => 'edit_private_autoridades',
        'edit_published_posts' => 'edit_published_autoridades'
    );

    register_post_type('autoridad', array(
        'labels' => array(
            'name' => 'Autoridades',
            'singular_name' => 'autoridad',
            'menu_name' => 'Nómina de Autoridades',
            'all_items' => 'Todas los Autoridades',
            'edit_item' => 'Editar autoridad',
            'view_item' => 'Ver autoridad',
            'view_items' => 'Ver Autoridades',
            'add_new_item' => 'Añadir nueva Nómina de Autoridades',
            'add_new' => 'Añadir nuevo autoridad',
            'new_item' => 'Nueva autoridad',
            'parent_item_colon' => 'autoridad superior:',
            'search_items' => 'Buscar Autoridades',
            'not_found' => 'No se han encontrado Autoridades',
            'not_found_in_trash' => 'No hay Autoridades en la papelera',
            'archives' => 'Archivo de autoridad',
            'attributes' => 'Atributos de autoridad',
            'insert_into_item' => 'Insertar en autoridad',
            'uploaded_to_this_item' => 'Subido a este autoridad',
            'filter_items_list' => 'Filtrar lista de Autoridades',
            'filter_by_date' => 'Filtrar Autoridades por fecha',
            'items_list_navigation' => 'Navegación por lista de Autoridades',
            'items_list' => 'Lista de Autoridades',
            'item_published' => 'autoridad publicado.',
            'item_published_privately' => 'autoridad publicado de forma privada.',
            'item_reverted_to_draft' => 'autoridad devuelto a borrador.',
            'item_scheduled' => 'Autoridades programadas.',
            'item_updated' => 'autoridad actualizada.',
            'item_link' => 'Enlace a autoridad',
            'item_link_description' => 'Un enlace a un autoridad.',
        ),
        'public' => true,
        'publicly_queryable'  => true,
        'show_in_rest' => true,
        'supports' => array(
            0 => 'title',
            2 => 'thumbnail',
        ),
        // 'menu_icon' => 'dashicons-info',
        'delete_with_user' => false,
        'show_ui'               => true,
        'show_in_menu'          => $key === false ? true : false,
        // 'map_meta_cap' => true,
        // 'capability_type' => 'autoridad',
        // 'capabilities' => $capabilities,
    ));
});

// function mi_tema_asignar_capacidades_autoridades()
// {
//     // Obtiene el rol de administrador
//     $role = get_role('administrator');
//     // Capacidades plural
//     $role->add_cap('edit_autoridades');
//     $role->add_cap('edit_others_autoridades');
//     $role->add_cap('delete_autoridades');
//     $role->add_cap('publish_autoridades');
//     $role->add_cap('read_private_autoridades');

//     // Capacidades singular
//     $role->add_cap('edit_autoridad');
//     $role->add_cap('delete_autoridad');
//     $role->add_cap('read_autoridad');
//     // Otras capacidades

//     $role->add_cap('read');
//     $role->add_cap('delete_private_autoridades');
//     $role->add_cap('delete_published_autoridades');
//     $role->add_cap('delete_others_autoridades');
//     $role->add_cap('edit_private_autoridades');
//     $role->add_cap('edit_published_autoridades');
// }
// add_action('admin_init', 'mi_tema_asignar_capacidades_autoridades');

