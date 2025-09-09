<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_6529a1f21f68',
        'title' => 'Rede social',
        'fields' => array(
            array(
                'key' => 'field_65c27beb91',
                'label' => 'Url red social',
                'name' => 'enlace_red_social',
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
                    'value' => 'red_social',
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
    register_post_type('red_social', array(
        'labels' => array(
            'name' => 'Red',
            'singular_name' => 'red',
            'menu_name' => 'Redes sociales',
            'all_items' => 'Todas las redes sociales',
            'edit_item' => 'Editar red social',
            'view_item' => 'Ver red social',
            'view_items' => 'Ver redes sociales',
            'add_new_item' => 'Añadir nueva red social',
            'add_new' => 'Añadir nueva red social',
            'new_item' => 'Nueva red social',
            'parent_item_colon' => 'red social superior:',
            'search_items' => 'Buscar redes sociales',
            'not_found' => 'No se han encontrado redes sociales',
            'not_found_in_trash' => 'No hay redes sociales en la papelera',
            'archives' => 'Archivo de red social',
            'attributes' => 'Atributos de red social',
            'insert_into_item' => 'Insertar en red social',
            'uploaded_to_this_item' => 'Subido a este red social',
            'filter_items_list' => 'Filtrar lista de redes sociales',
            'filter_by_date' => 'Filtrar redes sociales por fecha',
            'items_list_navigation' => 'Navegación por lista de redes sociales',
            'items_list' => 'Lista de redes sociales',
            'item_published' => 'Red social publicado.',
            'item_published_privately' => 'Red social publicado de forma privada.',
            'item_reverted_to_draft' => 'Red social devuelto a borrador.',
            'item_scheduled' => 'Redes sociales programada.',
            'item_updated' => 'Nota actualizada.',
            'item_link' => 'Enlace de redes sociales',
            'item_link_description' => 'Un enlace a un red social.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'supports' => array(
            0 => 'title',
            2 => 'thumbnail',
        ),
        'delete_with_user' => false,
    ));
});

?>