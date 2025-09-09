<?php

/*
* Template Name: Lista template - Servicios
*/

get_header();

$posts_por_pagina = 10;
$pagina_actual = (get_query_var('paged')) ? get_query_var('paged') : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

$post_type = 'servicio';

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
                    'taxonomy' => 'tipo_servicio',
                    'terms' => array($_GET['etiqueta']),
                )
            )
        )
    );
}
if (!empty($_GET['titulo'])) {
    $args['meta_query'][] = array(
        'key'     => 'titulo',
        'value'   => $_GET['titulo'],
        'compare' => 'LIKE',
    );
}

$posts_query = new WP_Query($args);

?>

<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div id="servicios" class="container py-4texto-default fondo-default">
    <div class="row pt-4">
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
    <form id="form-buscar_servicios" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
        <div class="row align-items-end gy-3 pb-3">

            <!-- Filtro Titulo -->

            <div class="col-12 col-md-auto">
                <label for="filtroTituloId" class="icono-color form-label fw-semibold">Título</label>

                <div class="input-group texto-default" style="display: flex !important; ">

                    <input type="text" id="filtroTituloId" name="titulo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
                    <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_servicios' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                </div>

            </div>




            <!-- Botón de Búsqueda -->
            <div class="col-12 col-md-auto">
                <button class="btn boton text-white">Buscar en esta categoria <i class="bi bi-search"></i></button>
            </div>
        </div>
    </form>
    <?php if ($posts_query->have_posts()) { ?>

        <div class="row">
            <?php
            if ($posts_query->have_posts()) :
                for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
                    if ($i >= $posts_query->found_posts) {
                        break;
                    }
                    $posts_query->the_post();
                    $post_id = get_the_ID();
                    $enlace_pagina = isset(get_field('enlace_item', $post_id)['url']) ? get_field('enlace_item', $post_id)['url'] :  get_permalink($post_id);
                    $target =  isset(get_field('enlace_item', $post_id)['target']) ?  get_field('enlace_item', $post_id)['target'] : '';
            ?>
                    <div class='col-12 m-2'>
                        <div class='card  h-100 card p-2 ' style='border-radius: 20px;'>
                            <div class='card-body '>
                                <div class='d-flex flex-column flex-md-row align-items-center'>

                                    <img class='text-success pe-4' style="object-fit: contain;" src="<?php echo get_field('icono', $post_id) ?  esc_url(get_field('icono', $post_id)['url']) : '' ?>" width='75' height='75'>

                                    <div class="align-middle pb-4">
                                        <p class="titulo "><?php echo get_field('titulo', $post_id); ?></p>

                                        <div class="texto-default" style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;"><?php echo get_field('descripcion', $post_id); ?></div>
                                    </div>
                                    <div class="ms-auto align-self-center">

                                        <a class="btn ver-detalles ms-4" style="text-decoration: none;min-width: 140px;" href="<?php echo esc_url($enlace_pagina) ?>" target="<?php echo $target ?>">Ver detalles
                                        </a>
                                    </div>
                                </div>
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
