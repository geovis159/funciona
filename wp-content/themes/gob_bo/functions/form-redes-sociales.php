<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_6529a1f21f68',
        'title' => 'Rede social',
        'fields' => array(
            array(
                'key' => 'field_65c27beb91',
                'label' => 'Url red social',
                'name' => 'enlace_red_social',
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
                    'value' => 'red_social',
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
        'edit_posts' => 'edit_redes',
        'edit_others_posts' => 'edit_others_redes',
        'delete_posts' => 'delete_redes',
        'publish_posts' => 'publish_redes',
        'read_private_posts' => 'read_private_redes',

        // Capacidades singular
        'edit_post' => 'edit_red',
        'delete_post' => 'delete_red',
        'read_post' => 'read_red',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_redes',
        'delete_published_posts' => 'delete_published_redes',
        'delete_others_posts' => 'delete_others_redes',
        'edit_private_posts' => 'edit_private_redes',
        'edit_published_posts' => 'edit_published_redes'
    );
    register_post_type('red_social', array(
        'labels' => array(
            'name' => 'Red',
            'singular_name' => 'red',
            'menu_name' => 'Contacto - RRSS',
            'all_items' => 'Todas las redes sociales',
            'edit_item' => 'Editar red social',
            'view_item' => 'Ver red social',
            'view_items' => 'Ver redes sociales',
            'add_new_item' => 'Añadir nueva red social',
            'add_new' => 'Añadir nueva red social',
            'new_item' => 'Nueva red social',
            'parent_item_colon' => 'red social superior:',
            'search_items' => 'Buscar redes sociales',
            'not_found' => 'No se han encontrado redes sociales',
            'not_found_in_trash' => 'No hay redes sociales en la papelera',
            'archives' => 'Archivo de red social',
            'attributes' => 'Atributos de red social',
            'insert_into_item' => 'Insertar en red social',
            'uploaded_to_this_item' => 'Subido a este red social',
            'filter_items_list' => 'Filtrar lista de redes sociales',
            'filter_by_date' => 'Filtrar redes sociales por fecha',
            'items_list_navigation' => 'Navegación por lista de redes sociales',
            'items_list' => 'Lista de redes sociales',
            'item_published' => 'Red social publicado.',
            'item_published_privately' => 'Red social publicado de forma privada.',
            'item_reverted_to_draft' => 'Red social devuelto a borrador.',
            'item_scheduled' => 'Redes sociales programada.',
            'item_updated' => 'Nota actualizada.',
            'item_link' => 'Enlace de redes sociales',
            'item_link_description' => 'Un enlace a un red social.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'supports' => array(
            0 => 'title',
            2 => 'thumbnail',
        ),
        'menu_icon' => 'dashicons-building',
        'delete_with_user' => false,
        'show_ui'               => true,
        'show_in_menu'          => $key === false ? true : false,
        'map_meta_cap' => true,
        'capability_type' => 'red',
        'capabilities' => $capabilities,

    ));
});

function mi_tema_asignar_capacidades_redes()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_redes');
    $role->add_cap('edit_others_redes');
    $role->add_cap('delete_redes');
    $role->add_cap('publish_redes');
    $role->add_cap('read_private_redes');

    // Capacidades singular
    $role->add_cap('edit_red');
    $role->add_cap('delete_red');
    $role->add_cap('read_red');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_redes');
    $role->add_cap('delete_published_redes');
    $role->add_cap('delete_others_redes');
    $role->add_cap('edit_private_redes');
    $role->add_cap('edit_published_redes');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_redes');
