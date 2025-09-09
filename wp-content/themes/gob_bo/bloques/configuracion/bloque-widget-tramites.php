<?php 
function registrar_tramites_widget_bloque()
{
    wp_register_script(
        'tramites-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-tramites.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/widget-tramites.js')
    );
    
    // $terms = get_terms(array(
    //     'taxonomy' => 'tipo_servicio',
    //     'hide_empty' => false,
    // ));
    // $opciones_select = array();

    // foreach ($terms as $term_option) {
    //     array_push($opciones_select, array('value' => $term_option->term_id, 'label' => $term_option->name));
    // }

    // wp_localize_script(
    //     'tramites-widget-bloque',
    //     'miBloqueOpciones',
    //     array(
    //         'opciones' => $opciones_select,
    //     )
    // );

    register_block_type('widget-tramites/tramites-widget-bloque', array(
        'editor_script' => 'tramites-widget-bloque',
        'render_callback' => 'renderizar_tramites_widget_bloque',
        'attributes' => array(
            'titulo' => array(
                'type' => 'string',
                'default' => 'tramites'
            ),
            'mensaje_boton' => array(
                'type' => 'string',
                'default' => 'Ver todos los tramites'
            ),
            'cantidad' => array(
                'type' => 'number',
                'default' => 5
            ),
            // 'etiqueta' => array(
            //     'type' => 'string',
            //     'default' => '-1'
            // ),
        ),
    ));
}
add_action('init', 'registrar_tramites_widget_bloque');

function renderizar_tramites_widget_bloque($attributes)
{
    // Renderiza el widget usando los atributos proporcionados
    ob_start();
    the_widget('Tramites_Widget', $attributes);
    return ob_get_clean();
}

function encolar_tramites_widget_bloque_assets()
{
    wp_enqueue_script(
        'tramites-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-tramites.js',
        array('wp-blocks', 'wp-element', 'wp-editor')
    );
}
add_action('enqueue_block_editor_assets', 'encolar_tramites_widget_bloque_assets');