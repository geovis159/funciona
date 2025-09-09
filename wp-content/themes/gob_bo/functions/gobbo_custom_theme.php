<?php

/**
 * Function: Se define colores de personalización de tema
 */

function custom_theme_customizer_color_scheme_settings($wp_customize)
{

    // CONTROLES TEMA CLARO
    // Add Color Scheme section.
    $wp_customize->add_section(
        'custom_theme_color_scheme',
        array(
            'title' => __('Colores de Tema', 'custom_theme'),
            'priority' => 20,
        )
    );

    $wp_customize->add_setting(
        'text_color',
        array(
            'default' => '#424740',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Text Color control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'text_color',
            array(
                'label' => __('TEMA CLARO', 'custom_theme'),
                'description' => esc_html__('Main'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'text_color',
            )
        )
    );

    // Add Link Color setting.
    $wp_customize->add_setting(
        'link_color',
        array(
            'default' => '#252F21',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Link Color control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'link_color',
            array(
                'label' => __('', 'custom_theme'),
                'description' => esc_html__('Dark'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'link_color',
            )
        )
    );
    // Add Light-Light setting.
    $wp_customize->add_setting(
        'claro_primary_light',
        array(
            'default' => '#5C6359',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Light-Light control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'claro_primary_light',
            array(
                'label' => __('', 'custom_theme'),
                'description' => esc_html__('Light'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'claro_primary_light',
            )
        )
    );

    // Add Light-Contrast setting.
    $wp_customize->add_setting(
        'claro_primary_contrast',
        array(
            'default' => '#D8E9D2',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Light-Contrast control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'claro_primary_contrast',
            array(
                'label' => __('', 'custom_theme'),
                'description' => esc_html__('Contrast'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'claro_primary_contrast',
            )
        )
    );

    // Add Light-NavBG setting.
    $wp_customize->add_setting(
        'claro_primary_navbg',
        array(
            'default' => '#F0F1EE',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Light-NavBG control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'claro_primary_navbg',
            array(
                'label' => __('', 'custom_theme'),
                'description' => esc_html__('Nav Background'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'claro_primary_navbg',
            )
        )
    );

    // Add Light-NavBGHighlighted setting.
    $wp_customize->add_setting(
        'claro_primary_navbghighlighted',
        array(
            'default' => '#E2E5DC',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Light-NavBGHighlighted control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'claro_primary_navbghighlighted',
            array(
                'label' => __('', 'custom_theme'),
                'description' => esc_html__('Nav Background Highlighted'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'claro_primary_navbghighlighted',
            )
        )
    );


    // CONTROLES TEMA OSCURO
    // Add Color Scheme section.

    $wp_customize->add_setting(
        'oscuro_primary_main',
        array(
            'default' => '#5C6359',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Text Color control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'oscuro_primary_main',
            array(
                'label' => __('TEMA OSCURO', 'custom_theme'),
                'description' => esc_html__('Main'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'oscuro_primary_main',
            )
        )
    );

    // Add Link Color setting.
    $wp_customize->add_setting(
        'oscuro_primary_dark',
        array(
            'default' => '#313530',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Link Color control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'oscuro_primary_dark',
            array(
                'label' => __('', 'custom_theme'),
                'description' => esc_html__('Dark'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'oscuro_primary_dark',
            )
        )
    );
    // Add Light-Light setting.
    $wp_customize->add_setting(
        'oscuro_primary_light',
        array(
            'default' => '#889283',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Light-Light control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'oscuro_primary_light',
            array(
                'label' => __('', 'custom_theme'),
                'description' => esc_html__('Light'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'oscuro_primary_light',
            )
        )
    );

    // Add Light-Contrast setting.
    $wp_customize->add_setting(
        'oscuro_primary_contrast',
        array(
            'default' => '#1E201D',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    // Add Light-Contrast control.
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'oscuro_primary_contrast',
            array(
                'label' => __('', 'custom_theme'),
                'description' => esc_html__('Contrast'),
                'section' => 'custom_theme_color_scheme',
                'settings' => 'oscuro_primary_contrast',
            )
        )
    );
}
add_action('customize_register', 'custom_theme_customizer_color_scheme_settings');

/**
 * Function: Personalización css de tema
 */

function custom_theme_customizer_css()
{
    $color_primario = get_theme_mod('text_color', '#194703');
    $color_secundario = get_theme_mod('link_color', '#0E2F02');

    $claro_primary_main = get_theme_mod('text_color', '#424740');
    $claro_primary_dark = get_theme_mod('link_color', '#252F21');
    $claro_primary_light = get_theme_mod('claro_primary_light', '#5C6359');
    $claro_primary_contrast = get_theme_mod('claro_primary_contrast', '#D8E9D2');

    $claro_primary_navbg = get_theme_mod('claro_primary_navbg', '#F0F1EE');
    $claro_primary_navbghighlighted = get_theme_mod('claro_primary_navbghighlighted', '#E2E5DC');

    $oscuro_primary_main = get_theme_mod('oscuro_primary_main', '#5C6359');
    $oscuro_primary_dark = get_theme_mod('oscuro_primary_dark', '#313530');
    $oscuro_primary_light = get_theme_mod('oscuro_primary_light', '#889283');
    $oscuro_primary_contrast = get_theme_mod('oscuro_primary_contrast', '#1E201D');


    $color_primario = $color_primario !== '#ffffff' ? $color_primario : '#ced4da';
    $color_secundario = $color_secundario !== '#ffffff' ? $color_secundario : '#ced4da';
    $bandera = $color_primario === '#ced4da' ? 'predefinido' : '';
?>
    <style type="text/css">
        :root {
            --primary-main: <?= $claro_primary_main; ?>;
            --primary-dark: <?= $claro_primary_dark; ?>;
            --primary-light: <?= $claro_primary_light; ?>;
            --primary-contrast: <?= $claro_primary_contrast; ?>;
            --primary-navbg: <?= $claro_primary_navbg; ?>;
            --primary-navbghigh: <?= $claro_primary_navbghighlighted; ?>;

            --background-default: #ffffff;
            --background-paper: #F8F9FA;

            --texto-default: #343A40;
        }

        [data-theme="dark"] {
            --primary-main: <?= $oscuro_primary_main; ?>;
            --primary-dark: <?= $oscuro_primary_dark; ?>;
            --primary-light: <?= $oscuro_primary_light; ?>;
            --primary-contrast: <?= $oscuro_primary_contrast; ?>;

            --background-default: #292A2D;
            --background-paper: #222124;

            --texto-default: #E9ECEF;
        }
    </style>
<?php
}
add_action('wp_head', 'custom_theme_customizer_css');
add_action('admin_head', 'custom_theme_customizer_css');
