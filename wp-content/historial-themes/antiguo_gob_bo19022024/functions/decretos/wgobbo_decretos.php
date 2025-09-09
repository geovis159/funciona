<?php
/**
 * Function: Personalización de Página de Decretos
 */

function wggob_decretos()
{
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
        'delete_with_user' => false,
    ));
}
