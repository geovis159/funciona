<?php

/**
 * FUNCTION: Configuración ACF de decretos
 */


 function wgobbo_leyes_acf () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(
        array(
            'key' => 'group_65c629a1f21f6',
            'title' => 'Leyes',
            'fields' => array(
                array(
                    'key' => 'field_65c629a27beb1',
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
                    'key' => 'field_65c629cc7beb2',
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
                    'key' => 'field_65c629da7beb3',
                    'label' => 'Fecha de publicación',
                    'name' => 'fecha_de_publicacion',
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
                ),
                array(
                    'key' => 'field_65c629e77beb4',
                    'label' => 'Descargar',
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
                        'value' => 'ley',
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
        )
    );
};
function wggob_leyes()
{
    //Buscando el rol activo
    $roles = wp_get_current_user()->roles;
    $key = array_search('administrator', $roles);
    $capabilities = array(
        // Capacidades plural
        'edit_posts' => 'edit_leyes',
        'edit_others_posts' => 'edit_others_leyes',
        'delete_posts' => 'delete_leyes',
        'publish_posts' => 'publish_leyes',
        'read_private_posts' => 'read_private_leyes',

        // Capacidades singular
        'edit_post' => 'edit_ley',
        'delete_post' => 'delete_ley',
        'read_post' => 'read_ley',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_leyes',
        'delete_published_posts' => 'delete_published_leyes',
        'delete_others_posts' => 'delete_others_leyes',
        'edit_private_posts' => 'edit_private_leyes',
        'edit_published_posts' => 'edit_published_leyes'
    );

    register_post_type(
        'ley',
        array(
            'labels' => array(
                'name' => 'Leyes',
                'singular_name' => 'ley',
                'menu_name' => 'Leyes',
                'all_items' => 'Todos Leyes',
                'edit_item' => 'Editar ley',
                'view_item' => 'Ver ley',
                'view_items' => 'Ver Leyes',
                'add_new_item' => 'Añadir nuevo ley',
                'add_new' => 'Añadir nuevo ley',
                'new_item' => 'Nuevo ley',
                'parent_item_colon' => 'ley superior:',
                'search_items' => 'Buscar Leyes',
                'not_found' => 'No se han encontrado leyes',
                'not_found_in_trash' => 'No hay leyes en la papelera',
                'archives' => 'Archivo de ley',
                'attributes' => 'Atributos de ley',
                'insert_into_item' => 'Insertar en ley',
                'uploaded_to_this_item' => 'Subido a este ley',
                'filter_items_list' => 'Filtrar lista de leyes',
                'filter_by_date' => 'Filtrar leyes por fecha',
                'items_list_navigation' => 'Navegación por la lista de Leyes',
                'items_list' => 'Lista de Leyes',
                'item_published' => 'ley publicado.',
                'item_published_privately' => 'ley publicado de forma privada.',
                'item_reverted_to_draft' => 'ley devuelto a borrador.',
                'item_scheduled' => 'ley programados.',
                'item_updated' => 'ley actualizado.',
                'item_link' => 'Enlace a ley',
                'item_link_description' => 'Un enlace a un ley.',
            ),
            'public' => true,
            'show_in_rest' => true,
            'supports' => array(
                0 => 'title',
                2 => 'thumbnail',
            ),
            'menu_icon' => 'dashicons-media-document',
            'delete_with_user' => false,
            'show_ui'               => true,
            'show_in_menu'          => $key === false ? true : false,
            'map_meta_cap' => true,
            'capability_type' => 'ley',
            'capabilities' => $capabilities,
        )
    );
};

function mi_tema_asignar_capacidades()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');


    // Capacidades plural
    $role->add_cap('edit_leyes');
    $role->add_cap('edit_others_leyes');
    $role->add_cap('delete_leyes');
    $role->add_cap('publish_leyes');
    $role->add_cap('read_private_leyes');

    // Capacidades singular
    $role->add_cap('edit_ley');
    $role->add_cap('delete_ley');
    $role->add_cap('read_ley');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_leyes');
    $role->add_cap('delete_published_leyes');
    $role->add_cap('delete_others_leyes');
    $role->add_cap('edit_private_leyes');
    $role->add_cap('edit_published_leyes');
}
add_action('admin_init', 'mi_tema_asignar_capacidades');
add_action('acf/include_fields', 'wgobbo_leyes_acf');
add_action('init', 'wggob_leyes');
