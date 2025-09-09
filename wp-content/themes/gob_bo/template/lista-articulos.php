<?php

/*
 * Template Name: Lista template - Artículos
 */

get_header();

$posts_por_pagina = 12;
$pagina_actual = (get_query_var('paged')) ? get_query_var('paged') : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

$post_type = 'articulo';

$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $posts_por_pagina,
    'paged' => $pagina_actual,
    'fields' => 'ids'
);

// Filtros
if (isset($_GET['titulo']) && !empty($_GET['titulo'])) {
    // $args['s'] = sanitize_text_field($_GET['titulo']);
    $args['meta_query'][] = array(
        'key' => 'titulo',
        'value' => sanitize_text_field($_GET['titulo']),
        'compare' => 'LIKE'
    );
}


if (isset($_GET['fecha']) && !empty($_GET['fecha'])) {
    $args['meta_query'][] = array(
        'key' => 'fecha',
        'value' => sanitize_text_field($_GET['fecha']),
        'compare' => '<=',
        'type' => 'DATE'
    );
}
if (isset($_GET['fecha_inicio']) && !empty($_GET['fecha_inicio'])) {
    $args['meta_query'][] = array(
        'key' => 'fecha',
        'value' => sanitize_text_field($_GET['fecha_inicio']),
        'compare' => '>=',
        'type' => 'DATE'
    );
}
$posts_query = new WP_Query($args);
?>

<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div id="articulos" class="container py-4 fondo-default ">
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

    <!-- Filtros -->
    <form id="form_articulos" method="get" class="row mb-4">
        <div class="col-md-3">
            <label for="titulo" class="form-label">Título</label>


            <div class="input-group texto-default" style="display: flex !important; ">

                <input type="text" id="filtroTituloId" name="titulo" class="form-control fondo-default texto-default" placeholder="Introduzca un texto" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
                <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form_articulos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
            </div>

        </div>

        <div class="col-md-3">
            <label for="fecha_inicio" class="form-label">Fecha desde</label>

            <div class="input-group texto-default" style="display: flex !important; ">

                <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha_inicio']) ? esc_attr($_GET['fecha_inicio']) : ''; ?>">
                <button style="cursor: pointer;" onclick="resetarFormulario('fecha_inicio', 'form_articulos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
            </div>
        </div>

        <div class="col-md-3">
            <label for="fecha_hasta" class="form-label">Fecha hasta</label>

            <div class="input-group texto-default" style="display: flex !important; ">

                <input type="date" id="fecha" name="fecha_hasta" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha']) ? esc_attr($_GET['fecha']) : ''; ?>">
                <button style="cursor: pointer;" onclick="resetarFormulario('fecha_hasta', 'form_articulos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
            </div>
        </div>
        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn boton text-white">Buscar en esta categoría</button>
        </div>
    </form>
    <!-- Fin filtros -->

    <?php if ($posts_query->have_posts()) { ?>
        <div
            class="row" style='margin-bottom: 25px;'>
            <?php
            if ($posts_query->have_posts()):
                for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
                    if ($i >= $posts_query->found_posts) {
                        break;
                    }
                    $posts_query->the_post();
                    $post_id = get_the_ID();
                    $enlace_pagina = get_permalink($post_id);

                    $documento = get_field('descargar', $post_id)

            ?>
                    <div class='col-sm-4'>
                        <div class='card h-100'>
                            <img style="object-fit: contain;" src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='mx-2 my-4' alt='imagen' height='132'>

                            <div class="mx-4 fecha">
                                <?php echo get_field('fecha', $post_id) ?>
                            </div>
                            <h5
                                class='card-title mx-4 my-2' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;"><?php echo get_field('titulo', $post_id); ?>
                            </h5>
                            <div class='card-body'>

                                <div class="mx-2 resumen">
                                    <?php echo get_field('resumen', $post_id) ?>
                                </div>

                            </div>
                            <div class='card-footer bg-transparent my-0 py-0' style='border: none; align-items: flex-end;'>

                                <a target="_blank" href="<?php echo esc_url($documento['url']); ?>">
                                    <p class='text-lg-end'>Descargar
                                        <i class="bi bi-file-earmark-pdf icono-pdf"></i>
                                    </p>
                                </a>
                            </div>
                        </div>
                    </div>
            <?php }
            endif; ?>
        </div>

        <div class="row">
            <nav aria-label="Page navigation example">
                <ul
                    class="pagination justify-content-center custom-pagination"><?php
                                                                                $pagination_args = array(
                                                                                    'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                                                                                    'format' => '?paged=%#%',
                                                                                    'total' => $posts_query->max_num_pages,
                                                                                    'current' => max(1, get_query_var('paged')),
                                                                                    'show_all' => false,
                                                                                    'end_size' => 1,
                                                                                    'mid_size' => 2,
                                                                                    'prev_next' => true,
                                                                                    'prev_text' => __('Anterior'),
                                                                                    'next_text' => __('Siguiente'),
                                                                                    'type' => 'array',
                                                                                    'add_args' => false,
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
