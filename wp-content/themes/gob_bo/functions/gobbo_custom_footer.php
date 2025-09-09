<?php
function customize_footer($wp_customize)
{
    $wp_customize->add_section(
        'mi_footer_section',
        array(
            'title' => __('Footer', 'mi-tema'),
            'priority' => 30,
        )
    );

    $wp_customize->add_setting('titulo_footer');
    $wp_customize->add_control(
        'titulo_footer',
        array(
            'label' => __('Título de footer.', 'mi-tema'),
            'section' => 'mi_footer_section',
            'type' => 'text',
        )
    );

    // $wp_customize->add_setting('direciones_footer');
    // $wp_customize->add_control('direciones_footer', array(
    //     'label' => __('Direciones.', 'mi-tema'),
    //     'section' => 'mi_footer_section',
    //     'type' => 'text',
    // ));


    $wp_customize->add_setting('telefono_footer');
    $wp_customize->add_control(
        'telefono_footer',
        array(
            'label' => __('Teléfono institucional.', 'mi-tema'),
            'section' => 'mi_footer_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('Linea_gratuita_footer');
    $wp_customize->add_control(
        'Linea_gratuita_footer',
        array(
            'label' => __('Línea gratuita.', 'mi-tema'),
            'section' => 'mi_footer_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('Correo_electronico_footer');
    $wp_customize->add_control(
        'Correo_electronico_footer',
        array(
            'label' => __('Correo electrónico.', 'mi-tema'),
            'section' => 'mi_footer_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting('logo_derecho_footer');
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'logo_derecho_footer',
            array(
                'label' => __('Logo derecho.', 'mi-tema'),
                'section' => 'mi_footer_section',
                'settings' => 'logo_derecho_footer',
            )
        )
    );


    $wp_customize->add_setting('logo_central_footer');
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'logo_central_footer',
            array(
                'label' => __('Logo central.', 'mi-tema'),
                'section' => 'mi_footer_section',
                'settings' => 'logo_central_footer',
            )
        )
    );

    $wp_customize->add_setting('pie_de_pagina_footer');
    $wp_customize->add_control(
        'pie_de_pagina_footer',
        array(
            'label' => __('Pie de pagina.', 'mi-tema'),
            'section' => 'mi_footer_section',
            'type' => 'text',
        )
    );
    $wp_customize->add_setting('termino_condiciones');
    $wp_customize->add_control('termino_condiciones', array(
        'type'    => 'dropdown-pages',
        'section' => 'mi_footer_section',
        'label'   => __('Términos y condiciones'),
    ));

    $wp_customize->add_setting('politicas_privacidad');
    $wp_customize->add_control('politicas_privacidad', array(
        'type'    => 'dropdown-pages',
        'section' => 'mi_footer_section',
        'label'   => __('Políticas de privacidad'),
    ));
    $wp_customize->add_setting('mapa_sitio');
    $wp_customize->add_control('mapa_sitio', array(
        'type'    => 'dropdown-pages',
        'section' => 'mi_footer_section',
        'label'   => __('Mapa de sitio'),
    ));
}

add_action('customize_register', 'customize_footer');
