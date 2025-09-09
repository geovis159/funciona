<?php 
function registrar_servicios_widget_bloque()
{
    wp_register_script(
        'servicios-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-servicios.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/widget-servicios.js')
    );
    $terms = get_terms(array(
        'taxonomy' => 'tipo_servicio',
        'hide_empty' => false,
    ));
    $opciones_select = array();

    foreach ($terms as $term_option) {
        array_push($opciones_select, array('value' => $term_option->term_id, 'label' => $term_option->name));
    }

    wp_localize_script(
        'servicios-widget-bloque',
        'miBloqueOpciones',
        array(
            'opciones' => $opciones_select,
        )
    );

    register_block_type('widget-servicios/servicios-widget-bloque', array(
        'editor_script' => 'servicios-widget-bloque',
        'render_callback' => 'renderizar_servicios_widget_bloque',
        'attributes' => array(
            'titulo' => array(
                'type' => 'string',
                'default' => 'Servicios'
            ),
            'mensaje_boton' => array(
                'type' => 'string',
                'default' => 'Ver todos los servicios'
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
add_action('init', 'registrar_servicios_widget_bloque');

function renderizar_servicios_widget_bloque($attributes)
{
    // Renderiza el widget usando los atributos proporcionados
    ob_start();
    the_widget('Servicios_Widget', $attributes);
    return ob_get_clean();
}

function encolar_servicios_widget_bloque_assets()
{
    wp_enqueue_script(
        'servicios-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-servicios.js',
        array('wp-blocks', 'wp-element', 'wp-editor')
    );
}
add_action('enqueue_block_editor_assets', 'encolar_servicios_widget_bloque_assets');