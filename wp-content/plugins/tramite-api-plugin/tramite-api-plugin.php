<?php

/**
 * Plugin Name: Tramites/Servicios Gob.bo Plugin
 * Description: Plugin para tramites y servicios de Gob.bo.
 */
// require 'kint.phar';
// Kint\Renderer\RichRenderer::$theme = 'aante-light.css';

$wp_api_external = plugin_dir_path(__FILE__) . '/api_external_tramites.php';
if (file_exists($wp_api_external)) {
    require_once $wp_api_external;
}

// function obtener_opciones_desde_api()
// {
//     $respuesta = obtener_datos_api();
//     // var_dump('👮 ests es la respuesta de api', $respuesta);
//     $opciones = array();
//     $filas = $respuesta['datos'];
//     foreach ($filas['filas'] as $item) {
//         // var_dump('OSO item', $item['id']);

//         $opciones[$item['id']] = $item['nombre'];
//     }
//     return $opciones;
// }

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    // $opciones = obtener_opciones_desde_api();

    acf_add_local_field_group(array(
        'key' => 'key_grupo_tramites',
        'title' => 'Tramites',
        'fields' => array(
            array(
                'key' => 'key_field_1_t',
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
                'key' => 'key_field_tramite_virtual',
                'label' => 'Trámite desde API',
                'name' => 'tramite_api',
                'type' => 'select',
                'instructions' => 'Selecciona una opción',
                'required' => 0,
                // 'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                // 'choices' => $opciones,
                'choices' => array('Arbol' => 'Arbol', 'Naranja' => 'Naranja'),
                'default_value' => '',
            ),
            array(
                'key' => 'key_field_1_ta',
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
                'key' => 'key_field_2_t',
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
                'key' => 'key_field_r_T',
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
                'key' => 'key_field_3_T',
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
                'key' => 'key_field_4_T',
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
                'key' => 'key_field_5_T',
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
                'key' => 'key_field_6_T',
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
                'key' => 'key_field_7_T',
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
                'key' => 'key_field_8_T',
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
                'key' => 'key_field__T',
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
                    'value' => 'tramitev2',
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
    register_post_type('tramitev2', array(
        'labels' => array(
            'name' => 'Tramites v2',
            'singular_name' => 'tramite',
            'menu_name' => 'Tramites Gob.bo',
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
        'delete_with_user' => false,
        'show_ui'               => true
    ));
});

// Función para crear o actualizar posts en WordPress
function crear_o_actualizar_posts()
{

    $respuesta = gobbo_api_obtener_datos_api();

    // Verifica si se obtuvieron datos correctamente
    if (!$respuesta) {
        return;
    }
    // var_dump('👮 ests es la respuesta de api', $respuesta);
    // $filas = $respuesta['datos'];


    // Recorre los datos y crea o actualiza los posts en WordPress
    foreach ($respuesta['datos'] as $dato) {

        // Verifica si el post ya existe en base a algún identificador único
        $post_tramite = obtener_id_de_post_por_identificador($dato['nombre']);
        // var_dump('$post_id', $post_id);
        // echo '<br>';

        // Si el post no existe, crea uno nuevo
        if (!$post_tramite) {
            $respuesta_id = wp_insert_post(array(
                'post_title' => $dato['nombre'],
                'post_content'  => '',
                'post_status' => 'publish',
                'post_author' => 1,
                'post_mime_type' => $dato['id_tramite'], // guardando el id de trámite en el post
                'post_type' => 'tramitev2', // Puedes cambiar el tipo de publicación si es necesario
            ), true);
            // Verifica si se insertó correctamente
            if (!is_wp_error($respuesta_id)) {
                // Inserta datos personalizados de ACF manualmente

                update_post_meta($respuesta_id, '_tramite', 'key_field_2_t');
                update_post_meta($respuesta_id, 'tramite', $dato['nombre']);
                update_post_meta($respuesta_id, '_descripcion', 'key_field_3_T');
                update_post_meta($respuesta_id, 'descripcion', $dato['descripcion']);
                update_post_meta($respuesta_id, '_codigo', 'key_field_1_t');
                update_post_meta($respuesta_id, 'codigo', $dato['sigla']);
            } else {
                echo "Se produjo un error al insertar el post: " . $respuesta_id->get_error_message();
            }
        } else {
            $post_id = $post_tramite->ID;

            if ($post_tramite->tramite != $dato['nombre']) {
                // echo ' ----------------------------- Se actualizó trámite: ' . $post_id;
                // echo '<br>';
                update_post_meta($post_id, 'tramite', $dato['nombre']);
            }
            if ($post_tramite->descripcion != $dato['descripcion']) {
                // echo '------------------------------ Se actualizó descripción: ' . $post_id;
                // echo '<br>';
                update_post_meta($post_id, 'descripcion', $dato['descripcion']);
            }
            if ($post_tramite->codigo != $dato['sigla']) {
                // echo '------------------------------ Se actualizó resumen: ' . $post_id;
                // echo '<br>';
                update_post_meta($post_id, 'codigo', $dato['sigla']);
            }
        }
    }
}

function crear_o_actualizar_posts_servicios()
{

    $respuesta = gobbo_api_obtener_datos_api_servicios();

    // Verifica si se obtuvieron datos correctamente
    if (!$respuesta) {
        return;
    }
    $filas = $respuesta['datos'];

    global $wpdb;
    $tabla = $wpdb->prefix . 'posts';

    // Obtener servicios actuales desde la base de datos
    $servicios_actuales = $wpdb->get_results("
        SELECT ID, post_name, post_title, post_content 
        FROM $tabla 
        WHERE post_type = 'servicio'
    ", ARRAY_A);

    $ids_servicios_actuales = [];
    $ids_servicios_api = [];

    foreach ($servicios_actuales as $servicio) {
        $ids_servicios_actuales[$servicio['post_name']] = $servicio['ID'];
    }
    // Recorre los datos y crea o actualiza los posts en WordPress
    foreach ($filas as $item) {
        $slug = sanitize_title($item['slug_servicio']);
        $post_id = $ids_servicios_actuales[$slug] ?? null;
        $ids_servicios_api[] = $slug;

        if ($post_id) {
            // Actualizar servicio existente
            wp_update_post([
                'ID'           => $post_id,
                'post_title'   => sanitize_text_field($item['nombre']),
                'post_content' => sanitize_textarea_field($item['descripcion']),
            ]);
            update_post_meta($post_id, 'api_gobbo', true);
            update_post_meta($post_id, 'titulo', $item['nombre']);
            update_post_meta($post_id, 'descripcion', $item['descripcion']);
        } else {
            // Crear nuevo servicio
            $nuevo_id = wp_insert_post([
                'post_title'   => sanitize_text_field($item['nombre']),
                'post_name'    => $slug,
                'post_content' => sanitize_textarea_field($item['descripcion']),
                'post_status'  => 'publish',
                'post_type'    => 'servicio',
            ]);

            if ($nuevo_id) {
                update_post_meta($nuevo_id, 'api_gobbo', true);
                update_post_meta($nuevo_id, 'titulo', $item['nombre']);
                update_post_meta($nuevo_id, 'descripcion', $item['descripcion']);
            }
        }
    }
    // Eliminar servicios que ya no están en la API
    foreach ($ids_servicios_actuales as $slug => $post_id) {
        $api_gobbo = get_post_meta($post_id, 'api_gobbo', true);
        if ($api_gobbo && !in_array($slug, $ids_servicios_api)) {
            wp_delete_post($post_id, true);
        }
    }
}


function gobbo_api_eliminar_crear_posts()
{

    $respuesta = gobbo_api_obtener_datos_api();

    // Verifica si se obtuvieron datos correctamente
    if (!$respuesta) {
        return;
    }
    // var_dump('👮 ests es la respuesta de api', $respuesta);
    // $filas = $respuesta['datos'];
    gobbo_api_eliminar_post();

    // Recorre los datos y crea o actualiza los posts en WordPress
    foreach ($respuesta['datos'] as $dato) {

        // Verifica si el post ya existe en base a algún identificador único
        // $post_tramite = obtener_id_de_post_por_identificador($dato['nombre']);
        // var_dump('$post_id', $post_id);
        // echo '<br>';

        // Si el post no existe, crea uno nuevo

        $respuesta_id = wp_insert_post(array(
            'post_title' => $dato['nombre'],
            'post_content'  => '',
            'post_status' => 'publish',
            'post_author' => 1,
            'post_mime_type' => $dato['id_tramite'], // guardando el id de trámite en el post
            'post_type' => 'tramitev2', // Puedes cambiar el tipo de publicación si es necesario
            'meta_input'   => array(
                'id_tramite' =>  $dato['id_tramite'],
                'slug_tramite' =>  $dato['slug_tramite'],
            ),
        ), true);
        // Verifica si se insertó correctamente
        if (!is_wp_error($respuesta_id)) {
            // Inserta datos personalizados de ACF manualmente

            update_post_meta($respuesta_id, '_tramite', 'key_field_2_t');
            update_post_meta($respuesta_id, 'tramite', $dato['nombre']);
            update_post_meta($respuesta_id, '_descripcion', 'key_field_3_T');
            update_post_meta($respuesta_id, 'descripcion', $dato['descripcion']);
            update_post_meta($respuesta_id, '_codigo', 'key_field_1_t');
            update_post_meta($respuesta_id, 'codigo', $dato['sigla']);
        } else {
            echo "Se produjo un error al insertar el post: " . $respuesta_id->get_error_message();
        }
    }
}

function gobbo_api_eliminar_post()
{
    // $posts_tramite = get_pages(array('post_type' => 'tramitev2'));

    $args = array(
        'post_type' => 'tramitev2',
        'posts_per_page' => -1,
    );

    $posts_tramite = new WP_Query($args);
    if ($posts_tramite->have_posts()) {
        // $post_id = get_the_ID();
        foreach ($posts_tramite->posts as $post_tramite) {
            // Eliminar todos los posts.
            wp_delete_post($post_tramite->ID, true);
        }
    }
}

function obtener_id_de_post_por_identificador($dato_titulo)
{
    $args = array(
        'post_type' => 'tramitev2',
        'posts_per_page' => 1,
        // 'post_status' => 'publish',
        'title' => $dato_titulo,
    );

    $query = new WP_Query($args);
    $post_id = null;
    $primer_post = null;
    if ($query->have_posts()) {
        $primer_post = $query->posts[0];
        $post_id = $primer_post->ID;
    }

    return $primer_post;
}

function iniciar_solo_admin()
{
    global $pagenow;

    if (is_admin() && $pagenow === 'edit.php' && isset($_GET['post_type']) && $_GET['post_type'] === 'tramitev2') {
        // crear_o_actualizar_posts();
        gobbo_api_eliminar_crear_posts();
        // gobbo_api_eliminar_post();
    }
}

function customize_api_tramites($wp_customize)
{
    $wp_customize->add_section(
        'mi_api_tramites',
        array(
            'title' => __('Api tramites/servicios', 'mi-tema'),
            'priority' => 30
        )
    );

    $wp_customize->add_setting('api_tramites_option', array(
        'default' => 'option_local',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('api_tramites_option', array(
        'label' => __('Selecciona una opción', 'mi-tema'),
        'section' => 'mi_api_tramites',
        'type' => 'radio',
        'choices' => array(
            'option_api' => __('Definir Api', 'mi-tema'),
            'option_local' => __('Definir localmente', 'mi-tema'),
        ),
    ));

    $wp_customize->add_setting('id_entidad');
    $wp_customize->add_control(
        'id_entidad',
        array(
            'label' => __('Id de entidad', 'mi-tema'),
            'section' => 'mi_api_tramites',
            'type' => 'number',
            'input_attrs' => array(
                'placeholder' => __('Ejemplo: 416', 'mi-tema'),
            ),
            'active_callback' => 'opcion_seleccionada'
        )
    );
    $wp_customize->add_setting('api_tramites');
    $wp_customize->add_control(
        'api_tramites',
        array(
            'label' => __('Api de tramites/servicios', 'mi-tema'),
            'section' => 'mi_api_tramites',
            'type' => 'text',
            'input_attrs' => array(
                'placeholder' => __('https://www.google.com/mi-api', 'mi-tema'),
            ),
            'active_callback' => 'opcion_seleccionada'
        )
    );
}

function opcion_seleccionada($control)
{
    $option_value = $control->manager->get_setting('api_tramites_option')->value();
    return $option_value === 'option_api';
}


add_action('customize_register', 'customize_api_tramites');

add_action('wp_loaded', 'iniciar_solo_admin');


function gobbo_api_cron_horarios($horarios)
{
    $horarios['cada_hora'] = array(
        'interval' => 3600,
        'display' => __('Cada hora')
    );
    $horarios['cada_30_minutos'] = array(
        'interval' => 1800,
        'display' => __('Cada 30 minutos')
    );
    return $horarios;
}

add_filter('cron_schedules', 'gobbo_api_cron_horarios');

function gobbo_api_cron_lista_tramites()
{
    if (!wp_next_scheduled('cron_evento_api_tramites')) {
        wp_schedule_event(time(), 'cada_30_minutos', 'cron_evento_api_tramites');
    }
}
add_action('init', 'gobbo_api_cron_lista_tramites');

function gobbo_api_cron_lista_servicios()
{
    if (!wp_next_scheduled('cron_evento_api_servicios')) {
        wp_schedule_event(time(), 'cada_30_minutos', 'cron_evento_api_servicios');
    }
}
add_action('init', 'gobbo_api_cron_lista_servicios');

add_action('cron_evento_api_servicios', 'crear_o_actualizar_posts_servicios');
add_action('cron_evento_api_tramites', 'gobbo_api_eliminar_crear_posts');

// Desactivar la tarea programada al desactivar el plugin
function desactivar_cron()
{
    $timestamp = wp_next_scheduled('cron_evento_api_tramites');
    wp_unschedule_event($timestamp, 'cron_evento_api_tramites');
}
register_deactivation_hook(__FILE__, 'desactivar_cron');
