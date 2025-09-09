<?php

/*
* Template Name: Lista template - Cursos
*/

get_header();

$posts_por_pagina = 12;
$pagina_actual = (get_query_var('paged')) ? get_query_var('paged') : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

$post_type = 'cursos';

$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $posts_por_pagina,
    'paged' => $pagina_actual,
    'fields' => 'ids'
);

// Filtros
if (isset($_GET['titulo']) && !empty($_GET['titulo'])) {
    $args['s'] = sanitize_text_field($_GET['titulo']);
}

if (isset($_GET['modalidad']) && !empty($_GET['modalidad'])) {
    $args['meta_query'][] = array(
        'key'     => 'modalidad',
        'value'   => sanitize_text_field($_GET['modalidad']),
        'compare' => '='
    );
}

if (isset($_GET['fecha_inicio']) && !empty($_GET['fecha_inicio'])) {
    $args['meta_query'][] = array(
        'key'     => 'fecha_inicio',
        'value'   => sanitize_text_field($_GET['fecha_inicio']),
        'compare' => '>=',
        'type'    => 'DATE'
    );
}

$posts_query = new WP_Query($args);
?>

<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div id="cursos" class="container p-4 fondo-default ">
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
    <form method="get" class="row mb-4">
        <div class="col-md-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" id="titulo" name="titulo" class="form-control fondo-default texto-default" placeholder="Introduzca un texto" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
        </div>
        <div class="col-md-3">
            <label for="modalidad" class="form-label">Modalidad</label>
            <select id="modalidad" name="modalidad" class="form-control fondo-default texto-default">
                <option value="">Introduzca el tipo</option>
                <option value="virtual" <?php echo isset($_GET['modalidad']) && $_GET['modalidad'] == 'virtual' ? 'selected' : ''; ?>>Virtual</option>
                <option value="presencial" <?php echo isset($_GET['modalidad']) && $_GET['modalidad'] == 'presencial' ? 'selected' : ''; ?>>Presencial</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="fecha_inicio" class="form-label">Fecha inicio</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha_inicio']) ? esc_attr($_GET['fecha_inicio']) : ''; ?>">
        </div>
        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-dark">Buscar en esta categoría</button>
        </div>
    </form>
    <!-- Fin filtros -->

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
                    <div class='col-sm-4'>
                        <div class='card h-100'>
                            <h5 class='card-title m-4' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;">
                                <?php echo get_field('titulo', $post_id); ?>
                            </h5>
                            <img style="object-fit: cover;" src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='mx-2' alt='imagen' height='240'>
                            <div class='card-body'>
                                <p class='texto-anuncio'>
                                    <strong> Modalidad </strong>
                                    <?php echo  get_field('modalidad', $post_id) == 'virtual' ? 'Virtual' : 'Presencial' ?>
                                </p>
                                <p class='texto-anuncio'>
                                    <strong> Tiempo de duración </strong>
                                    <?php echo  get_field('duracion', $post_id) ?>
                                </p>
                                <p class='texto-anuncio'>
                                    <strong> Fecha de inicio </strong>
                                    <?php echo  get_field('fecha_inicio', $post_id) ?>
                                </p>
                            </div>
                            <div class='card-footer bg-transparent my-0 py-0' style='border: none; align-items: flex-end;'>

                                <a href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>">
                                    <p class='text-lg-end'>Ver curso <i class='bi bi-arrow-right'></i></p>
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
