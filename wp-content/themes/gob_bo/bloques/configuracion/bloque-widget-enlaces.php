<?php 
function registrar_enlaces_widget_bloque()
{
    wp_register_script(
        'enlaces-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-enlaces.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/widget-enlaces.js')
    );
    $terms = get_terms(array(
        'taxonomy' => 'tipo_enlace',
        'hide_empty' => false,
    ));
    $opciones_select = array();

    foreach ($terms as $term_option) {
        array_push($opciones_select, array('value' => $term_option->term_id, 'label' => $term_option->name));
    }

    wp_localize_script(
        'enlaces-widget-bloque',
        'miBloqueOpciones',
        array(
            'opciones' => $opciones_select,
        )
    );

    register_block_type('widget-enlaces/enlaces-widget-bloque', array(
        'editor_script' => 'enlaces-widget-bloque',
        'render_callback' => 'renderizar_enlaces_widget_bloque',
        'attributes' => array(
            'titulo' => array(
                'type' => 'string',
                'default' => 'Enlaces de interes'
            ),
            'mensaje_boton' => array(
                'type' => 'string',
                'default' => 'Ver todos los enlaces'
            ),
            // 'cantidad' => array(
            //     'type' => 'number',
            //     'default' => 5
            // ),
            'etiqueta' => array(
                'type' => 'string',
                'default' => '-1'
            ),
            // Agrega más atributos aquí según tus necesidades
        ),
    ));
}
add_action('init', 'registrar_enlaces_widget_bloque');

function renderizar_enlaces_widget_bloque($attributes)
{
    // Renderiza el widget usando los atributos proporcionados
    ob_start();
    the_widget('EnlacesDeInteres_Widget', $attributes);
    return ob_get_clean();
}

function encolar_enlaces_widget_bloque_assets()
{
    wp_enqueue_script(
        'enlaces-widget-bloque',
        get_template_directory_uri() . '/bloques/widget-enlaces.js',
        array('wp-blocks', 'wp-element', 'wp-editor')
    );
}
add_action('enqueue_block_editor_assets', 'encolar_enlaces_widget_bloque_assets');