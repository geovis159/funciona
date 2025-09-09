<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_boletines_65c629a1f21f68',
        'title' => 'Boletines',
        'fields' => array(
            array(
                'key' => 'field_boletines_65c629a27beb11',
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
                'key' => 'field_boletines_ 65c629a27dur01',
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
                'key' => 'field_boletines_65c629da7beb33',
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
                'key' => 'field_boletines_65c629e77beb497',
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
                'key' => 'field_boletines_65c629a27beb90',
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
                    'value' => 'boletin',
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
        'edit_posts' => 'edit_boletines',
        'edit_others_posts' => 'edit_others_boletines',
        'delete_posts' => 'delete_boletines',
        'publish_posts' => 'publish_boletines',
        'read_private_posts' => 'read_private_boletines',

        // Capacidades singular
        'edit_post' => 'edit_boletin',
        'delete_post' => 'delete_boletin',
        'read_post' => 'read_boletin',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_boletines',
        'delete_published_posts' => 'delete_published_boletines',
        'delete_others_posts' => 'delete_others_boletines',
        'edit_private_posts' => 'edit_private_boletines',
        'edit_published_posts' => 'edit_published_boletines'
    );

    register_post_type('boletin', array(
        'labels' => array(
            'name' => 'Boletines',
            'singular_name' => 'boletin',
            'menu_name' => 'Boletines',
            'all_items' => 'Todas los boletines',
            'edit_item' => 'Editar boletin',
            'view_item' => 'Ver boletin',
            'view_items' => 'Ver boletines',
            'add_new_item' => 'Añadir nuevo boletin',
            'add_new' => 'Añadir nuevo boletin',
            'new_item' => 'Nueva boletin',
            'parent_item_colon' => 'boletin superior:',
            'search_items' => 'Buscar boletines',
            'not_found' => 'No se han encontrado boletines',
            'not_found_in_trash' => 'No hay boletines en la papelera',
            'archives' => 'Archivo de boletin',
            'attributes' => 'Atributos de boletin',
            'insert_into_item' => 'Insertar en boletin',
            'uploaded_to_this_item' => 'Subido a este boletin',
            'filter_items_list' => 'Filtrar lista de boletines',
            'filter_by_date' => 'Filtrar boletines por fecha',
            'items_list_navigation' => 'Navegación por lista de boletines',
            'items_list' => 'Lista de boletines',
            'item_published' => 'boletin publicado.',
            'item_published_privately' => 'boletin publicado de forma privada.',
            'item_reverted_to_draft' => 'boletin devuelto a borrador.',
            'item_scheduled' => 'boletines programadas.',
            'item_updated' => 'boletin actualizada.',
            'item_link' => 'Enlace a boletin',
            'item_link_description' => 'Un enlace a un boletin.',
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
        'capability_type' => 'boletin',
        'capabilities' => $capabilities,
    ));
});

function mi_tema_asignar_capacidades_boletines()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_boletines');
    $role->add_cap('edit_others_boletines');
    $role->add_cap('delete_boletines');
    $role->add_cap('publish_boletines');
    $role->add_cap('read_private_boletines');

    // Capacidades singular
    $role->add_cap('edit_boletin');
    $role->add_cap('delete_boletin');
    $role->add_cap('read_boletin');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_boletines');
    $role->add_cap('delete_published_boletines');
    $role->add_cap('delete_others_boletines');
    $role->add_cap('edit_private_boletines');
    $role->add_cap('edit_published_boletines');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_boletines');

