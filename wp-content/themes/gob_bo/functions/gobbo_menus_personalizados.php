<?php
add_action('admin_menu', 'menu_normativas');
function menu_normativas()
{
    add_menu_page(
        'Menú de Normativas', // Titulo de Pagina
        'Normativas', // Titulo de menù
        'manage_options', // Permisos
        'normativas', // Slug
        '',
        'dashicons-media-document' //icono
    ); //
    // add_submenu_page(
    //     'normativas', //Slug Padre
    //     'Leyes', // Titulo de Pagina
    //     'Leyes', // Titulo de menù
    //     'manage_options', // Permisos
    //     'edit.php?post_type=ley' //Slug
    // );
    // add_submenu_page(
    //     'normativas', //Slug Padre
    //     'Decretos', // Titulo de Pagina
    //     'Decretos', // Titulo de menù
    //     'manage_options', // Permisos
    //     'edit.php?post_type=decreto' //Slug
    // );

    add_submenu_page(
        'normativas', //Slug Padre
        'Auditorias', // Titulo de Pagina
        'Auditorias', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=auditoria' //Slug
    );

    add_submenu_page(
        'normativas', //Slug Padre
        'Contratos', // Titulo de Pagina
        'Contratos', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=contrato' //Slug
    );
    add_submenu_page(
        'normativas', //Slug Padre
        'Normativa Nacional', // Titulo de Pagina
        'Normativa Nacional', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=normativa' //Slug
    );
    add_submenu_page(
        'normativas', //Slug Padre
        'Reglamentos Vigentes', // Titulo de Pagina
        'Reglamentos Vigentes', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=normativa-inter' //Slug
    );

    add_submenu_page(
        'normativas', //Slug Padre
        'Normativa Internacional', // Titulo de Pagina
        'Normativa Internacional', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=n-internacional' //Slug
    );

    add_submenu_page(
        'normativas', //Slug Padre
        'Proveedores', // Titulo de Pagina
        'Proveedores', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=proveedor' //Slug
    );

    add_submenu_page(
        'normativas', //Slug Padre
        'Rendición pública de cuentas', // Titulo de Pagina
        'Rendición pública de cuentas', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=rendicion_cuenta' //Slug
    );


    add_submenu_page(
        'normativas', //Slug Padre
        'Informe de Viaje al Exterior', // Titulo de Pagina
        'Informe de Viaje al Exterior', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=viaje' //Slug
    );



    remove_submenu_page('normativas', 'normativas');
}

add_action('admin_menu', 'menu_entidad');
function menu_entidad()
{
    add_menu_page(
        'Menú de Entidad', // Titulo de Pagina
        'Entidad', // Titulo de menù
        'manage_options', // Permisos
        'entidad_menu', // Slug
        '',
        'dashicons-building' //icono 

    ); //
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Servicios', // Titulo de Pagina
        'Servicios', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=servicio' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Tramites', // Titulo de Pagina
        'Tramites', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=tramite' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Memorias', // Titulo de Pagina
        'Memorias', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=memoria' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Plan estratégico institucional', // Titulo de Pagina
        'Plan estratégico institucional', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=pei' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Presupusto Institucional', // Titulo de Pagina
        'Presupusto Institucional', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=presupuesto' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Contacto - RRSS', // Titulo de Pagina
        'Contacto - RRSS', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=red_social' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Direcciones', // Titulo de Pagina
        'Direcciones', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=direccion' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Cursos', // Titulo de Pagina
        'Cursos', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=cursos' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Escala salarial', // Titulo de Pagina
        'Escala salarial', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=escala_salarial' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Manual de organización funcional', // Titulo de Pagina
        'Manual de organización funcional', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=manual_organizacion' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'POAs Individuales', // Titulo de Pagina
        'POAs Individuales', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=poa_individual' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'POAs', // Titulo de Pagina
        'POAs', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=poa' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Perfiles de cargos', // Titulo de Pagina
        'Perfiles de cargos', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=perfiles_cargo' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Manual de Procesos y Procedimientos', // Titulo de Pagina
        'Manual de Procesos y Procedimientos', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=procedimientos' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Nómina de autoridades', // Titulo de Pagina
        'Nómina de autoridades', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=autoridad' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Convocatorias de Adquisición de Bienes y Servicios', // Titulo de Pagina
        'Convocatorias de Adquisición de Bienes y Servicios', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=convocatoria' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Nómina de servidores públicos', // Titulo de Pagina
        'Nómina de servidores públicos', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=servidor_publico' //Slug
    );
    add_submenu_page(
        'entidad_menu', //Slug Padre
        'Oportunidades de empleo', // Titulo de Pagina
        'Oportunidades de empleo', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=empleo' //Slug
    );

    remove_submenu_page('entidad_menu', 'entidad_menu');
}

add_action('admin_menu', 'menu_comunicacion');
function menu_comunicacion()
{
    add_menu_page(
        'Menú de Comunicaciòn', // Titulo de Pagina
        'Comunicaciòn', // Titulo de menù
        'manage_options', // Permisos
        'comunicacion', // Slug
        '',
        'dashicons-info' //icono 

    ); //
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Carrousel', // Titulo de Pagina
        'Carrousel', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=image_carrousel' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Notas de Prensa', // Titulo de Pagina
        'Notas de Prensa', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=nota_prensa' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Comunicados', // Titulo de Pagina
        'Comunicados', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=comunicados' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Indicadores', // Titulo de Pagina
        'Indicadores', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=indicador' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Enlaces de interés', // Titulo de Pagina
        'Enlaces de interés', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=enlace_interes' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Herramientas digitales', // Titulo de Pagina
        'Herramientas digitales', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=herramienta' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Datos y estadistícas', // Titulo de Pagina
        'Datos y estadistícas', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=datos' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Galeria Multimedia', // Titulo de Pagina
        'Galeria Multimedia', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=galeria' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Programas y proyectos de inversión', // Titulo de Pagina
        'Programas y proyectos de inversión', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=programa-proyecto' //Slug
    );

    add_submenu_page(
        'comunicacion', //Slug Padre
        'Boletines', // Titulo de Pagina
        'Boletines', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=boletin' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Articulos', // Titulo de Pagina
        'Articulos', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=articulo' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Revistas', // Titulo de Pagina
        'Revistas', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=revista' //Slug
    );
    add_submenu_page(
        'comunicacion', //Slug Padre
        'Banco de trabajo de investigación', // Titulo de Pagina
        'Banco de trabajo de investigación', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=investigacion' //Slug
    );

    add_submenu_page(
        'comunicacion', //Slug Padre
        'Camapañas y actividades', // Titulo de Pagina
        'Camapañas y actividades', // Titulo de menù
        'manage_options', // Permisos
        'edit.php?post_type=campania' //Slug
    );
    remove_submenu_page('comunicacion', 'comunicacion');
}
