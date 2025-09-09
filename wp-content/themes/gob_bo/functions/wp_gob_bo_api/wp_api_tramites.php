<?php
// function customize_api_tramites($wp_customize){
//     $wp_customize->add_section(
//         'mi_api_tramites',
//         array(
//             'title' => __('Api tramites', 'mi-tema'),
//             'priority' => 30
//         )
//     );
    
//     $wp_customize->add_setting('api_tramites_option', array(
//         'default' => 'option1',
//         'sanitize_callback' => 'sanitize_text_field',
//     ));

//     $wp_customize->add_control('api_tramites_option', array(
//         'label' => __('Selecciona una opción', 'mi-tema'),
//         'section' => 'mi_api_tramites',
//         'type' => 'radio',
//         'choices' => array(
//             'option1' => __('Definir Api', 'mi-tema'),
//             'option2' => __('Definir localmente', 'mi-tema'),
//         ),
//     ));

//     $wp_customize->add_setting('api_tramites');
//     $wp_customize->add_control(
//         'api_tramites',
//         array(
//             'label' => __('Api de tramites', 'mi-tema'),
//             'section' => 'mi_api_tramites',
//             'type' => 'text',
//             'input_attrs' => array(
//                 'placeholder' => __('https://www.google.com/mi-api', 'mi-tema'),
//             ),
//             'active_callback' => 'opcion_seleccionada'
//         )
//     );
// }

// function opcion_seleccionada($control) {
//     $option_value = $control->manager->get_setting('api_tramites_option')->value();
//     return $option_value === 'option1';
// }


// add_action('customize_register', 'customize_api_tramites');