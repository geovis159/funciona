<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_insvestigaciones_65c629a1f21f68',
        'title' => ' Banco de trabajo de investigación',
        'fields' => array(
            array(
                'key' => 'field_insvestigaciones_65c629a27beb11',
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
                'key' => 'field_insvestigaciones_ 65c629a27dur01',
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
                'key' => 'field_insvestigaciones_65c629da7beb33',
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
                'key' => 'field_insvestigaciones_65c629e77beb497',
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
                'key' => 'field_insvestigaciones_65c629a27beb90',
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
                    'value' => 'investigacion',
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
        'edit_posts' => 'edit_investigaciones',
        'edit_others_posts' => 'edit_others_investigaciones',
        'delete_posts' => 'delete_investigaciones',
        'publish_posts' => 'publish_investigaciones',
        'read_private_posts' => 'read_private_investigaciones',

        // Capacidades singular
        'edit_post' => 'edit_investigacion',
        'delete_post' => 'delete_investigacion',
        'read_post' => 'read_investigacion',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_investigaciones',
        'delete_published_posts' => 'delete_published_investigaciones',
        'delete_others_posts' => 'delete_others_investigaciones',
        'edit_private_posts' => 'edit_private_investigaciones',
        'edit_published_posts' => 'edit_published_investigaciones'
    );

    register_post_type('investigacion', array(
        'labels' => array(
            'name' => 'Banco de investigaciones',
            'singular_name' => 'trabajo de investigación',
            'menu_name' => 'Banco trabajo de investigaciones',
            'all_items' => 'Todas los investigaciones',
            'edit_item' => 'Editar trabajo de investigación',
            'view_item' => 'Ver trabajo de investigación',
            'view_items' => 'Ver investigaciones',
            'add_new_item' => 'Añadir nuevo trabajo de investigación',
            'add_new' => 'Añadir nuevo trabajo de investigación',
            'new_item' => 'Nueva trabajo de investigación',
            'parent_item_colon' => 'trabajo de investigación superior:',
            'search_items' => 'Buscar investigaciones',
            'not_found' => 'No se han encontrado investigaciones',
            'not_found_in_trash' => 'No hay investigaciones en la papelera',
            'archives' => 'Archivo de trabajo de investigación',
            'attributes' => 'Atributos de trabajo de investigación',
            'insert_into_item' => 'Insertar en trabajo de investigación',
            'uploaded_to_this_item' => 'Subido a este trabajo de investigación',
            'filter_items_list' => 'Filtrar lista de investigaciones',
            'filter_by_date' => 'Filtrar investigaciones por fecha',
            'items_list_navigation' => 'Navegación por lista de investigaciones',
            'items_list' => 'Lista de investigaciones',
            'item_published' => 'trabajo de investigación publicado.',
            'item_published_privately' => 'trabajo de investigación publicado de forma privada.',
            'item_reverted_to_draft' => 'trabajo de investigación devuelto a borrador.',
            'item_scheduled' => 'investigaciones programadas.',
            'item_updated' => 'trabajo de investigación actualizada.',
            'item_link' => 'Enlace a trabajo de investigación',
            'item_link_description' => 'Un enlace a un trabajo de investigación.',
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
        'capability_type' => 'investigación',
        'capabilities' => $capabilities,
    ));
});

function asignar_capacidades_investigaciones()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_investigaciones');
    $role->add_cap('edit_others_investigaciones');
    $role->add_cap('delete_investigaciones');
    $role->add_cap('publish_investigaciones');
    $role->add_cap('read_private_investigaciones');

    // Capacidades singular
    $role->add_cap('edit_investigacion');
    $role->add_cap('delete_investigacion');
    $role->add_cap('read_investigacion');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_investigaciones');
    $role->add_cap('delete_published_investigaciones');
    $role->add_cap('delete_others_investigaciones');
    $role->add_cap('edit_private_investigaciones');
    $role->add_cap('edit_published_investigaciones');
}
add_action('admin_init', 'asignar_capacidades_investigaciones');
