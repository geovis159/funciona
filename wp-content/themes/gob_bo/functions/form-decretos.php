<?php

/**
 * FUNCTION: Configuración ACF de decretos
 */


function wgobbo_decretos_acf()
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_65c6810e2b710',
        'title' => 'decretos',
        'fields' => array(
            array(
                'key' => 'field_65c6810ef40ac',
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
                'key' => 'field_65c6811af40ad',
                'label' => 'Descripción',
                'name' => 'descripcion',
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
                'rows' => '',
                'placeholder' => '',
                'new_lines' => '',
            ),
            array(
                'key' => 'field_65c69cdd66266',
                'label' => 'Gestión',
                'name' => 'gestion',
                'aria-label' => '',
                'type' => 'number',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'min' => '',
                'max' => '',
                'placeholder' => '',
                'step' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_65ce79d527e0a',
                'label' => 'Archivo',
                'name' => 'archivo',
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
                    'value' => 'decreto',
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
}
function wggob_decretos()
{
    //Buscando el rol activo
    $roles = wp_get_current_user()->roles;
    $key = array_search('administrator', $roles);
    $capabilities = array(
        // Capacidades plural
        'edit_posts' => 'edit_decretos',
        'edit_others_posts' => 'edit_others_decretos',
        'delete_posts' => 'delete_decretos',
        'publish_posts' => 'publish_decretos',
        'read_private_posts' => 'read_private_decretos',

        // Capacidades singular
        'edit_post' => 'edit_decreto',
        'delete_post' => 'delete_decreto',
        'read_post' => 'read_decreto',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_decretos',
        'delete_published_posts' => 'delete_published_decretos',
        'delete_others_posts' => 'delete_others_decretos',
        'edit_private_posts' => 'edit_private_decretos',
        'edit_published_posts' => 'edit_published_decretos'
    );

    register_post_type('decreto', array(
        'labels' => array(
            'name' => 'Decretos',
            'singular_name' => 'Decreto',
            'menu_name' => 'Decretos',
            'all_items' => 'Todos Decretos',
            'edit_item' => 'Editar Decreto',
            'view_item' => 'Ver Decreto',
            'view_items' => 'Ver Decretos',
            'add_new_item' => 'Añadir nuevo Decreto',
            'add_new' => 'Añadir nuevo Decreto',
            'new_item' => 'Nuevo Decreto',
            'parent_item_colon' => 'Decreto superior:',
            'search_items' => 'Buscar Decretos',
            'not_found' => 'No se han encontrado decretos',
            'not_found_in_trash' => 'No hay decretos en la papelera',
            'archives' => 'Archivo de Decreto',
            'attributes' => 'Atributos de Decreto',
            'insert_into_item' => 'Insertar en decreto',
            'uploaded_to_this_item' => 'Subido a este decreto',
            'filter_items_list' => 'Filtrar lista de decretos',
            'filter_by_date' => 'Filtrar decretos por fecha',
            'items_list_navigation' => 'Navegación por la lista de Decretos',
            'items_list' => 'Lista de Decretos',
            'item_published' => 'Decreto publicado.',
            'item_published_privately' => 'Decreto publicado de forma privada.',
            'item_reverted_to_draft' => 'Decreto devuelto a borrador.',
            'item_scheduled' => 'Decreto programados.',
            'item_updated' => 'Decreto actualizado.',
            'item_link' => 'Enlace a Decreto',
            'item_link_description' => 'Un enlace a un decreto.',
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
        'capability_type' => 'decreto',
        'capabilities' => $capabilities,
    ));
}

function mi_tema_asignar_capacidades_decretos()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');


    // Capacidades plural
    $role->add_cap('edit_decretos');
    $role->add_cap('edit_others_decretos');
    $role->add_cap('delete_decretos');
    $role->add_cap('publish_decretos');
    $role->add_cap('read_private_decretos');

    // Capacidades singular
    $role->add_cap('edit_decreto');
    $role->add_cap('delete_decreto');
    $role->add_cap('read_decreto');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_decretos');
    $role->add_cap('delete_published_decretos');
    $role->add_cap('delete_others_decretos');
    $role->add_cap('edit_private_decretos');
    $role->add_cap('edit_published_decretos');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_decretos');
add_action('acf/include_fields', 'wgobbo_decretos_acf');
add_action('init', 'wggob_decretos');