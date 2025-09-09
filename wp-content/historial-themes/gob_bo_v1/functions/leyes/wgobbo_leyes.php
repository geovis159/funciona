<?php
/**
 * Function: Personalización de Page Leyes
 */
function wggob_leyes () {
    register_post_type(
        'ley',
        array(
            'labels' => array(
                'name' => 'Leyes',
                'singular_name' => 'ley',
                'menu_name' => 'Leyes',
                'all_items' => 'Todos Leyes',
                'edit_item' => 'Editar ley',
                'view_item' => 'Ver ley',
                'view_items' => 'Ver Leyes',
                'add_new_item' => 'Añadir nuevo ley',
                'add_new' => 'Añadir nuevo ley',
                'new_item' => 'Nuevo ley',
                'parent_item_colon' => 'ley superior:',
                'search_items' => 'Buscar Leyes',
                'not_found' => 'No se han encontrado leyes',
                'not_found_in_trash' => 'No hay leyes en la papelera',
                'archives' => 'Archivo de ley',
                'attributes' => 'Atributos de ley',
                'insert_into_item' => 'Insertar en ley',
                'uploaded_to_this_item' => 'Subido a este ley',
                'filter_items_list' => 'Filtrar lista de leyes',
                'filter_by_date' => 'Filtrar leyes por fecha',
                'items_list_navigation' => 'Navegación por la lista de Leyes',
                'items_list' => 'Lista de Leyes',
                'item_published' => 'ley publicado.',
                'item_published_privately' => 'ley publicado de forma privada.',
                'item_reverted_to_draft' => 'ley devuelto a borrador.',
                'item_scheduled' => 'ley programados.',
                'item_updated' => 'ley actualizado.',
                'item_link' => 'Enlace a ley',
                'item_link_description' => 'Un enlace a un ley.',
            ),
            'public' => true,
            'show_in_rest' => true,
            'supports' => array(
                0 => 'title',
                2 => 'thumbnail',
            ),
            'delete_with_user' => false,
        )
    );
};