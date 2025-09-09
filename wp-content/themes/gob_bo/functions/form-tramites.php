<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group(array(
        'key' => 'grupo_tramites',
        'title' => 'Tramites',
        'fields' => array(
            array(
                'key' => 'field_1_t',
                'label' => 'Código',
                'name' => 'codigo',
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
                'key' => 'field_1_ta',
                'label' => 'Tipo de trámite',
                'name' => 'transition',
                'type' => 'select',
                'instructions' => 'Selecciona una opción',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    'virtual' => 'Virtual',
                    'presencial' => 'Presencial
                    ',
                ),
                'default_value' => '',
            ),
            array(
                'key' => 'field_2_t',
                'label' => 'Nombre trámite',
                'name' => 'tramite',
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
                'key' => 'field_r_T',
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
                'key' => 'field_3_T',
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
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_4_T',
                'label' => '¿A quién va dirigido?',
                'name' => 'dirigido',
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
                'key' => 'field_5_T',
                'label' => 'Detalles',
                'name' => 'detalles',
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
                'key' => 'field_6_T',
                'label' => 'Requisitos',
                'name' => 'requisitos',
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
                'key' => 'field_7_T',
                'label' => 'Documento Obtenido',
                'name' => 'obtenido',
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
                'key' => 'field_8_T',
                'label' => 'Vigencia del Documento Obtenido',
                'name' => 'vigencia',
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
                'key' => 'field__T',
                'label' => 'Costo en bolivianos',
                'name' => 'costo',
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
                'maxlength' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'tramite',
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
        'edit_posts' => 'edit_tramites',
        'edit_others_posts' => 'edit_others_tramites',
        'delete_posts' => 'delete_tramites',
        'publish_posts' => 'publish_tramites',
        'read_private_posts' => 'read_private_tramites',

        // Capacidades singular
        'edit_post' => 'edit_tramite',
        'delete_post' => 'delete_tramite',
        'read_post' => 'read_tramite',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_tramites',
        'delete_published_posts' => 'delete_published_tramites',
        'delete_others_posts' => 'delete_others_tramites',
        'edit_private_posts' => 'edit_private_tramites',
        'edit_published_posts' => 'edit_published_tramites'
    );
    register_post_type('tramite', array(
        'labels' => array(
            'name' => 'Tramites',
            'singular_name' => 'tramite',
            'menu_name' => 'Tramites',
            'all_items' => 'Todos los tramites',
            'edit_item' => 'Editar tramite',
            'view_item' => 'Ver tramite',
            'view_items' => 'Ver tramitees',
            'add_new_item' => 'Añadir nuevo tramite',
            'add_new' => 'Añadir nuevo tramite',
            'new_item' => 'Nuevo tramite',
            'parent_item_colon' => 'Tramite superior:',
            'search_items' => 'Buscar tramite',
            'not_found' => 'No se han encontrado tramites',
            'not_found_in_trash' => 'No tramites en la papelera',
            'archives' => 'Archivo de tramites',
            'attributes' => 'Atributos de tramite',
            'insert_into_item' => 'Insertar en tramite',
            'uploaded_to_this_item' => 'Subido a este tramite',
            'filter_items_list' => 'Filtrar lista de tramites',
            'filter_by_date' => 'Filtrar por fecha',
            'items_list_navigation' => 'Navegación por la lista de tramites',
            'items_list' => 'Lista de tramites',
            'item_published' => 'tramite publicado.',
            'item_published_privately' => 'tramite publicado de forma privada.',
            'item_reverted_to_draft' => 'tramite devuelta a borrador.',
            'item_scheduled' => 'tramite programado',
            'item_updated' => 'tramite actualizado',
            'item_link' => 'Enlace a tramite',
            'item_link_description' => 'Un enlace a un tramite.',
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
        'capability_type' => 'tramite',
        'capabilities' => $capabilities,
    ));
});


function mi_tema_asignar_capacidades_tramites()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');


    // Capacidades plural
    $role->add_cap('edit_tramites');
    $role->add_cap('edit_others_tramites');
    $role->add_cap('delete_tramites');
    $role->add_cap('publish_tramites');
    $role->add_cap('read_private_tramites');

    // Capacidades singular
    $role->add_cap('edit_decreto');
    $role->add_cap('delete_decreto');
    $role->add_cap('read_decreto');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_tramites');
    $role->add_cap('delete_published_tramites');
    $role->add_cap('delete_others_tramites');
    $role->add_cap('edit_private_tramites');
    $role->add_cap('edit_published_tramites');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_tramites');
