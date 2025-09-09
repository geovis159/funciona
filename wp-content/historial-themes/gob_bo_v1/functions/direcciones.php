<?php
function direcciones($wp_customize)
{
    $wp_customize->add_section(
        'direccion-section',
        array(
            'title' => __('Direcciones', 'mi-tema'),
            'priority' => 29
        )
    );

    $wp_customize->add_setting('nombre_oficina');
    $wp_customize->add_control(
        'nombre_oficina',
        array(
            'label' => __('Nombre oficina/sucursal ', 'mi-tema'),
            'section' => 'direccion-section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('departamento');
    $wp_customize->add_control(
        'departamento',
        array(
            'label' => __('Departamento ', 'mi-tema'),
            'section' => 'direccion-section',
            'type' => 'text',
        )
    );
    $wp_customize->add_setting('direccion');
    $wp_customize->add_control(
        'direccion',
        array(
            'label' => __('Dirección ', 'mi-tema'),
            'section' => 'direccion-section',
            'type' => 'text',
        )
    );
    $wp_customize->add_setting('telefono');
    $wp_customize->add_control(
        'telefono',
        array(
            'label' => __('Teléfono ', 'mi-tema'),
            'section' => 'direccion-section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('latitud');
    $wp_customize->add_control(
        'latitud',
        array(
            'label' => __('Latitud ', 'mi-tema'),
            'section' => 'direccion-section',
            'type' => 'number',
        )
    );
    $wp_customize->add_setting('longitud');
    $wp_customize->add_control(
        'longitud',
        array(
            'label' => __('Longitud ', 'mi-tema'),
            'section' => 'direccion-section',
            'type' => 'number',
        )
    );
}
add_action('customize_register', 'direcciones');


?>