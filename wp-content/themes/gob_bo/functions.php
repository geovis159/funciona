<?php


// register a new menu
$wp_megamenu_walker = get_template_directory() . '/components/mega-menu/wp_nav_mega_menu_walker.php';
$wp_megamenu_walker2 = get_template_directory() . '/components/mega-menu/wp_menu_principal_walker.php';
$wp_mapasitio_walker = get_template_directory() . '/components/mega-menu/wp_mapa_sitio_walker.php';


if (file_exists($wp_megamenu_walker)) {
    require_once $wp_megamenu_walker;
    require_once $wp_megamenu_walker2;
    require_once $wp_mapasitio_walker;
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
add_action("wp_enqueue_scripts", "bootstrap_css", 0);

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
get_template_part('functions/form-carrousel');

// Section:funciones tramites
get_template_part('functions/form-tramites');

// Section:funciones servicios
get_template_part('functions/form-servicios');

// Section:funciones memorias
get_template_part('functions/form-memorias');

// Section:funciones pei
get_template_part('functions/form-pei');

// Section:funciones presupuesto institucional
get_template_part('functions/form-presupuesto-institucional');

// // Section: funciones leyes
// get_template_part('functions/form-leyes');

// // Section: funciones decretos 
// get_template_part('functions/form-decretos');

// Section: funciones auditorias 
get_template_part('functions/form-auditoria');

// Section: funciones contratos 
get_template_part('functions/form-contrato');

// Section: funciones convocatorias 
get_template_part('functions/form-convocatoria');

// // Section: funciones enlaces 
// get_template_part('functions/form-enlace');

// Section: funciones datos y estadisticas 
get_template_part('functions/form-datos');

// Section: funciones galeria 
get_template_part('functions/form-galeria');

// Section: funciones Normativa nacional 
get_template_part('functions/form-normativa-nacional');

// Section: funciones Normativa internacional 
get_template_part('functions/form-normativa-internacional');

// Section: funciones escala salarial 
get_template_part('functions/form-escala-salarial');

// Section: funciones organización funcional 
get_template_part('functions/form-organizacion-funcional');

// Section: funciones plan oprativo anual individual
get_template_part('functions/form-poa-individual');

// Section: funciones plan oprativo anual
get_template_part('functions/form-poa');


// Section: funciones plan oprativo anual 
get_template_part('functions/form-perfiles-cargo');


// Section: funciones plan oprativo anual 
get_template_part('functions/form-procedimientos');

// Section: funciones Reglamentos vigentes 
get_template_part('functions/form-normativa-vigente');


// Section: funciones Programas y proyectos de interes 
get_template_part('functions/form-programas-proyectos');

// Configuración de funciones para direcciones panel principal
get_template_part('functions/form-direccion');

// Configuración de funciones para notas de prensa
get_template_part('functions/form-notas-prensa');

// Configuración de funciones para comunicados
get_template_part('functions/form-comunicados');

// Configuración de funciones para enlases de interes
get_template_part('functions/form-enlaces-interes');

// Configuración de funciones redes Sociales
get_template_part('functions/form-redes-sociales');

// // Configuración de funciones cursos.
get_template_part('functions/form-cursos');

// // Configuración de nómida de autoridades.
get_template_part('functions/form-autoridades');

// // Configuración de funciones campañas.
get_template_part('functions/form-campania');

// // Configuración de funciones Documentos.
get_template_part('functions/form-documentos');

// // Configuración de oportunidades de empleo.
get_template_part('functions/form-oportunidades-empleo');

// // Configuración de proveedores.
get_template_part('functions/form-proveedores');

// // Configuración de rendición pública de cuentas.
get_template_part('functions/form-rendicion-cuenta');

// // Configuración de Banco de trabajo de investigación.
get_template_part('functions/form-investigaciones');

// // Configuración de viajes.
get_template_part('functions/form-viajes');

// // Configuración de indicadores.
get_template_part('functions/form-indicadores');

// Configuración de funciones Boletines
get_template_part('functions/form-boletines');

// Configuración de funciones Articulos
get_template_part('functions/form-articulos');

// Configuración de funciones Revistas
get_template_part('functions/form-revistas');

// Configuración de funciones nómina de servidores públicos
get_template_part('functions/form-servidor-publico');


get_template_part('functions/form-herramientas');

// Configuración de funciones para footer
get_template_part('functions/gobbo_custom_footer');

// Configuración de funciones para header
get_template_part('functions/gobbo_custom_header');


/// plantilla categoria

function asignar_plantilla_entrada_personalizada($template)
{
    // Verificar si se está mostrando una entrada individual
    if (is_single()) {
        // Verificar si la entrada pertenece a una categoBolivia a tu sería específica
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


// Adicionando script para color de tema

function color_theme_js()
{
    wp_enqueue_script("color_theme_js", get_stylesheet_directory_uri() . "/assets/js/color_theme.js", array("jquery"), "5.2", true);
}
add_action("wp_enqueue_scripts", "color_theme_js");

// Adicionando script para expandir el buscador en movil

function expandir_search_js()
{
    wp_enqueue_script("expandir_search_js", get_stylesheet_directory_uri() . "/assets/js/expandir_search.js", array("jquery"), "5.2", true);
}
add_action("wp_enqueue_scripts", "expandir_search_js");

// Adicionando script para expandir el buscador en movil

function mega_menu_js()
{
    wp_enqueue_script("mega_menu_js", get_stylesheet_directory_uri() . "/assets/js/mega_menu.js", array("jquery"), "5.2", true);
}
add_action("wp_enqueue_scripts", "mega_menu_js");

// Configuración de menus personalizados
get_template_part('functions/gobbo_menus_personalizados');

// Configuración para quitar configuraciones por defecto del tema
get_template_part('functions/gobbo_custom_remove_options');

// Configuración para quitar configuraciones por defecto del tema
get_template_part('functions/gobbo_custom_theme');

// Configuración para custom comunicados en tema
get_template_part('functions/gobbo_custom_comunicados');


// Función para modificar la consulta principal de búsqueda
// function filtro_busqueda($query)
// {
//     if ($query->is_search) {
//         $post_types = array('page', 'tramite', 'nota_prensa');
//         $query->set('post_type', $post_types);
//     }
//     return $query;
// }
// add_filter('pre_get_posts', 'filtro_busqueda');

// Habilitando widgets para wordpress
add_theme_support('widgets');


$wp_widget_servicios = get_template_directory() . '/widgets/servicios-widget.php';

if (file_exists($wp_widget_servicios)) {
    require_once $wp_widget_servicios;
}
$wp_widget_comunicados = get_template_directory() . '/widgets/comunicados-widget.php';

if (file_exists($wp_widget_comunicados)) {
    require_once $wp_widget_comunicados;
}
$wp_widget_notas_de_prensa = get_template_directory() . '/widgets/notas-de-prensa-widget.php';

if (file_exists($wp_widget_notas_de_prensa)) {
    require_once $wp_widget_notas_de_prensa;
}
$wp_widget_tramites = get_template_directory() . '/widgets/tramites-widget.php';

if (file_exists($wp_widget_tramites)) {
    require_once $wp_widget_tramites;
}

$wp_widget_enlaces_interes = get_template_directory() . '/widgets/enlaces-interes-widget.php';

if (file_exists($wp_widget_enlaces_interes)) {
    require_once $wp_widget_enlaces_interes;
}

$wp_widget_subtitulo = get_template_directory() . '/widgets/subtitulo-widget.php';

if (file_exists($wp_widget_subtitulo)) {
    require_once $wp_widget_subtitulo;
}

$wp_widget_herramientas = get_template_directory() . '/widgets/herramientas-widget.php';

if (file_exists($wp_widget_herramientas)) {
    require_once $wp_widget_herramientas;
}

$wp_widget_documentos = get_template_directory() . '/widgets/documentos-widget.php';

if (file_exists($wp_widget_documentos)) {
    require_once $wp_widget_documentos;
}

$wp_widget_indicadores = get_template_directory() . '/widgets/indicadores-widget.php';

if (file_exists($wp_widget_indicadores)) {
    require_once $wp_widget_indicadores;
}

function registrar_widgets()
{
    register_widget('Comunicados_Widget');
    register_widget('Servicios_Widget');
    register_widget('Tramites_Widget');
    register_widget('NotasPrensa_Widget');
    register_widget('EnlacesDeInteres_Widget');
    register_widget('SubTitulo_Widget');
    register_widget('Herramientas_Widget');
    register_widget('Documentos_Widget');
    register_widget('Indicadores_Widget');
}

add_action('widgets_init', 'registrar_widgets');

function main_widgets_init()
{
    register_sidebar(array(
        'name' => 'Sidebar Página Principal',
        'id' => 'sidebar-1',
        'description' => 'Agrega widgets aquí.',
        'before_widget' => '<div>',
        'after_widget' => '</div>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',

        'show_in_rest' => true,
    ));
}
add_action('widgets_init', 'main_widgets_init');

    // Cargando cnfiguraciones en php de bloques widget 
;

// Configuración para quitar configuraciones por defecto del tema

// Configuración de bloque widget servicios 
get_template_part('bloques/configuracion/bloque-widget-servicios');

// Configuración de bloque widget tramites 
get_template_part('bloques/configuracion/bloque-widget-tramites');

// Configuración de bloque widget enlaces de interes 
get_template_part('bloques/configuracion/bloque-widget-enlaces');

// Configuración de bloque widget notas de prensa 
get_template_part('bloques/configuracion/bloque-widget-notas');


// Configuración de bloque widget documentos
get_template_part('bloques/configuracion/bloque-widget-documentos');


function remover_widgets_por_defecto()
{
    global $wp_registered_sidebars;

    // Recorre todas las barras laterales registradas
    foreach ($wp_registered_sidebars as $sidebar_id => $sidebar) {
        // Elimina los widgets por defecto de cada barra lateral
        unset($GLOBALS['wp_registered_sidebars'][$sidebar_id]['default_widgets']);
    }
}

add_action('widgets_init', 'remover_widgets_por_defecto', 11);



require_once get_template_directory() . '/inc/class-tgm-plugin-activation.php';

add_action('tgmpa_register', 'registrar_plugins_requeridos');

function enqueue_custom_scripts()
{
    // Enqueue Leaflet CSS y JS
    wp_enqueue_style('leaflet-css', 'https://unpkg.com/leaflet/dist/leaflet.css');
    wp_enqueue_script('leaflet-js', 'https://unpkg.com/leaflet/dist/leaflet.js', array(), null, true);
    // Enqueue tu script de mapa
    wp_enqueue_script('map-script', get_template_directory_uri() . '/assets/js/map-script.js', array('leaflet-js'), null, true);
}
add_action('wp_enqueue_scripts', 'enqueue_custom_scripts');
function enqueue_leaflet()
{
    wp_enqueue_style('leaflet-css', 'https://unpkg.com/leaflet/dist/leaflet.css');
    wp_enqueue_script('leaflet-js', 'https://unpkg.com/leaflet/dist/leaflet.js', array(), null, true);
}
add_action('enqueue_block_editor_assets', 'enqueue_leaflet');
add_action('wp_enqueue_scripts', 'enqueue_leaflet');

function registrar_plugins_requeridos()
{

    $plugins = array(
        // Ejemplo de un plugin de WordPress.org

        array(
            'name' => 'Advanced custom fields', // El nombre del plugin.
            'slug' => 'advanced-custom-fields', // El slug del plugin (usualmente el nombre del directorio del plugin).
            'required' => true, // Si el plugin es requerido o recomendado.
        ),
        array(
            'name' => 'WP Crontrol', // El nombre del plugin.
            'slug' => 'wp-crontrol', // El slug del plugin (usualmente el nombre del directorio del plugin).
            'required' => true, // Si el plugin es requerido o recomendado.
        ),

        array(
            'name' => 'Contact form 7', // El nombre del plugin.
            'slug' => 'contact-form-7', // El slug del plugin (usualmente el nombre del directorio del plugin).
            'required' => true, // Si el plugin es requerido o recomendado.
        ),
        array(
            'name' => 'WP Sitemap Page', // El nombre del plugin.
            'slug' => 'wp-sitemap-page', // El slug del plugin (usualmente el nombre del directorio del plugin).
            'required' => false, // Si el plugin es requerido o recomendado.
        ),
        array(
            'name' => 'PublishPress Capabilities', // El nombre del plugin.
            'slug' => 'capability-manager-enhanced', // El slug del plugin (usualmente el nombre del directorio del plugin).
            'required' => false, // Si el plugin es requerido o recomendado.
        ),
        // Ejemplo de un plugin de un repositorio externo
        // array(
        //     'name'         => 'TGM Example Plugin', // El nombre del plugin.
        //     'slug'         => 'tgm-example-plugin', // El slug del plugin (usualmente el nombre del directorio del plugin).
        //     'source'       => get_template_directory() . '/lib/plugins/tgm-example-plugin.zip', // La fuente del plugin.
        //     'required'     => true, // Si el plugin es requerido o recomendado.
        //     'version'      => '', // Versión específica del plugin (dejar vacío para la última versión).
        //     'force_activation'   => true, // Forzar la activación del plugin.
        //     'force_deactivation' => true, // Forzar la desactivación del plugin.
        // ),
    );

    $config = array(
        'id' => 'mi-tema',                 // Úsalo como un identificador único.
        'default_path' => '',                       // Ruta predeterminada para los plugins agrupados.
        'menu' => 'tgmpa-install-plugins',  // Nombre del menú.
        'has_notices' => true,                     // Mostrar notificaciones.
        'dismissable' => true,                     // Hacer la notificación desestimable.
        'dismiss_msg' => '',                       // Mensaje de desestimación.
        'is_automatic' => false,                    // Automáticamente activa los plugins después de la instalación.
        'message' => '',                        // Mensaje de configuración del plugin.
        'strings' => array(
            'page_title' => __('Instalar Plugins Recomendados', 'mi-tema'),
            'menu_title' => __('Instalar Plugins', 'mi-tema'),
            'installing' => __('Instalando Plugin: %s', 'mi-tema'), // %s = nombre del plugin.
            'updating' => __('Actualizando Plugin: %s', 'mi-tema'), // %s = nombre del plugin.
            'oops' => __('¡Algo salió mal con la API del plugin.', 'mi-tema'),
            'notice_can_install_required' => _n_noop(
                'Este tema requiere el siguiente plugin: %1$s.',
                'Este tema requiere los siguientes plugins: %1$s.',
                'mi-tema'
            ), // %1$s = nombre del plugin.
            'notice_can_install_recommended' => _n_noop(
                'Este tema recomienda el siguiente plugin: %1$s.',
                'Este tema recomienda los siguientes plugins: %1$s.',
                'mi-tema'
            ), // %1$s = nombre del plugin.
            'notice_cannot_install' => _n_noop(
                'Lo sentimos, pero no tienes permisos para instalar el plugin %1$s.',
                'Lo sentimos, pero no tienes permisos para instalar los plugins %1$s.',
                'mi-tema'
            ), // %1$s = nombre del plugin.
            'notice_can_activate_required' => _n_noop(
                'El siguiente plugin requerido está actualmente inactivo: %1$s.',
                'Los siguientes plugins requeridos están actualmente inactivos: %1$s.',
                'mi-tema'
            ), // %1$s = nombre del plugin.
            'notice_can_activate_recommended' => _n_noop(
                'El siguiente plugin recomendado está actualmente inactivo: %1$s.',
                'Los siguientes plugins recomendados están actualmente inactivos: %1$s.',
                'mi-tema'
            ), // %1$s = nombre del plugin.
            'notice_cannot_activate' => _n_noop(
                'Lo sentimos, pero no tienes permisos para activar el plugin %1$s.',
                'Lo sentimos, pero no tienes permisos para activar los plugins %1$s.',
                'mi-tema'
            ), // %1$s = nombre del plugin.
            'notice_ask_to_update' => _n_noop(
                'El siguiente plugin necesita ser actualizado a la última versión para asegurar la máxima compatibilidad con este tema: %1$s.',
                'Los siguientes plugins necesitan ser actualizados a la última versión para asegurar la máxima compatibilidad con este tema: %1$s.',
                'mi-tema'
            ), // %1$s = nombre del plugin.
            'notice_cannot_update' => _n_noop(
                'Lo sentimos, pero no tienes permisos para actualizar el plugin %1$s.',
                'Lo sentimos, pero no tienes permisos para actualizar los plugins %1$s.',
                'mi-tema'
            ), // %1$s = nombre del plugin.
            'install_link' => _n_noop(
                'Comienza la instalación del plugin',
                'Comienza la instalación de los plugins',
                'mi-tema'
            ),
            'activate_link' => _n_noop(
                'Comienza la activación del plugin',
                'Comienza la activación de los plugins',
                'mi-tema'
            ),
            'return' => __('Regresar al Instalador de Plugins', 'mi-tema'),
            'plugin_activated' => __('Plugin activado con éxito.', 'mi-tema'),
            'activated_successfully' => __('El siguiente plugin ha sido activado con éxito:', 'mi-tema'),
            'plugin_already_active' => __('No se tomó ninguna acción, el plugin %1$s ya estaba activo.', 'mi-tema'),  // %1$s = nombre del plugin.
            'plugin_needs_higher_version' => __('El plugin no se ha activado. Una versión más reciente de %s es necesaria.', 'mi-tema'),  // %1$s = nombre del plugin.
            'complete' => __('Todos los plugins han sido instalados y activados con éxito. %1$s', 'mi-tema'),  // %1$s = enlace de vuelta.
            'contact_admin' => __('Por favor, contacta al administrador de este sitio para más ayuda.', 'mi-tema'),
            'nag_type' => 'notice-warning', // Tipo de mensaje: 'notice-error', 'notice-warning', 'notice-info', 'notice-success'.
        ),
    );

    tgmpa($plugins, $config);
}

function enqueue_custom_block_assets()
{
    wp_enqueue_script(
        'card-servicios-block-script',
        get_template_directory_uri() . '/bloques/card-servicios.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-servicios.js')
    );
    wp_enqueue_script(
        'card-nota-block-script',
        get_template_directory_uri() . '/bloques/card-nota.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-nota.js')
    );
    wp_enqueue_script(
        'card-enlace-block-script',
        get_template_directory_uri() . '/bloques/card-enlace.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-enlace.js')
    );
    //card-rectangular-tipo-a
    wp_enqueue_script(
        'card-rectangular-a-block-script',
        get_template_directory_uri() . '/bloques/card-rectangular-a.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-rectangular-a.js')
    );
    //card-rectangular-tipo-b   
    wp_enqueue_script(
        'card-rectangular-b-block-script',
        get_template_directory_uri() . '/bloques/card-rectangular-b.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-rectangular-b.js')
    );
    //card simple
    wp_enqueue_script(
        'card-simple-block-script',
        get_template_directory_uri() . '/bloques/card-simple.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-simple.js')
    );
    // card con imagen
    wp_enqueue_script(
        'card-imagen-block-script',
        get_template_directory_uri() . '/bloques/card-imagen.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-imagen.js')
    );
    //card de informacion
    wp_enqueue_script(
        'card-informacion-block-script',
        get_template_directory_uri() . '/bloques/card-informacion.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-informacion.js')
    );

    //card alargado tipo a
    wp_enqueue_script(
        'card-alargado-tipo-a-block-script',
        get_template_directory_uri() . '/bloques/card-alargado-tipo-a.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-alargado-tipo-a.js')
    );

    //card alargado tipo d
    wp_enqueue_script(
        'card-alargado-tipo-d-block-script',
        get_template_directory_uri() . '/bloques/card-alargado-tipo-d.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-alargado-tipo-d.js')
    );

    //card alargado tipo b
    wp_enqueue_script(
        'card-alargado-b-block-script',
        get_template_directory_uri() . '/bloques/card-alargado-b.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-alargado-b.js')
    );

    //card alargado tipo c
    wp_enqueue_script(
        'card-alargado-tipo-c-block-script',
        get_template_directory_uri() . '/bloques/card-alargado-tipo-c.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-alargado-tipo-c.js')
    );

    // wp_enqueue_script(
    //     'card-otro-block-script',
    //     get_template_directory_uri() . '/bloques/card-otro.js',
    //     array('wp-blocks', 'wp-element', 'wp-editor'),
    //     filemtime(get_template_directory() . '/bloques/card-otro.js')
    // );

    wp_enqueue_script(
        'card-tramites-block-script',
        get_template_directory_uri() . '/bloques/card-tramites.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-tramites.js')
    );

    wp_enqueue_script(
        'card-informacion-inversa-block-script',
        get_template_directory_uri() . '/bloques/card-informacion-inversa.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/bloques/card-informacion-inversa.js')
    );

    // Encolar los estilos del editor
    wp_enqueue_style(
        'custom-blocks-editor-css',
        get_template_directory_uri() . '/bloques/editor-styles.css',
        array('wp-edit-blocks'),
        filemtime(get_template_directory() . '/bloques/editor-styles.css')
    );

    wp_enqueue_style(
        'boostrap-blocks-editor-css',
        get_template_directory_uri() . '/assets/css/bootstrap.min.css',
        array('wp-edit-blocks'),
        filemtime(get_template_directory() . '/assets/css/bootstrap.min.css')
    );
}
add_action('enqueue_block_editor_assets', 'enqueue_custom_block_assets');
