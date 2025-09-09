<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'grupo_carrousel',
        'title' => 'Carrousel',
        'fields' => array(
            array(
                'key' => 'field_1',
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
                'key' => 'field_2',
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
                'key' => 'field_3',
                'label' => 'Enlace',
                'name' => 'enlace',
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
            array(
                'key' => 'field_3a',
                'label' => 'Tipo de enlace',
                'name' => 'tipoenlace',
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
                    'button' => 'Botón',
                    'a' => 'Enlace de texto',
                ),
                'default_value' => '',
            ),
            array(
                'key' => 'field_4',
                'label' => 'Imagen de fondo',
                'name' => 'fondo',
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
            array(
                'key' => 'field_5',
                'label' => 'Color',
                'name' => 'color_picker',
                'type' => 'color_picker',
                'instructions' => 'Selecciona un color.',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
            ),
            array(
                'key' => 'field_6',
                'label' => 'Tipo de transición',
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
                    'carousel slide' => 'Deslizar',
                    'carousel slide carousel-fade' => 'Desvanecer',
                ),
                'default_value' => '',
            ),
            array(
                'key' => 'field_7',
                'label' => 'Duración de la transición (milisegundos)',
                'name' => 'duration',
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
            array(
                'key' => 'field_8',
                'label' => 'Prioridad (orden de las imagenes)',
                'name' => 'prioridad',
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
                    'value' => 'image_carrousel',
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
        'edit_posts' => 'edit_carrouseles',
        'edit_others_posts' => 'edit_others_carrouseles',
        'delete_posts' => 'delete_carrouseles',
        'publish_posts' => 'publish_carrouseles',
        'read_private_posts' => 'read_private_carrouseles',

        // Capacidades singular
        'edit_post' => 'edit_carrousel',
        'delete_post' => 'delete_carrousel',
        'read_post' => 'read_carrousel',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_carrouseles',
        'delete_published_posts' => 'delete_published_carrouseles',
        'delete_others_posts' => 'delete_others_carrouseles',
        'edit_private_posts' => 'edit_private_carrouseles',
        'edit_published_posts' => 'edit_published_carrouseles'
    );
    register_post_type('image_carrousel', array(
        'labels' => array(
            'name' => 'Carrousel',
            'singular_name' => 'carrousel',
            'menu_name' => 'Carrousel',
            'all_items' => 'Todas las imágenes',
            'edit_item' => 'Editar imagen',
            'view_item' => 'Ver imagen',
            'view_items' => 'Ver imagenes',
            'add_new_item' => 'Añadir nueva imagen',
            'add_new' => 'Añadir nueva imagen',
            'new_item' => 'Nueva imagen',
            'parent_item_colon' => 'imagen superior:',
            'search_items' => 'Buscar imagen',
            'not_found' => 'No se han encontrado imagenes',
            'not_found_in_trash' => 'No imagenes en la papelera',
            'archives' => 'Archivo de carrousel',
            'attributes' => 'Atributos de imagen',
            'insert_into_item' => 'Insertar en imegen',
            'uploaded_to_this_item' => 'Subido a esta imagen',
            'filter_items_list' => 'Filtrar lista de imagenes',
            'filter_by_date' => 'Filtrar por fecha',
            'items_list_navigation' => 'Navegación por la lista de Imágenes',
            'items_list' => 'Lista de Imágenes',
            'item_published' => 'imagen publicada.',
            'item_published_privately' => 'imagen publicada de forma privada.',
            'item_reverted_to_draft' => 'imagen devuelta a borrador.',
            'item_scheduled' => 'imagen programada',
            'item_updated' => 'imagen actualizada',
            'item_link' => 'Enlace a imagen',
            'item_link_description' => 'Un enlace a una imagen.',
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
        'capability_type' => 'carrousel',
        'capabilities' => $capabilities,
    ));
});

function mi_tema_asignar_capacidades_carrouseles()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_carrouseles');
    $role->add_cap('edit_others_carrouseles');
    $role->add_cap('delete_carrouseles');
    $role->add_cap('publish_carrouseles');
    $role->add_cap('read_private_carrouseles');

    // Capacidades singular
    $role->add_cap('edit_carrousel');
    $role->add_cap('delete_carrousel');
    $role->add_cap('read_carrousel');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_carrouseles');
    $role->add_cap('delete_published_carrouseles');
    $role->add_cap('delete_others_carrouseles');
    $role->add_cap('edit_private_carrouseles');
    $role->add_cap('edit_published_carrouseles');
} 
add_action('admin_init', 'mi_tema_asignar_capacidades_carrouseles');


function personalizador_carrousel($wp_customize)
{
    if (is_customize_preview()) {
        $wp_customize->add_section('hero_carrusel_section', array(
            'title' => 'Hero y Carrousel',
            'priority' => 30,
        ));

        $wp_customize->add_setting('mostrar_hero', array(
            'capability' => 'edit_theme_options',
            'default' => false,
        ));

        $wp_customize->add_control('mostrar_hero_control', array(
            'section' => 'hero_carrusel_section',
            'settings' => 'mostrar_hero',
            'label' => __('Mostrar Hero -(Esta opción muestra de manera estática la primera imagen del carrousel)', 'mi-tema'),
            'type' => 'checkbox',
        ));

        $wp_customize->add_setting('mostrar_carrusel', array(
            'capability' => 'edit_theme_options',
            'default' => false,
        ));

        $wp_customize->add_control('mostrar_carrusel_control', array(
            'section' => 'hero_carrusel_section',
            'settings' => 'mostrar_carrusel',
            'label' => __('Mostrar Carrusel - (Esta opción muestra todas las imagenes del carrousel)', 'mi-tema'),
            'type' => 'checkbox',
        ));
    }
}
add_action('customize_register', 'personalizador_carrousel');
