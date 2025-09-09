<?php 
function registrar_notas_widget_bloque()
{
    wp_register_script(
        'notas-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-notas.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/widget-notas.js')
    );
    $terms = get_terms(array(
        'taxonomy' => 'tipo_nota',
        'hide_empty' => false,
    ));
    $opciones_select = array();

    foreach ($terms as $term_option) {
        array_push($opciones_select, array('value' => $term_option->term_id, 'label' => $term_option->name));
    }

    wp_localize_script(
        'notas-widget-bloque',
        'miBloqueOpciones',
        array(
            'opciones' => $opciones_select,
        )
    );

    register_block_type('widget-notas/notas-widget-bloque', array(
        'editor_script' => 'notas-widget-bloque',
        'render_callback' => 'renderizar_notas_widget_bloque',
        'attributes' => array(
            'titulo' => array(
                'type' => 'string',
                'default' => 'Notas de prensa'
            ),
            'mensaje_boton' => array(
                'type' => 'string',
                'default' => 'Ver todos los notas'
            ),
            'cantidad' => array(
                'type' => 'number',
                'default' => 5
            ),
            'etiqueta' => array(
                'type' => 'string',
                'default' => '-1'
            ),
            // Agrega más atributos aquí según tus necesidades
        ),
    ));
}
add_action('init', 'registrar_notas_widget_bloque');

function renderizar_notas_widget_bloque($attributes)
{
    // Renderiza el widget usando los atributos proporcionados
    ob_start();
    the_widget('NotasPrensa_Widget', $attributes);
    return ob_get_clean();
}

function encolar_notas_widget_bloque_assets()
{
    wp_enqueue_script(
        'notas-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-notas.js',
        array('wp-blocks', 'wp-element', 'wp-editor')
    );
}
add_action('enqueue_block_editor_assets', 'encolar_notas_widget_bloque_assets');