<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_65c629a1f21f68',
        'title' => 'Nota de prensa',
        'fields' => array(
            array(
                'key' => 'field_65c629a27beb11',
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
                'key' => 'field_65c629a27beb12',
                'label' => 'Resumen nota de prensa',
                'name' => 'resumenTitulo',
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
                'key' => 'field_65c629a27beb13',
                'label' => 'Descripción nota de prensa pie de la imagen',
                'name' => 'infImagen',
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
                'key' => 'field_65c629cc7beb28',
                'label' => 'Contenido nota de prensa',
                'name' => 'descripcion',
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
            // array(
            //     'key' => 'field_65c629da7beb33',
            //     'label' => 'Fecha de publicación',
            //     'name' => 'fecha_de_publicacion',
            //     'aria-label' => '',
            //     'type' => 'date_picker',
            //     'instructions' => '',
            //     'required' => 0,
            //     'conditional_logic' => 0,
            //     'wrapper' => array(
            //         'width' => '50%',
            //         'class' => '',
            //         'id' => '',
            //     ),
            //     'display_format' => 'd/m/Y',
            //     'return_format' => 'd/m/Y',
            //     'first_day' => 1,
            // ),
            array(
                'key' => 'field_65c629a27beb56',
                'label' => 'Lugar',
                'name' => 'lugar',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50%',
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
                'key' => 'field_65c629e77beb497',
                'label' => 'Imagen',
                'name' => 'imagen',
                'aria-label' => '',
                'type' => 'file',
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
            // array(
            //     'key' => 'field_65c629a27beb90',
            //     'label' => 'Enlace detalle nota de prensa',
            //     'name' => 'enlace_item',
            //     'aria-label' => '',
            //     'type' => 'link',
            //     'instructions' => '',
            //     'required' => 0,
            //     'conditional_logic' => 0,
            //     'wrapper' => array(
            //         'width' => '50%',
            //         'class' => '',
            //         'id' => '',
            //     ),
            // ),
            // array(
            //     'key' => 'field_65c629a27beb91',
            //     'label' => 'Enlace lista notas de prensa ',
            //     'name' => 'enlace_list',
            //     'aria-label' => '',
            //     'type' => 'link',
            //     'instructions' => '',
            //     'required' => 0,
            //     'conditional_logic' => 0,
            //     'wrapper' => array(
            //         'width' => '50%',
            //         'class' => '',
            //         'id' => '',
            //     ),
            // ),

        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'nota_prensa',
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
        'edit_posts' => 'edit_notas',
        'edit_others_posts' => 'edit_others_notas',
        'delete_posts' => 'delete_notas',
        'publish_posts' => 'publish_notas',
        'read_private_posts' => 'read_private_notas',

        // Capacidades singular
        'edit_post' => 'edit_nota',
        'delete_post' => 'delete_nota',
        'read_post' => 'read_nota',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_notas',
        'delete_published_posts' => 'delete_published_notas',
        'delete_others_posts' => 'delete_others_notas',
        'edit_private_posts' => 'edit_private_notas',
        'edit_published_posts' => 'edit_published_notas'
    );

    register_post_type('nota_prensa', array(
        'labels' => array(
            'name' => 'Notas',
            'singular_name' => 'nota',
            'menu_name' => 'Nota de prensa',
            'all_items' => 'Todas los notas',
            'edit_item' => 'Editar nota',
            'view_item' => 'Ver nota',
            'view_items' => 'Ver notas',
            'add_new_item' => 'Añadir nueva nota de prensa',
            'add_new' => 'Añadir nuevo nota',
            'new_item' => 'Nueva nota',
            'parent_item_colon' => 'nota superior:',
            'search_items' => 'Buscar Notas',
            'not_found' => 'No se han encontrado notas',
            'not_found_in_trash' => 'No hay notas en la papelera',
            'archives' => 'Archivo de nota',
            'attributes' => 'Atributos de nota',
            'insert_into_item' => 'Insertar en nota',
            'uploaded_to_this_item' => 'Subido a este nota',
            'filter_items_list' => 'Filtrar lista de notas',
            'filter_by_date' => 'Filtrar notas por fecha',
            'items_list_navigation' => 'Navegación por lista de notas',
            'items_list' => 'Lista de notas',
            'item_published' => 'Nota publicado.',
            'item_published_privately' => 'Nota publicado de forma privada.',
            'item_reverted_to_draft' => 'Nota devuelto a borrador.',
            'item_scheduled' => 'Notas programadas.',
            'item_updated' => 'Nota actualizada.',
            'item_link' => 'Enlace a nota',
            'item_link_description' => 'Un enlace a un nota.',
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
        'capability_type' => 'nota',
        'capabilities' => $capabilities,
    ));
});

function mi_tema_asignar_capacidades_notas()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_notas');
    $role->add_cap('edit_others_notas');
    $role->add_cap('delete_notas');
    $role->add_cap('publish_notas');
    $role->add_cap('read_private_notas');

    // Capacidades singular
    $role->add_cap('edit_nota');
    $role->add_cap('delete_nota');
    $role->add_cap('read_nota');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_notas');
    $role->add_cap('delete_published_notas');
    $role->add_cap('delete_others_notas');
    $role->add_cap('edit_private_notas');
    $role->add_cap('edit_published_notas');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_notas');


function notas_taxonomia_personalizada() {
    $labels = array(
        'name'              => _x('Notas', 'taxonomy general name'),
        'singular_name'     => _x('Nota', 'taxonomy singular name'),
        'search_items'      => __('Buscar tipos de Notas'),
        'all_items'         => __('Tipos de Notas'),
        'parent_item'       => __('Nota tipo Padre'),
        'parent_item_colon' => __('Nota tipo Padre:'),
        'edit_item'         => __('Editar tipo de Nota'),
        'update_item'       => __('Actualizar Nota'),
        'add_new_item'      => __('Añadir Nuevo tipo de Nota'),
        'new_item_name'     => __('Nuevo Nombre de tipo de Nota'),
        'menu_name'         => __('Notas'),
    );

    $args = array(
        'hierarchical'      => true, // true para hacerla jerárquica como categorías, false para etiquetas
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'tipo_nota'),
    );

    // Reemplaza 'mi_post_type' con el nombre de tu tipo de contenido personalizado
    register_taxonomy('tipo_nota', array('nota_prensa'), $args);
}
add_action('init', 'notas_taxonomia_personalizada');