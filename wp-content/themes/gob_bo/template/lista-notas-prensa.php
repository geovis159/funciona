<?php

/*
* Template Name: Lista template - Notas de prensa
*/

get_header();

$posts_por_pagina = 10;
$pagina_actual = (get_query_var('paged')) ? get_query_var('paged') : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

$post_type = 'nota_prensa';


$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $posts_por_pagina,
    'paged' => $pagina_actual,
    'fields' => 'ids',
    'orderby'   => 'date', // Ordenar por fecha de publicación
    'order'     => 'DESC' // Orden descendente (más reciente primero)
);

if (isset($_GET['etiqueta']) && $_GET['etiqueta'] != -1) {
    $args = array_merge(
        $args,
        array(
            'tax_query' => array(
                array(
                    'taxonomy' => 'tipo_nota',
                    'terms' => array($_GET['etiqueta']),
                )
            )
        )
    );
}
if (isset($_GET['titulo']) && !empty($_GET['titulo'])) {
    // $args['s'] = sanitize_text_field($_GET['titulo']);
    $args['meta_query'][] = array(
        'key' => 'titulo',
        'value' => sanitize_text_field($_GET['titulo']),
        'compare' => 'LIKE'
    );
}

if (!empty($_GET['lugar'])) {
    $args['meta_query'][] = array(
        'key'     => 'lugar',
        'value'   => $_GET['lugar'],
        'compare' => 'LIKE',
    );
}
if (isset($_GET['fecha_inicio']) && !empty($_GET['fecha_inicio'])) {
    $args['date_query'][] = [
        'after'     => $_GET['fecha_inicio'],
        'inclusive' => true
    ];
}

if (isset($_GET['fecha_hasta']) && !empty($_GET['fecha_hasta'])) {
    $args['date_query'][] = [
        'before'    => $_GET['fecha_hasta'],
        'inclusive' => true
    ];
}

$years = $wpdb->get_col(
    $wpdb->prepare(
        "SELECT DISTINCT YEAR(post_date) 
         FROM $wpdb->posts 
         WHERE post_type = %s 
           AND post_status = 'publish' 
         ORDER BY post_date DESC",
        $post_type
    )
);
$tipos = $wpdb->get_col("
SELECT DISTINCT meta_value 
FROM {$wpdb->postmeta} 
INNER JOIN {$wpdb->posts} ON {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
WHERE {$wpdb->posts}.post_type = '$post_type' 
AND {$wpdb->postmeta}.meta_key = 'lugar' 
AND {$wpdb->posts}.post_status = 'publish'
ORDER BY meta_value DESC
");
$posts_query = new WP_Query($args);

?>

<img style="position: absolute; z-index:-1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div style="z-index: 100;" id="nota-prensa" class="container py-4 fondo-default list-notas-prensa">
    <div class="row">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php the_title(); ?></li>

            </ol>
        </nav>
        <?php the_title('<h2 class="titulo-pagina">', '</h2>'); ?>

        <div class="texto-default">
            <?php the_content() ?>
        </div>

    </div>

    <form id="form-buscar_notas_prensa" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
        <div class="row align-items-end gy-3 pt-2 pb-4">


            <!-- Filtro Titulo -->

            <div class="col-12 col-md-auto">
                <label for="filtroTituloId" class="icono-color form-label fw-semibold">Título</label>

                <div class="input-group texto-default" style="display: flex !important; ">

                    <input type="text" id="filtroTituloId" name="titulo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
                    <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_notas_prensa' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                </div>
            </div>


            <!-- Filtro Desde -->

            <div class="col-md-3">
                <label for="id_fecha_inicio" class="form-label">Fecha desde</label>

                <div class="input-group texto-default" style="display: flex !important; ">

                    <input type="date" id="id_fecha_inicio" name="fecha_inicio" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha_inicio']) ? esc_attr($_GET['fecha_inicio']) : ''; ?>">
                    <button style="cursor: pointer;" onclick="resetarFormulario('id_fecha_inicio', 'form_boletines' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                </div>
            </div>
            <!-- Filtro Hasta -->

            <div class="col-md-3">
                <label for="id_fecha_hasta" class="form-label">Fecha hasta</label>

                <div class="input-group texto-default" style="display: flex !important; ">

                    <input type="date" id="id_fecha_hasta" name="fecha_hasta" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha_hasta']) ? esc_attr($_GET['fecha_hasta']) : ''; ?>">
                    <button style="cursor: pointer;" onclick="resetarFormulario('id_fecha_hasta', 'form_boletines' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                </div>
            </div>

            <!-- Filtro Lugar -->
            <div class="col-12 col-md-auto">
                <label for="filtroTipoId" class="icono-color form-label fw-semibold">Lugar</label>
                <select id="filtroTipoId" name="lugar" class="form-select fondo-default texto-default">
                    <option value="" selected>Seleccione una opcion</option>
                    <?php foreach ($tipos as $tipo): ?>
                        <option value="<?php echo esc_attr($tipo); ?>" <?php selected(isset($_GET['lugar']) && $_GET['lugar'] == $tipo); ?>>
                            <?php echo esc_html($tipo); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <!-- Botón de Búsqueda -->
            <div class="col-12 col-md-auto">
                <button class="btn boton text-white">Buscar en esta categoria <i class="bi bi-search"></i></button>
            </div>
        </div>
    </form>


    <?php if ($posts_query->have_posts()) { ?>

        <div class="row" style='margin-bottom: 25px;'>
            <?php
            if ($posts_query->have_posts()) :
                for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
                    if ($i >= $posts_query->found_posts) {
                        break;
                    }
                    $posts_query->the_post();
                    $post_id = get_the_ID();
                    $enlace_pagina = get_permalink($post_id);

                    $fecha_publicacion_post = get_the_date('d/m/Y');
            ?>
                    <div class='col-sm-4' style='margin-bottom: 25px;'>
                        <div class='card h-100'>
                            <img style="object-fit: cover;" src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='card-img-top mx-auto' alt='imagen' width='50' height='270'>
                            <div class='card-body'>
                                <p class='card-text'><small class='text-muted'>
                                        <?php echo $fecha_publicacion_post ?> |
                                        <?php echo get_field('lugar', $post_id) ?>
                                    </small></p>
                                <h5 class='card-title' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;">
                                    <?php echo get_field('titulo', $post_id); ?>
                                </h5>

                            </div>
                            <div class='card-footer bg-transparent' style='border: none; align-items: flex-end;'>

                                <a href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>">
                                    <p class='text-lg-end'>Leer nota <i class='bi bi-arrow-right'></i></p>
                                </a>
                            </div>
                        </div>
                    </div>
            <?php }
            endif; ?>
        </div>

        <div class="row">
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center custom-pagination">
                    <?php
                    $pagination_args = array(
                        'base'         => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format'       => '?paged=%#%',
                        'total'        => $posts_query->max_num_pages,
                        'current'      => max(1, get_query_var('paged')),
                        'show_all'     => false,
                        'end_size'     => 1,
                        'mid_size'     => 2,
                        'prev_next'    => true,
                        'prev_text'    => __('Anterior'),
                        'next_text'    => __('Siguiente'),
                        'type'         => 'array',
                        'add_args'     => false,
                        'add_fragment' => '',
                    );
                    $pagination_links = paginate_links($pagination_args);
                    if ($pagination_links) {
                        foreach ($pagination_links as $link) {
                            $link_with_class = str_replace('page-numbers', 'page-link', $link);
                            if (strpos($link_with_class, 'current') !== false) {
                                echo "<li class='page-item active'>$link_with_class</li>";
                            } else {
                                echo "<li class='page-item'>$link_with_class</li>";
                            }
                        }
                    }
                    ?>
                </ul>
            </nav>
        </div>

    <?php
    } else {
        echo 'No hay registro(s).';
    }
    ?>

</div>
<?php
get_footer();
