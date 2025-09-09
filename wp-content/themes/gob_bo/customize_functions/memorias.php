<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group(array(
        'key' => 'grupo_memorias',
        'title' => 'Memorias',
        'fields' => array(
            array(
                'key' => 'field_1_m',
                'label' => 'Gestión',
                'name' => 'gestion',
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
                'display_format' => 'Y',
                'return_format' => 'Y',
                'first_day' => 1,
            ),
            array(
                'key' => 'field_2_m',
                'label' => 'Título memoria institucional',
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
                'key' => 'field_3_m',
                'label' => 'Resumen',
                'name' => 'resumen',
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
                'key' => 'field_4_m',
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
                    'value' => 'memoria',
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
        'edit_posts' => 'edit_memorias',
        'edit_others_posts' => 'edit_others_memorias',
        'delete_posts' => 'delete_memorias',
        'publish_posts' => 'publish_memorias',
        'read_private_posts' => 'read_private_memorias',

        // Capacidades singular
        'edit_post' => 'edit_memoria',
        'delete_post' => 'delete_memoria',
        'read_post' => 'read_memoria',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_memorias',
        'delete_published_posts' => 'delete_published_memorias',
        'delete_others_posts' => 'delete_others_memorias',
        'edit_private_posts' => 'edit_private_memorias',
        'edit_published_posts' => 'edit_published_memorias'
    );
    register_post_type('memoria', array(
        'labels' => array(
            'name' => 'Memorias',
            'singular_name' => 'memoria',
            'menu_name' => 'Memorias',
            'all_items' => 'Todas los memorias',
            'edit_item' => 'Editar memoria',
            'view_item' => 'Ver memoria',
            'view_items' => 'Ver memorias',
            'add_new_item' => 'Añadir nueva memoria',
            'add_new' => 'Añadir nueva memoria',
            'new_item' => 'Nueva memoria',
            'parent_item_colon' => 'Tramite superior:',
            'search_items' => 'Buscar memoria',
            'not_found' => 'No se han encontrado memorias',
            'not_found_in_trash' => 'No hay memorias en la papelera',
            'archives' => 'Archivo de memorias',
            'attributes' => 'Atributos de memoria',
            'insert_into_item' => 'Insertar en memoria',
            'uploaded_to_this_item' => 'Subido a esta memoria',
            'filter_items_list' => 'Filtrar lista de memorias',
            'filter_by_date' => 'Filtrar por fecha',
            'items_list_navigation' => 'Navegación por la lista de memorias',
            'items_list' => 'Lista de memorias',
            'item_published' => 'Memoria publicada.',
            'item_published_privately' => 'Memoria publicada de forma privada.',
            'item_reverted_to_draft' => 'Memoria devuelta a borrador.',
            'item_scheduled' => 'Memoria programada',
            'item_updated' => 'Memoria actualizada',
            'item_link' => 'Enlace a memoria',
            'item_link_description' => 'Un enlace a una memoria.',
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
        'capability_type' => 'memoria',
        'capabilities' => $capabilities,
    ));
});



function mi_tema_asignar_capacidades_memorias()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');


    // Capacidades plural
    $role->add_cap('edit_memorias');
    $role->add_cap('edit_others_memorias');
    $role->add_cap('delete_memorias');
    $role->add_cap('publish_memorias');
    $role->add_cap('read_private_memorias');

    // Capacidades singular
    $role->add_cap('edit_memoria');
    $role->add_cap('delete_memoria');
    $role->add_cap('read_memoria');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_memorias');
    $role->add_cap('delete_published_memorias');
    $role->add_cap('delete_others_memorias');
    $role->add_cap('edit_private_memorias');
    $role->add_cap('edit_published_memorias');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_memorias');
