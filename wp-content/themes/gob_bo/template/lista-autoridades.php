<?php

/*
* Template Name: Lista template - Autoridades
*/

get_header();

$posts_por_pagina = 10;
$pagina_actual = (get_query_var('paged')) ? get_query_var('paged') : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

$post_type = 'autoridad';


$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $posts_por_pagina,
    'paged' => $pagina_actual,
    'fields' => 'ids'
);



$posts_query = new WP_Query($args);

?>

<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div id="nota-prensa" class="container py-4 list-notas-prensa fondo-default">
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

    <?php if ($posts_query->have_posts()) { ?>
        <?php
        if ($posts_query->have_posts()) :
            for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
                if ($i >= $posts_query->found_posts) {
                    break;
                }
                $posts_query->the_post();
                $post_id = get_the_ID();
        ?>


                <div class="accordion p-2" id="accordionExample<?php echo $post_id ?>">


                    <div style="border-radius: 20px;" class=" fondo-paper accordion-item">
                        <h2 class="accordion-header">
                            <div class="row text-center align-items-center justify-content-center">
                                <div class="col-12 col-md-2">
                                    <img class="mt-4 ms-4 mb-4 me-0" height="120" width="120" src="<?php echo esc_url(get_field('imagen')['url']) ?>" alt="..." style="object-fit: cover; border-radius: 60px;">
                                </div>
                                <div class="col-12 col-md-10">

                                    <div class="row text-center justify-content-between">
                                        <div class="col-12 col-md-4">
                                            <h4><?php echo get_field('nombre') ?></h4>

                                            <p class="subtitulo"><?php echo get_field('cargo') ?></p>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?php if (strlen(get_field('resumen')) > 1): ?>
                                                <a class="subtitulo mt-5" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapseOne<?php echo $post_id ?>" aria-expanded="true" aria-controls="collapseOne<?php echo $post_id ?>">
                                                    Ver resumen ejecutivo <i class="bi bi-chevron-down"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>


                                </div>

                            </div>

                        </h2>
                        <div id="collapseOne<?php echo $post_id ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample<?php echo $post_id ?>">
                            <div class="accordion-body">
                                <div class="pt-2 texto-default" id="contenido-nota-prensa" style="text-align: justify;"><?php echo get_field('resumen'); ?></div>
                            </div>
                        </div>
                    </div>


                </div>

        <?php }
        endif; ?>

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
