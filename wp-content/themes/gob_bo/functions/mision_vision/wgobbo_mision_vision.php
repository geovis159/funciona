<?php
/**
 * Function: Personalización de Page Misión, visión
 */

function wgobbo_mision_vision()
{
    register_post_type(
        'mision_vision',
        array(
            'labels' => array(
                'name' => 'Misión',
                'singular_name' => 'misión',
                'menu_name' => 'Misión, Visión y valores',
                'all_items' => 'Ver detalles',
                'edit_item' => 'Editar Misión, Visión',
                'view_item' => 'Ver Misión',
                'view_items' => 'Ver Misión',
                'add_new_item' => 'Añadir nuevo Misión',
                'add_new' => 'Añadir nuevo Misión',
                'new_item' => 'Nuevo misión',
                'parent_item_colon' => 'misión superior:',
                'search_items' => 'Buscar misiónes',
                'not_found' => 'No se han encontrado misiónes',
                'not_found_in_trash' => 'No hay misiónes en la papelera',
                'archives' => 'Archivo de misión',
                'attributes' => 'Atributos de misión',
                'insert_into_item' => 'Insertar en misión',
                'uploaded_to_this_item' => 'Subido a este misión',
                'filter_items_list' => 'Filtrar lista de misiónes',
                'filter_by_date' => 'Filtrar misiónes por fecha',
                'items_list_navigation' => 'Navegación por la lista de misiónes',
                'items_list' => 'Lista de misiónes',
                'item_published' => 'misión publicado.',
                'item_published_privately' => 'misión publicado de forma privada.',
                'item_reverted_to_draft' => 'misión devuelto a borrador.',
                'item_scheduled' => 'misión programados.',
                'item_updated' => 'misión actualizado.',
                'item_link' => 'Enlace a misión',
                'item_link_description' => 'Un enlace a un misión.',
            ),
            'public' => true,
            'show_in_rest' => true,
            'supports' => array(
                0 => 'title',
                2 => 'thumbnail',
            ),
            'delete_with_user' => false,
            'show_ui'               => true,
            'show_in_menu'          => false,
        )
    );
}