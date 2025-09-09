<?php

/*
* Template Name: Lista notas de prensa
*/

get_header();

$posts_por_pagina = 9;
$pagina_actual = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

$post_type = 'nota_prensa';
$post_type_enlace = 'enlacep';
$args = array(
    'post_type' => $post_type_enlace,
    'posts_per_page' => 1, 
    'meta_query' => array(
        array(
            'key' => 'keyPagina', 
            'value' => 'detalle_nota', 
        ),
    ),
);
$posts = new WP_Query($args);

$url_item = "#";
if ($posts->have_posts()) {
    while ($posts->have_posts()) {
        $posts->the_post(); 
        $post_id = get_the_ID();
        $url_item = get_field('enlace', $post_id)['url'] ?? "#";
    }
    wp_reset_postdata();
}

$args = array(
  'post_type' => $post_type,
  'posts_per_page' => $posts_por_pagina,
  'paged' => $pagina_actual,
  'fields' => 'ids' 
);

$posts_query = new WP_Query($args);

?>


<div class="container p-4 pt-0">
    <div class="row">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    Notas de prensa</li>

            </ol>
        </nav>
        <p class="h1">Notas de Prensa</p>
    </div>

    <?php if($posts_query->have_posts()){ ?>

    <div class="row">
        <?php 
        if ($posts_query->have_posts()):
            for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
                if ($i >= $posts_query->found_posts) {
                    break; 
                }
                $posts_query->the_post();
                $post_id = get_the_ID();
        ?>
        <div class='col-sm-4'>
            <div class='card ' style='margin-bottom: 25px;'>
                <img src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='card-img-top mx-auto'
                    alt='imagen' width='50' height='270'>
                <div class='card-body'>
                    <p class='card-text'><small class='text-muted'>
                            <?php echo get_field('fecha_de_publicacion', $post_id) ?> |
                            <?php echo get_field('lugar', $post_id) ?>
                        </small></p>
                    <h5 class='card-title'>
                        <?php echo get_field('titulo', $post_id);?>
                    </h5>

                </div>
                <div class='card-footer bg-transparent' style='border: none;'>
                    <a href="<?php echo esc_url($url_item) ?? '#'; ?>&id_nota=<?php echo $post_id ?? ''; ?>">
                        <p class='text-lg-end'>Leer nota <i class='bi bi-arrow-right'></i></p>
                    </a>
                </div>
            </div>
        </div>
        <?php } 
        endif;?>
    </div>

    <div class="row">
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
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
                    'prev_text'    => __('&laquo; Anterior'),
                    'next_text'    => __('Siguiente &raquo;'),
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