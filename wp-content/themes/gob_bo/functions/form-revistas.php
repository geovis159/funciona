<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_revistas_65c629a1f21f68',
        'title' => 'Revistas',
        'fields' => array(
            array(
                'key' => 'field_revistas_65c629a27beb11',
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
                'key' => 'field_revistas_65c629a27dur01',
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
                'key' => 'field_revistas_65c629da7beb33',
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
                'key' => 'field_revistas_65c629e77beb497',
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
                'key' => 'field_revistas_65c629a27beb90',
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
                    'value' => 'revista',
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
        'edit_posts' => 'edit_revistas',
        'edit_others_posts' => 'edit_others_revistas',
        'delete_posts' => 'delete_revistas',
        'publish_posts' => 'publish_revistas',
        'read_private_posts' => 'read_private_revistas',

        // Capacidades singular
        'edit_post' => 'edit_revista',
        'delete_post' => 'delete_revista',
        'read_post' => 'read_revista',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_revistas',
        'delete_published_posts' => 'delete_published_revistas',
        'delete_others_posts' => 'delete_others_revistas',
        'edit_private_posts' => 'edit_private_revistas',
        'edit_published_posts' => 'edit_published_revistas'
    );

    register_post_type('revista', array(
        'labels' => array(
            'name' => 'Revistas',
            'singular_name' => 'revista',
            'menu_name' => 'Revistas',
            'all_items' => 'Todas los revistas',
            'edit_item' => 'Editar revista',
            'view_item' => 'Ver revista',
            'view_items' => 'Ver revistas',
            'add_new_item' => 'Añadir nuevo revista',
            'add_new' => 'Añadir nuevo revista',
            'new_item' => 'Nueva revista',
            'parent_item_colon' => 'revista superior:',
            'search_items' => 'Buscar revistas',
            'not_found' => 'No se han encontrado revistas',
            'not_found_in_trash' => 'No hay revistas en la papelera',
            'archives' => 'Archivo de revista',
            'attributes' => 'Atributos de revista',
            'insert_into_item' => 'Insertar en revista',
            'uploaded_to_this_item' => 'Subido a este revista',
            'filter_items_list' => 'Filtrar lista de revistas',
            'filter_by_date' => 'Filtrar revistas por fecha',
            'items_list_navigation' => 'Navegación por lista de revistas',
            'items_list' => 'Lista de revistas',
            'item_published' => 'revista publicado.',
            'item_published_privately' => 'revista publicado de forma privada.',
            'item_reverted_to_draft' => 'revista devuelto a borrador.',
            'item_scheduled' => 'revistas programadas.',
            'item_updated' => 'revista actualizada.',
            'item_link' => 'Enlace a revista',
            'item_link_description' => 'Un enlace a un revista.',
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
        'capability_type' => 'revista',
        'capabilities' => $capabilities,
    ));
});

function mi_tema_asignar_capacidades_revistas()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_revistas');
    $role->add_cap('edit_others_revistas');
    $role->add_cap('delete_revistas');
    $role->add_cap('publish_revistas');
    $role->add_cap('read_private_revistas');

    // Capacidades singular
    $role->add_cap('edit_revista');
    $role->add_cap('delete_revista');
    $role->add_cap('read_revista');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_revistas');
    $role->add_cap('delete_published_revistas');
    $role->add_cap('delete_others_revistas');
    $role->add_cap('edit_private_revistas');
    $role->add_cap('edit_published_revistas');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_revistas');

