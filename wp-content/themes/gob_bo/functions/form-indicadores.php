<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_indicador_65c629a1f2fds56',
        'title' => 'Indicadores',
        'fields' => array(
            array(
                'key' => 'field_indicador_65z629e77eb',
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
                'key' => 'field_indicador_67c629a27be56',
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
                'key' => 'field_indicador_67c33629a2758',
                'label' => 'Descripción',
                'name' => 'indicaciones',
                'aria-label' => '',
                'type' => 'textarea',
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
                'key' => 'field_indicador_65c62beb90',
                'label' => 'Enlace',
                'name' => 'enlace_item',
                'aria-label' => '',
                'type' => 'link',
                'instructions' => 'Toma prioridad el enlace',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
            ),
            array(
                'key' => 'field_indicador_67ffcbe10470a',
                'label' => 'documento',
                'name' => 'documento',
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
                'allow_in_bindings' => 0,
            ),



        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'indicador',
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
        'edit_posts' => 'edit_indicadores',
        'edit_others_posts' => 'edit_others_indicadores',
        'delete_posts' => 'delete_indicadores',
        'publish_posts' => 'publish_indicadores',
        'read_private_posts' => 'read_private_indicadores',

        // Capacidades singular
        'edit_post' => 'editd_indicador',
        'delete_post' => 'deleted_indicador',
        'read_post' => 'readd_indicador',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_indicadores',
        'delete_published_posts' => 'delete_published_indicadores',
        'delete_others_posts' => 'delete_others_indicadores',
        'edit_private_posts' => 'edit_private_indicadores',
        'edit_published_posts' => 'edit_published_indicadores'
    );
    register_post_type('indicador', array(
        'labels' => array(
            'name' => 'Indicadores',
            'singular_name' => 'indicador',
            'menu_name' => 'indicadores',
            'all_items' => 'Todos los indicadores',
            'edit_item' => 'Editar indicadores',
            'view_item' => 'Ver indicadores',
            'view_items' => 'Ver indicadores',
            'add_new_item' => 'Añadir nuevo indicadores',
            'add_new' => 'Añadir nuevo indicadores',
            'new_item' => 'Nuevo indicadores',
            'parent_item_colon' => 'indicadores superior:',
            'search_items' => 'Buscar indicadores',
            'not_found' => 'No se han encontrado indicadores',
            'not_found_in_trash' => 'No hay indicadores en la papelera',
            'archives' => 'Archivo de indicadores',
            'attributes' => 'Atributos de indicadores',
            'insert_into_item' => 'Insertar en indicadores',
            'uploaded_to_this_item' => 'Subido a este indicadores',
            'filter_items_list' => 'Filtrar lista de indicadores',
            'filter_by_date' => 'Filtrar indicadores por fecha',
            'items_list_navigation' => 'Navegación por lista de indicadores',
            'items_list' => 'Lista de indicadores',
            'item_published' => 'indicadores publicado.',
            'item_published_privately' => 'indicadores publicado de forma privada.',
            'item_reverted_to_draft' => 'indicadores devuelto a borrador.',
            'item_scheduled' => 'indicadores programados.',
            'item_updated' => 'indicadores actualizado.',
            'item_link' => 'Enlace a indicadores',
            'item_link_description' => 'Un enlace a un indicadores.',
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
        'capability_type' => 'indicador',
        'capabilities' => $capabilities,
    ));
});


function mi_tema_asignar_capacidades_indicadores()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_indicadores');
    $role->add_cap('edit_others_indicadores');
    $role->add_cap('delete_indicadores');
    $role->add_cap('publish_indicadores');
    $role->add_cap('read_private_indicadores');

    // Capacidades singular
    $role->add_cap('editd_indicador');
    $role->add_cap('deleted_indicador');
    $role->add_cap('readd_indicador');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_indicadores');
    $role->add_cap('delete_published_indicadores');
    $role->add_cap('delete_others_indicadores');
    $role->add_cap('edit_private_indicadores');
    $role->add_cap('edit_published_indicadores');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_indicadores');



function indicadores_taxonomia_personalizada() {
    $labels = array(
        'name'              => _x('Indicadores', 'taxonomy general name'),
        'singular_name'     => _x('Indicador', 'taxonomy singular name'),
        'search_items'      => __('Buscar tipos de Indicadores'),
        'all_items'         => __('Tipos de Indicadores'),
        'parent_item'       => __('Indicador tipo Padre'),
        'parent_item_colon' => __('Indicador tipo Padre:'),
        'edit_item'         => __('Editar tipo de Indicador'),
        'update_item'       => __('Actualizar Indicador'),
        'add_new_item'      => __('Añadir Nuevo tipo de Indicador'),
        'new_item_name'     => __('Nuevo Nombre de tipo de Indicador'),
        'menu_name'         => __('Indicadores'),
    );

    $args = array(
        'hierarchical'      => true, // true para hacerla jerárquica como categorías, false para etiquetas
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'tipo_indicador'),
    );

    // Reemplaza 'mi_post_type' con el nombre de tu tipo de contenido personalizado
    register_taxonomy('tipo_indicador', array('indicador'), $args);
}
add_action('init', 'indicadores_taxonomia_personalizada');