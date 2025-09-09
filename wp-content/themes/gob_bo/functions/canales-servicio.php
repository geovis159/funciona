<?php
function customize_bolivia_servicio($wp_customize)
{
    $wp_customize->add_section(
        'canales_servicio',
        array(
            'title' => __('Bolivia a tu servicio', 'mi-tema'),
            'priority' => 30,
        )
    );

    $wp_customize->add_setting('telefono_');
    $wp_customize->add_control(
        'telefono_',
        array(
            'label' => __('Teléfono.', 'mi-tema'),
            'section' => 'canales_servicio',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('Linea_gratuita');
    $wp_customize->add_control(
        'Linea_gratuita',
        array(
            'label' => __('Línea gratuita.', 'mi-tema'),
            'section' => 'canales_servicio',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('Correo_electronico');
    $wp_customize->add_control(
        'Correo_electronico',
        array(
            'label' => __('Correo electrónico.', 'mi-tema'),
            'section' => 'canales_servicio',
            'type' => 'text',
        )
    );

}

add_action('customize_register', 'customize_bolivia_servicio');
?>