<?php
function direcciones_dos($wp_customize)
{
    $wp_customize->add_section(
        'direccion-section-2',
        array(
            'title' => __('Direcciones 2', 'mi-tema-1'),
            'priority' => 100
        )
    );

    $wp_customize->add_setting('nombre_oficina_2');
    $wp_customize->add_control(
        'nombre_oficina_2',
        array(
            'label' => __('Nombre oficina/sucursal ', 'mi-tema'),
            'section' => 'direccion-section-2',
            'type' => 'text',
        )
    );
}
add_action('customize_register', 'direcciones-dos');


?>