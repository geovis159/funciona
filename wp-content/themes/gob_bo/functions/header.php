<?php
function custom_header($wp_customize)
{
    $wp_customize->add_section(
        'header',
        array(
            'title' => __('Header', 'mi-tema'),
            'priority' => 30,
        )
    );

    $wp_customize->add_setting('abreviatura_');
    $wp_customize->add_control(
        'abreviatura_',
        array(
            'label' => __('Abreviatura', 'mi-tema'),
            'section' => 'header',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('Entidad_');
    $wp_customize->add_control(
        'Entidad_',
        array(
            'label' => __('Entidad', 'mi-tema'),
            'section' => 'header',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('Descipcion_entidad');
    $wp_customize->add_control(
        'Descipcion_entidad',
        array(
            'label' => __('Descripción entidad', 'mi-tema'),
            'section' => 'header',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('logo_header');
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'logo_header',
            array(
                'label' => __('Logo entidad', 'mi-tema'),
                'section' => 'header',
                'settings' => 'logo_header',
            )
        )
    );

    $wp_customize->add_setting('logo_header_dark');
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'logo_header_dark',
            array(
                'label' => __('Logo entidad Dark (opcional)', 'mi-tema'),
                'section' => 'header',
                'settings' => 'logo_header_dark',
            )
        )
    );

    $wp_customize->add_setting('logo_ministerio');
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'logo_ministerio',
            array(
                'label' => __('Logo Ministerio', 'mi-tema'),
                'section' => 'header',
                'settings' => 'logo_ministerio',
            )
        )
    );


    $wp_customize->add_setting('logo_ministerio_dark');
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'logo_ministerio_dark',
            array(
                'label' => __('Logo Ministerio Dark (Opcional)', 'mi-tema'),
                'section' => 'header',
                'settings' => 'logo_ministerio_dark',
            )
        )
    );
}

add_action('customize_register', 'custom_header');
