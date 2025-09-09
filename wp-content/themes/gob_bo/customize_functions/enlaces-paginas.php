<?php
// add_action('acf/include_fields', function () {
//     if (!function_exists('acf_add_local_field_group')) {
//         return;
//     }
//     acf_add_local_field_group(array(
//         'key' => 'grupo_enlaces_pag',
//         'title' => 'Enlaces Paginas',
//         'fields' => array(
//             array(
//                 'key' => 'field_2_ep',
//                 'label' => 'Seleciona enlace de pagina',
//                 'name' => 'enlace',
//                 'aria-label' => '',
//                 'type' => 'link',
//                 'instructions' => '',
//                 'required' => 0,
//                 'conditional_logic' => 0,
//                 'wrapper' => array(
//                     'width' => '',
//                     'class' => '',
//                     'id' => '',
//                 ),
//             ),
//             array(
//                 'key' => 'field_3_ep',
//                 'label' => 'Selecionar pagina',
//                 'name' => 'keyPagina',
//                 'type' => 'select',
//                 'instructions' => 'Selecciona una opción',
//                 'required' => 0,
//                 'conditional_logic' => 0,
//                 'wrapper' => array(
//                     'width' => '',
//                     'class' => '',
//                     'id' => '',
//                 ),
//                 'choices' => array(
//                     'ver_tramites' => 'Ver tramites',
//                     'ad_tramites' => 'Actualización de datos tramites',
//                     'lista_notas' => 'Lista notas de prensa',
//                     'detalle_nota' => 'Detalle nota de prensa',
//                     'lista_comunicados' => 'Lista de comunicados',
//                     'detalle_comunicado' => 'Detalle comunicado',
//                     'lista_direcciones' => 'Lista de direcciones',
//                 ),
//                 'default_value' => '',
//             ),
//         ),
//         'location' => array(
//             array(
//                 array(
//                     'param' => 'post_type',
//                     'operator' => '==',
//                     'value' => 'enlacep',
//                 ),
//             ),
//         ),
//         'menu_order' => 0,
//         'position' => 'normal',
//         'style' => 'default',
//         'label_placement' => 'top',
//         'instruction_placement' => 'label',
//         'hide_on_screen' => '',
//         'active' => true,
//         'description' => '',
//         'show_in_rest' => 0,
//     ));
// });

// add_action('init', function () {
//     register_post_type('enlacep', array(
//         'labels' => array(
//             'name' => 'Enlaces Paginas',
//             'singular_name' => 'enlacep',
//             'menu_name' => 'Enlaces de Paginas',
//             'all_items' => 'Todos los enlaces',
//             'edit_item' => 'Editar enlace',
//             'view_item' => 'Ver enlace',
//             'view_items' => 'Ver enlaces',
//             'add_new_item' => 'Añadir nuevo enlace',
//             'add_new' => 'Añadir nuevo enlace',
//             'new_item' => 'Nuevo enlace',
//             'parent_item_colon' => 'enlace superior:',
//             'search_items' => 'Buscar enlace',
//             'not_found' => 'No se han encontrado enlaces',
//             'not_found_in_trash' => 'No Enlaces en la papelera',
//             'archives' => 'Archivo de enlaces',
//             'attributes' => 'Atributos de enlace',
//             'insert_into_item' => 'Insertar en enlace',
//             'uploaded_to_this_item' => 'Subido a este enlace',
//             'filter_items_list' => 'Filtrar lista de enlaces',
//             'filter_by_date' => 'Filtrar por fecha',
//             'items_list_navigation' => 'Navegación por la lista de enlaces',
//             'items_list' => 'Lista de enlaces',
//             'item_published' => 'Enlace publicado.',
//             'item_published_privately' => 'Enlace publicado de forma privada.',
//             'item_reverted_to_draft' => 'Enlace devuelta a borrador.',
//             'item_scheduled' => 'Enlace programado',
//             'item_updated' => 'Enlace actualizado',
//             'item_link' => 'Enlace a enlace',
//             'item_link_description' => 'Un enlace a un enlace.',
//         ),
//         'public' => true,
//         'show_in_rest' => true,
//         'supports' => array(
//             0 => 'title',
//             2 => 'thumbnail',
//         ),
//         'delete_with_user' => false,
//         'show_ui'               => true,
//         'show_in_menu'          => true,
//     ));
// });
