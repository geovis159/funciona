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
            // array(
            //     'key' => 'field_4_s',
            //     'label' => 'Enlace',
            //     'name' => 'enlace_item',
            //     'aria-label' => '',
            //     'type' => 'link',
            //     'instructions' => '',
            //     'required' => 0,
            //     'conditional_logic' => 0,
            //     'wrapper' => array(
            //         'width' => '',
            //         'class' => '',
            //         'id' => '',
            //     ),
            // ),
            array(
                'key' => 'field_5_s',
                'label' => 'Contenido',
                'name' => 'contenido',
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
                'key' => 'field_7_s',
                'label' => 'Api Gob.bo',
                'name' => 'api_gobbo',
                'aria-label' => '',
                'type' => 'true_false',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'message' => '',
                'default_value' => 0,
                'allow_in_bindings' => 1,
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ),
            array(
                'key' => 'field_8_s',
                'label' => 'Enlace Interno/Externo',
                'name' => 'enlace_item',
                'aria-label' => '',
                'type' => 'link',
                'instructions' => 'Si tiene un enlace interno/externo, remplazará a lá página de contenido y a contenido de Gob.bo ',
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
    //Buscando el rol activo
    $roles = wp_get_current_user()->roles;
    $key = array_search('administrator', $roles);
    $capabilities = array(
        // Capacidades plural
        'edit_posts' => 'edit_servicios',
        'edit_others_posts' => 'edit_others_servicios',
        'delete_posts' => 'delete_servicios',
        'publish_posts' => 'publish_servicios',
        'read_private_posts' => 'read_private_servicios',

        // Capacidades singular
        'edit_post' => 'servicio',
        'delete_post' => 'servicio',
        'read_post' => 'servicio',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_servicios',
        'delete_published_posts' => 'delete_published_servicios',
        'delete_others_posts' => 'delete_others_servicios',
        'edit_private_posts' => 'edit_private_servicios',
        'edit_published_posts' => 'edit_published_servicios'
    );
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
        'menu_icon' => 'dashicons-building',
        'delete_with_user' => false,
        'show_ui'               => true,
        'show_in_menu'          => $key === false ? true : false,
        'map_meta_cap' => true,
        'capability_type' => 'servicio',
        'capabilities' => $capabilities,
    ));
});

function mi_tema_asignar_capacidades_servicios()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');


    // Capacidades plural
    $role->add_cap('edit_servicios');
    $role->add_cap('edit_others_servicios');
    $role->add_cap('delete_servicios');
    $role->add_cap('publish_servicios');
    $role->add_cap('read_private_servicios');

    // Capacidades singular
    $role->add_cap('edit_servicio');
    $role->add_cap('delete_servicio');
    $role->add_cap('read_servicio');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_servicios');
    $role->add_cap('delete_published_servicios');
    $role->add_cap('delete_others_servicios');
    $role->add_cap('edit_private_servicios');
    $role->add_cap('edit_published_servicios');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_servicios');


function servicios_taxonomia_personalizada()
{
    $labels = array(
        'name'              => _x('Servicios', 'taxonomy general name'),
        'singular_name'     => _x('Servicio', 'taxonomy singular name'),
        'search_items'      => __('Buscar tipos de Servicios'),
        'all_items'         => __('Tipos de Servicios'),
        'parent_item'       => __('Servicio tipo Padre'),
        'parent_item_colon' => __('Servicio tipo Padre:'),
        'edit_item'         => __('Editar tipo de Servicio'),
        'update_item'       => __('Actualizar Servicio'),
        'add_new_item'      => __('Añadir Nuevo tipo de Servicio'),
        'new_item_name'     => __('Nuevo Nombre de tipo de Servicio'),
        'menu_name'         => __('Servicios'),
    );

    $args = array(
        'hierarchical'      => true, // true para hacerla jerárquica como categorías, false para etiquetas
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'tipo_servicio'),
    );

    // Reemplaza 'mi_post_type' con el nombre de tu tipo de contenido personalizado
    register_taxonomy('tipo_servicio', array('servicio'), $args);
}
add_action('init', 'servicios_taxonomia_personalizada');
