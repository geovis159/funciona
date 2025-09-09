<?php

/**
 * Function: Personalización de opciones de menu a quitar
 */

function remove_options_customizer($wp_customize)
{
    $wp_customize->remove_section('colors');
    // $wp_customize->remove_section('header_image');
    $wp_customize->remove_section('background_image');
    $wp_customize->remove_section('custom_css');
    $wp_customize->remove_section('static_front_page');
}
add_action("customize_register", "remove_options_customizer");
