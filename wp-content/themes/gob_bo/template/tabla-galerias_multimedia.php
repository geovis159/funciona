<?php
/*
 * Template Name: TABLA - Galeria multimedia
 */

get_header();

$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';
$fecha_desde = isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : '';
$fecha_hasta = isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : '';
$post_type = 'galeria'; // tipo de post 

$args = array(
    'post_type' => $post_type,
    's' => isset($search_query) ? $search_query : '',
    'posts_per_page' => 10,
    'post_status' => 'publish',
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1
);

// Condiciones de metadatos
$meta_query = array('relation' => 'AND');

// Filtro de gestión
if ($gestion_query != '0') {
    $meta_query[] = array(
        'key' => 'fecha_de_publicacion',
        'value' => $gestion_query,
        'compare' => 'LIKE',
        'type' => 'numeric',
    );
}

// Filtro de rango de fechas
if (!empty($fecha_desde)) {
    $meta_query[] = array(
        'key' => 'fecha',
        'value' => $fecha_desde,
        'compare' => '>=',
        'type' => 'DATE',
    );
}
if (!empty($fecha_hasta)) {
    $meta_query[] = array(
        'key' => 'fecha',
        'value' => $fecha_hasta,
        'compare' => '<=',
        'type' => 'DATE',
    );
}

// Agregar meta_query al query principal
if (!empty($meta_query)) {
    $args['meta_query'] = $meta_query;
}


if (!empty($gestion_query) && $gestion_query != '0') {
    $args['meta_query'][] = array(
        'key' => 'fecha_de_publicacion',
        'value' => $gestion_query,
        'compare' => 'LIKE',
        'type' => 'numeric',
    );
}

if (!empty($_GET['titulo'])) {
    $args['meta_query'][] = array(
        'key' => 'titulo',
        'value' => $_GET['titulo'],
        'compare' => 'LIKE',
    );
}

$posts_query = new WP_Query($args);

$posts_leyes = get_posts($args, 'OBJECT', '0,1');
$post_id_minima_gestion = count($posts_leyes) > 0 ? $posts_leyes[0]->ID : '';
$gestion_minima = $post_id_minima_gestion != '' ? intval(explode('/', get_field('fecha_de_publicacion', $post_id_minima_gestion))[2]) : 0;
?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container p-4 fondo-default">
    <div class="row">
        <div class="col-12 col-md-12">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php the_title(); ?></li>

                    </ol>
                </nav>
                <?php the_title('<h2 class="titulo-pagina">', '</h2>'); ?>


                <!-- Nuevo formulario con filtros de rango de fechas -->
                <form id="form_filtro_galeria" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div
                        class="row align-items-end gy-3 py-3">
                        <!-- Filtro Título -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroTituloId" class="icono-color form-label fw-semibold">Título</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroTituloId" name="titulo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form_filtro_galeria' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Filtro Fecha Desde -->
                        <div class="col-12 col-md-auto">
                            <label for="fechaDesde" class="icono-color form-label fw-semibold">Fecha Desde</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="date" id="fechaDesde" name="fecha_desde" class="form-control fondo-default texto-default" value="<?php echo esc_attr($fecha_desde); ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('fechaDesde', 'form_filtro_galeria' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Filtro Fecha Hasta -->
                        <div class="col-12 col-md-auto">
                            <label for="fechaHasta" class="icono-color form-label fw-semibold">Fecha Hasta</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="date" id="fechaHasta" name="fecha_hasta" class="form-control fondo-default texto-default" value="<?php echo esc_attr($fecha_hasta); ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('fechaHasta', 'form_filtro_galeria' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Botón de Búsqueda -->
                        <div class="col-12 col-md-auto">
                            <button class="btn boton text-white">Buscar en esta categoría
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="titulo-columna" scope="col">Nro</th>
                                <th class="titulo-columna" scope="col">Título</th>
                                <th class="titulo-columna" scope="col">Fecha</th>
                                <th class="titulo-columna">Lugar</th>
                                <th class="titulo-columna">Vista previa</th>
                                <th class="titulo-columna">Ver </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($posts_query->have_posts()) {
                                $index = 1;
                                while ($posts_query->have_posts()) {
                                    $posts_query->the_post();
                                    $post_id = get_the_ID();
                                    $nro = $index + ((max(1, get_query_var('paged')) - 1)  * 10);
                                    $index++;
                                    // Obtener la información vinculada al post
                                    $titulo = get_field('titulo', $post_id);
                                    $fecha = get_field('fecha', $post_id);
                                    $lugar = get_field('lugar', $post_id);
                                    $vista_previa = get_field('vista_previa', $post_id);


                                    $enlace_pagina = get_permalink($post_id);
                            ?>

                                    <tr>
                                        <td><?php echo $nro; ?></td>
                                        <td>
                                            <a href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#'; ?>">
                                                <?php echo $titulo; ?>
                                            </a>
                                        </td>
                                        <td><?php echo $fecha; ?></td>
                                        <td><?php echo $lugar; ?></td>
                                        <td>
                                            <?php if ($vista_previa && isset($vista_previa['url'])) { ?>
                                                <a href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#'; ?>">

                                                    <img
                                                        src="<?php echo esc_url($vista_previa['url']); ?>" alt="<?php echo esc_attr($titulo); ?>" width="100" height="auto">
                                                </a>
                                            <?php } else { ?>
                                                -
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo esc_url($enlace_pagina); ?>" target="_blank" class="texto-default" style="display: flex; justify-content: center;">
                                                Ver
                                                <i class="bi bi-box-arrow-up-right px-2"></i>

                                            </a>
                                        </td>
                                    </tr>

                                <?php
                                }
                                wp_reset_postdata();
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 fw-semibold">No se encontraron registros</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <nav aria-label="...">
                    <ul
                        class="custom-pagination pagination justify-content-center"><?php
                                                                                    $pagination_args = array(
                                                                                        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                                                                                        'format' => '?paged=%#%',
                                                                                        'total' => $posts_query->max_num_pages,
                                                                                        'current' => max(1, get_query_var('paged')),
                                                                                        'show_all' => false,
                                                                                        'end_size' => 1,
                                                                                        'mid_size' => 2,
                                                                                        'prev_next' => true,
                                                                                        'prev_text' => __('&laquo; Anterior'),
                                                                                        'next_text' => __('Siguiente &raquo;'),
                                                                                        'type' => 'array',
                                                                                        'add_args' => false,
                                                                                        'add_fragment' => '',
                                                                                    );
                                                                                    $pagination_links = paginate_links($pagination_args);
                                                                                    if ($pagination_links) {
                                                                                        foreach ($pagination_links as $link) {
                                                                                            $link_with_class = str_replace('page-numbers', 'page-link', $link);
                                                                                            echo "<li class='page-item " . (strpos($link_with_class, 'current') !== false ? 'active' : '') . "'>$link_with_class</li>";
                                                                                        }
                                                                                    }
                                                                                    ?>
                    </ul>
                </nav>
            </article>
        </div>
    </div>
</div>

<?php
get_footer();
?>