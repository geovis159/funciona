<?php 
function registrar_documentos_widget_bloque()
{
    wp_register_script(
        'documentos-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-documentos.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/widget-documentos.js')
    );
    $terms = get_terms(array(
        'taxonomy' => 'tipo_documento',
        'hide_empty' => false,
    ));
    $opciones_select = array();

    foreach ($terms as $term_option) {
        array_push($opciones_select, array('value' => $term_option->term_id, 'label' => $term_option->name));
    }

    wp_localize_script(
        'documentos-widget-bloque',
        'miBloqueOpciones',
        array(
            'opciones' => $opciones_select,
        )
    );

    register_block_type('widget-documentos/documentos-widget-bloque', array(
        'editor_script' => 'documentos-widget-bloque',
        'render_callback' => 'renderizar_documentos_widget_bloque',
        'attributes' => array(
            'titulo' => array(
                'type' => 'string',
                'default' => 'Documentos'
            ),
            'mensaje_boton' => array(
                'type' => 'string',
                'default' => 'Ver todos los documentos'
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
add_action('init', 'registrar_documentos_widget_bloque');

function renderizar_documentos_widget_bloque($attributes)
{
    // Renderiza el widget usando los atributos proporcionados
    ob_start();
    the_widget('Documentos_Widget', $attributes);
    return ob_get_clean();
}

function encolar_documentos_widget_bloque_assets()
{
    wp_enqueue_script(
        'documentos-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-documentos.js',
        array('wp-blocks', 'wp-element', 'wp-editor')
    );
}
add_action('enqueue_block_editor_assets', 'encolar_documentos_widget_bloque_assets');