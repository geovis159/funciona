<?php
function customize_comunicados($wp_customize)
{
    $wp_customize->add_section(
        'comunicados',
        array(
            'title' => __('Modal de bienvenida', 'mi-tema'),
            'priority' => 30,
        )
    );


    $wp_customize->add_setting('modal_comunicados', array(
        'default'   => false, // Valor por defecto (false = desmarcado)
        'transport' => 'refresh',
        'sanitize_callback' => 'wp_validate_boolean', // Sanitización de booleano
    ));

    // Agregar el control para el checkbox
    $wp_customize->add_control('modal_comunicados', array(
        'label'    => __('Activar modal de comunicados', 'mi-tema'), // Etiqueta del checkbox
        'section'  => 'comunicados', // Sección del Customizer (puedes cambiarlo)
        'settings' => 'modal_comunicados',
        'type'     => 'checkbox',
    ));
}

add_action('customize_register', 'customize_comunicados');
