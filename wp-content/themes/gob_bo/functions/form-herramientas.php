<?php
add_action('acf/include_fields', function () {
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_herramienta_5c629a1f2fds56',
        'title' => 'Herramientas digitales',
        'fields' => array(
            array(
                'key' => 'field_herramienta_5z629e77eb',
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
                'key' => 'field_herramienta_7c629a27be56',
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
                'key' => 'field_herramienta_7c629a27descrip',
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
                'key' => 'field_herramienta_5c62beb90',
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
                    'value' => 'herramienta',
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

    $roles = wp_get_current_user()->roles;
    $key = array_search('administrator', $roles);
    $capabilities = array(
        // Capacidades plural
        'edit_posts' => 'edit_herramientas',
        'edit_others_posts' => 'edit_others_herramientas',
        'delete_posts' => 'delete_herramientas',
        'publish_posts' => 'publish_herramientas',
        'read_private_posts' => 'read_private_herramientas',

        // Capacidades singular
        'edit_post' => 'edit_herramienta',
        'delete_post' => 'delete_herramienta',
        'read_post' => 'read_herramienta',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_herramientas',
        'delete_published_posts' => 'delete_published_herramientas',
        'delete_others_posts' => 'delete_others_herramientas',
        'edit_private_posts' => 'edit_private_herramientas',
        'edit_published_posts' => 'edit_published_herramientas'
    );
    register_post_type('herramienta', array(
        'labels' => array(
            'name' => 'Herramientas Digitales',
            'singular_name' => 'Herramienta',
            'menu_name' => 'Herramientas o Servios Digitales',
            'all_items' => 'Todos Herramientas o servii',
            'edit_item' => 'Editar Herramienta',
            'view_item' => 'Ver Herramienta',
            'view_items' => 'Ver Herramientas o servii',
            'add_new_item' => 'Añadir nuevo Herramienta',
            'add_new' => 'Añadir nuevo Herramienta',
            'new_item' => 'Nuevo Herramienta',
            'parent_item_colon' => 'Herramienta superior:',
            'search_items' => 'Buscar Herramientas o servii',
            'not_found' => 'No se han encontrado herramientas o servii',
            'not_found_in_trash' => 'No hay herramientas o servii en la papelera',
            'archives' => 'Archivo de Herramienta',
            'attributes' => 'Atributos de Herramienta',
            'insert_into_item' => 'Insertar en herramienta',
            'uploaded_to_this_item' => 'Subido a este herramienta',
            'filter_items_list' => 'Filtrar lista de herramientas o servii',
            'filter_by_date' => 'Filtrar herramientas o servii por fecha',
            'items_list_navigation' => 'Navegación por la lista de Herramientas o servii',
            'items_list' => 'Lista de Herramientas o servii',
            'item_published' => 'Herramienta publicado.',
            'item_published_privately' => 'Herramienta publicado de forma privada.',
            'item_reverted_to_draft' => 'Herramienta devuelto a borrador.',
            'item_scheduled' => 'Herramienta programados.',
            'item_updated' => 'Herramienta actualizado.',
            'item_link' => 'Enlace a Herramienta',
            'item_link_description' => 'Un enlace a un herramienta.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-admin-post',
        'supports' => array(
            0 => 'title',
            2 => 'thumbnail',
            3 => 'custom-fields',
        ),
        'delete_with_user' => false,
        'show_ui'               => true,
        'show_in_menu'          => $key === false ? true : false,
        'map_meta_cap' => true,
        'capability_type' => 'herramienta',
        'capabilities' => $capabilities,
    ));
});
function mi_tema_asignar_capacidades_herramientas()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_herramientas');
    $role->add_cap('edit_others_herramientas');
    $role->add_cap('delete_herramientas');
    $role->add_cap('publish_herramientas');
    $role->add_cap('read_private_herramientas');

    // Capacidades singular
    $role->add_cap('edit_herramienta');
    $role->add_cap('delete_herramienta');
    $role->add_cap('read_herramienta');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_herramientas');
    $role->add_cap('delete_published_herramientas');
    $role->add_cap('delete_others_herramientas');
    $role->add_cap('edit_private_herramientas');
    $role->add_cap('edit_published_herramientas');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_herramientas');
