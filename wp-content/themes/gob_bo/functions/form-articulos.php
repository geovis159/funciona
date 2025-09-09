<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_articulos_65c629a1f21f68',
        'title' => 'Articulos',
        'fields' => array(
            array(
                'key' => 'field_articulos_65c629a27beb11',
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
                'key' => 'field_articulos_ 65c629a27dur01',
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

            array(
                'key' => 'field_articulos_65c629da7beb33',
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
                'key' => 'field_articulos_65c629e77beb497',
                'label' => 'Portada',
                'name' => 'imagen',
                'aria-label' => '',
                'type' => 'image',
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

            array(
                'key' => 'field_articulos_65c629a27beb90',
                'label' => 'Documento descarga',
                'name' => 'descargar',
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

        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'articulo',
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
        'edit_posts' => 'edit_articulos',
        'edit_others_posts' => 'edit_others_articulos',
        'delete_posts' => 'delete_articulos',
        'publish_posts' => 'publish_articulos',
        'read_private_posts' => 'read_private_articulos',

        // Capacidades singular
        'edit_post' => 'edit_articulo',
        'delete_post' => 'delete_articulo',
        'read_post' => 'read_articulo',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_articulos',
        'delete_published_posts' => 'delete_published_articulos',
        'delete_others_posts' => 'delete_others_articulos',
        'edit_private_posts' => 'edit_private_articulos',
        'edit_published_posts' => 'edit_published_articulos'
    );

    register_post_type('articulo', array(
        'labels' => array(
            'name' => 'Articulos',
            'singular_name' => 'articulo',
            'menu_name' => 'Articulos',
            'all_items' => 'Todas los articulos',
            'edit_item' => 'Editar articulo',
            'view_item' => 'Ver articulo',
            'view_items' => 'Ver articulos',
            'add_new_item' => 'Añadir nuevo articulo',
            'add_new' => 'Añadir nuevo articulo',
            'new_item' => 'Nueva articulo',
            'parent_item_colon' => 'articulo superior:',
            'search_items' => 'Buscar articulos',
            'not_found' => 'No se han encontrado articulos',
            'not_found_in_trash' => 'No hay articulos en la papelera',
            'archives' => 'Archivo de articulo',
            'attributes' => 'Atributos de articulo',
            'insert_into_item' => 'Insertar en articulo',
            'uploaded_to_this_item' => 'Subido a este articulo',
            'filter_items_list' => 'Filtrar lista de articulos',
            'filter_by_date' => 'Filtrar articulos por fecha',
            'items_list_navigation' => 'Navegación por lista de articulos',
            'items_list' => 'Lista de articulos',
            'item_published' => 'articulo publicado.',
            'item_published_privately' => 'articulo publicado de forma privada.',
            'item_reverted_to_draft' => 'articulo devuelto a borrador.',
            'item_scheduled' => 'articulos programadas.',
            'item_updated' => 'articulo actualizada.',
            'item_link' => 'Enlace a articulo',
            'item_link_description' => 'Un enlace a un articulo.',
        ),
        'public' => true,
        'publicly_queryable'  => true,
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
        'capability_type' => 'articulo',
        'capabilities' => $capabilities,
    ));
});

function mi_tema_asignar_capacidades_articulos()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_articulos');
    $role->add_cap('edit_others_articulos');
    $role->add_cap('delete_articulos');
    $role->add_cap('publish_articulos');
    $role->add_cap('read_private_articulos');

    // Capacidades singular
    $role->add_cap('edit_articulo');
    $role->add_cap('delete_articulo');
    $role->add_cap('read_articulo');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_articulos');
    $role->add_cap('delete_published_articulos');
    $role->add_cap('delete_others_articulos');
    $role->add_cap('edit_private_articulos');
    $role->add_cap('edit_published_articulos');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_articulos');

