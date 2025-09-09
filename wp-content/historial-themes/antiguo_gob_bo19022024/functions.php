<?php


$wp_megamenu_walker = get_template_directory() . '/components/mega-menu/wp_nav_mega_menu_walker.php';

if (file_exists($wp_megamenu_walker)) {
    require_once $wp_megamenu_walker;
    register_nav_menu('main-menu', 'Main menu');
}
// register a new menu



add_action("wp_enqueue_scripts", "add_assets");


function add_assets()
{
    wp_enqueue_style("gob_bo_style", get_stylesheet_uri() . "", array(), ""); // add style
    //wp_enqueue_script("gob_bo_script", get_template_directory_uri() ."/assets/js/script.js", array(),"");
}

// Adicionando bootstrap

function bootstrap_css()
{
    wp_enqueue_style("bootstrap_css", get_stylesheet_directory_uri() . "/assets/css/bootstrap.min.css", array(), "5.2");
}
add_action("wp_enqueue_scripts", "bootstrap_css");

// // incluir Bootstrap JS

function bootstrap_js()
{
    wp_enqueue_script("bootstrap_js", get_stylesheet_directory_uri() . "/assets/js/bootstrap.bundle.min.js", array("jquery"), "5.2", true);
}
add_action("wp_enqueue_scripts", "bootstrap_js");



//fondo de pantalla
function mi_tema_setup()
{
    add_theme_support('custom-background');
}
add_action('after_setup_theme', 'mi_tema_setup');

//imagenes
function mi_tema_registrar_imagenes()
{
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'mi_tema_registrar_imagenes');

//funciones carrousel de imagenes
get_template_part('customize_functions/carrousel');
// Section: carrusel de imagenes

// Section:funciones tramites
get_template_part('customize_functions/tramites');
// Section:funciones tramites

// Section:funciones servicios
get_template_part('customize_functions/servicios');
// Section:funciones servicios

// Section:funciones memorias
get_template_part('customize_functions/memorias');
// Section:funciones memoris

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
}
add_action('customize_register', 'customize_footer');
// Configuración de funciones para direcciones
get_template_part('functions/direcciones');


$wp_megamenu_personalizar = plugin_dir_path(__FILE__) . '/components/mega-menu/wp_nav_mega_menu_personalizacion.php';
if (file_exists($wp_megamenu_personalizar)) {
    require_once $wp_megamenu_personalizar;
    WP_Nav_Menu_Custom_Fields::init();
}


/**
 *  INICIO - Seccion customize Page: Leyes
 */
$wgobbo_leyes_acf = get_template_directory() . '/functions/leyes/wgobbo_leyes_acf.php';

if (file_exists($wgobbo_leyes_acf)) {
    require_once $wgobbo_leyes_acf;
    add_action('acf/include_fields', 'wgobbo_leyes_acf');
}

$wggob_leyes = get_template_directory() . '/functions/leyes/wgobbo_leyes.php';

if (file_exists($wggob_leyes)) {
    require_once $wggob_leyes;
    add_action('init', 'wggob_leyes');
}
/**
 *  FIN - Seccion customize Page: Leyes
 */


/**
 *  INICIO - Seccion customize Page: Decretos
 */
$wgobbo_decretos_acf = get_template_directory() . '/functions/decretos/wgobbo_decretos_acf.php';

if (file_exists($wgobbo_decretos_acf)) {
    require_once $wgobbo_decretos_acf;
    add_action('acf/include_fields', 'wgobbo_decretos_acf');
}

$wggob_decretos = get_template_directory() . '/functions/decretos/wgobbo_decretos.php';

if (file_exists($wggob_decretos)) {
    require_once $wggob_decretos;
    add_action('init', 'wggob_decretos');
}

/**
 *  FIN - Seccion customize Page: Decretos
 */





/**
 *  INICIO - Seccion customize Page: Misión, Vision y valores
 */

$include_fields_mision_vision = get_template_directory() . '/functions/mision_vision/wgobbo_mision_vision_acf.php';

if (file_exists($include_fields_mision_vision)) {
    require_once $include_fields_mision_vision;
    add_action('acf/include_fields', 'include_fields_mision_vision');
}

$wp_megamenu_walker = get_template_directory() . '/functions/mision_vision/wgobbo_mision_vision.php';

if (file_exists($wp_megamenu_walker)) {
    require_once $wp_megamenu_walker;
    add_action('init', 'wgobbo_mision_vision');
}

/**
 *  FIN - Seccion customize Page: Misión, Vision y valores
 */

// Configuración de funciones para notas de prensa
get_template_part('functions/form-notas-prensa');



/// plantilla categoria

function asignar_plantilla_entrada_personalizada($template)
{
    // Verificar si se está mostrando una entrada individual
    if (is_single()) {
        // Verificar si la entrada pertenece a una categoría específica
        $categories = get_the_category();
        foreach ($categories as $category) {
            error_log('Error santos....... ' . $category->slug);
            if ($category->slug == 'oficina-300') {
                // Cargar la plantilla personalizada para esta entrada
                $template = get_template_directory() . '/template/direcciones.php';
                break;
            }
        }
    }
    return $template;
}
add_filter('single_template', 'asignar_plantilla_entrada_personalizada');



/// ================ ACF 

// add_action('acf/include_fields', function () {
// 	if (!function_exists('acf_add_local_field_group')) {
// 		return;
// 	}

// 	acf_add_local_field_group(array(
// 		'key' => 'group_65c69f233323c',
// 		'title' => 'Form_direccion',
// 		'fields' => array(
// 			array(
// 				'key' => 'field_65c69f237910c',
// 				'label' => 'Nombre oficina',
// 				'name' => 'nombre_oficina',
// 				'aria-label' => '',
// 				'type' => 'text',
// 				'instructions' => '',
// 				'required' => 0,
// 				'conditional_logic' => 0,
// 				'wrapper' => array(
// 					'width' => '',
// 					'class' => '',
// 					'id' => '',
// 				),
// 				'default_value' => '',
// 				'maxlength' => '',
// 				'placeholder' => '',
// 				'prepend' => '',
// 				'append' => '',
// 			),
// 			array(
// 				'key' => 'field_65c69f5258ba5',
// 				'label' => 'Dirección',
// 				'name' => 'direccion',
// 				'aria-label' => '',
// 				'type' => 'text',
// 				'instructions' => '',
// 				'required' => 0,
// 				'conditional_logic' => 0,
// 				'wrapper' => array(
// 					'width' => '',
// 					'class' => '',
// 					'id' => '',
// 				),
// 				'default_value' => '',
// 				'maxlength' => '',
// 				'placeholder' => '',
// 				'prepend' => '',
// 				'append' => '',
// 			),
// 			array(
// 				'key' => 'field_65c69f6425c3d',
// 				'label' => 'Nro de domicilio',
// 				'name' => 'nro_de_docmicio',
// 				'aria-label' => '',
// 				'type' => 'text',
// 				'instructions' => '',
// 				'required' => 0,
// 				'conditional_logic' => 0,
// 				'wrapper' => array(
// 					'width' => '',
// 					'class' => '',
// 					'id' => '',
// 				),
// 				'default_value' => '',
// 				'maxlength' => '',
// 				'placeholder' => '',
// 				'prepend' => '',
// 				'append' => '',
// 			),
// 			array(
// 				'key' => 'field_65c69f8b25c3e',
// 				'label' => 'zona',
// 				'name' => 'zona',
// 				'aria-label' => '',
// 				'type' => 'text',
// 				'instructions' => '',
// 				'required' => 0,
// 				'conditional_logic' => 0,
// 				'wrapper' => array(
// 					'width' => '',
// 					'class' => '',
// 					'id' => '',
// 				),
// 				'default_value' => '',
// 				'maxlength' => '',
// 				'placeholder' => '',
// 				'prepend' => '',
// 				'append' => '',
// 			),
// 		),
// 		'location' => array(
// 			array(
// 				array(
// 					'param' => 'post_type',
// 					'operator' => '==',
// 					'value' => 'direccion-v2',
// 				),
// 			),
// 		),
// 		'menu_order' => 0,
// 		'position' => 'normal',
// 		'style' => 'default',
// 		'label_placement' => 'top',
// 		'instruction_placement' => 'label',
// 		'hide_on_screen' => '',
// 		'active' => true,
// 		'description' => '',
// 		'show_in_rest' => 0,
// 	));
// });

// add_action('init', function () {
// 	register_post_type('direccion-v2', array(
// 		'labels' => array(
// 			'name' => 'Direcciones_v2',
// 			'singular_name' => 'direccion v2',
// 			'menu_name' => 'Direcciones_v2',
// 			'all_items' => 'Todos Direcciones_v2',
// 			'edit_item' => 'Editar direccion_v2',
// 			'view_item' => 'Ver direccion_v2',
// 			'view_items' => 'Ver Direcciones_v2',
// 			'add_new_item' => 'Añadir nuevo direccion_v2',
// 			'add_new' => 'Añadir nuevo direccion_v2',
// 			'new_item' => 'Nuevo direccion_v2',
// 			'parent_item_colon' => 'direccion_v2 superior:',
// 			'search_items' => 'Buscar Direcciones_v2',
// 			'not_found' => 'No se han encontrado direcciones_v2',
// 			'not_found_in_trash' => 'No hay direcciones_v2 en la papelera',
// 			'archives' => 'Archivo de direccion_v2',
// 			'attributes' => 'Atributos de direccion_v2',
// 			'insert_into_item' => 'Insertar en direccion_v2',
// 			'uploaded_to_this_item' => 'Subido a este direccion_v2',
// 			'filter_items_list' => 'Filtrar lista de direcciones_v2',
// 			'filter_by_date' => 'Filtrar direcciones_v2 por fecha',
// 			'items_list_navigation' => 'Navegación por la lista de Direcciones_v2',
// 			'items_list' => 'Lista de Direcciones_v2',
// 			'item_published' => 'direccion_v2 publicado.',
// 			'item_published_privately' => 'direccion_v2 publicado de forma privada.',
// 			'item_reverted_to_draft' => 'direccion_v2 devuelto a borrador.',
// 			'item_scheduled' => 'direccion_v2 programados.',
// 			'item_updated' => 'direccion_v2 actualizado.',
// 			'item_link' => 'Enlace a direccion_v2',
// 			'item_link_description' => 'Un enlace a un direccion_v2.',
// 		),
// 		'public' => true,
// 		'show_in_rest' => true,
// 		'supports' => array(
// 			0 => 'title',
// 			// 1 => 'editor',
// 			2 => 'thumbnail',
// 		),
// 		'delete_with_user' => false,
// 	));
// });
