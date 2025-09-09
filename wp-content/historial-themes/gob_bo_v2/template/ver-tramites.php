<?php
/*
* Template Name: Ver tramites
*/

get_header();
    $args = array(
        'post_type' => 'enlacep',
        'posts_per_page' => 1, 
        'meta_query' => array(
            array(
                'key' => 'keyPagina', 
                'value' => 'ad_tramites', 
            ),
        ),
    );

    $posts = new WP_Query($args);
    $enlaceAd = "#";
    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post(); 
            $post_id = get_the_ID();
            $enlaceAd = get_field('enlace', $post_id)['url'] ? get_field('enlace', $post_id)['url'] : "#"; // Corregido aquí
        }
        wp_reset_postdata();
    }

    $posts_por_pagina = 2;
    $pagina_actual = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
    $indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
    $indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

    $post_type = 'tramite';
    $args = array(
      'post_type' => $post_type,
      'posts_per_page' => $posts_por_pagina,
      'paged' => $pagina_actual,
      'fields' => 'ids' 
    );

  $posts_query = new WP_Query($args);
 
?>
<div class="container p-4">
    <div class="row mb-2">
        <div class="col-2">
            <h2 class=''>Trámites</h2>
        </div>
    </div>
    <div class="row">

        <?php 
        if ($posts_query->have_posts()):
            for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
                if ($i >= $posts_query->found_posts) {
                    break; 
                }
                $posts_query->the_post();
                $post_id = get_the_ID();
                $codigo = get_field('codigo', $post_id);
                $resumen = get_field('resumen', $post_id);
                $tramite = get_field('tramite', $post_id);
                $enlace = get_field('enlace', $post_id);
            ?>
                    <div class='col-12 m-2'>
                        <div class='card border-success h-100 bg-ligth p-2 ' style='border-radius: 20px;'>
                            <div class='card-body'>
                                <p class='card-text'> Modalidades | <b class="px-2 "> 
                                    Virtual <i class="bi bi-phone px-2" ></i>
                                     Presencial <i class="bi bi-people px-2"></i>
                                </b></p>
                                <h4><b><?php echo esc_html($tramite); ?></b></h4>
                                <p class='card-text'><?php echo esc_html($resumen); ?></p>
                            </div>
                            <div class='card-footer bg-transparent text-end' style='border: none;'>
                                <a href="<?= esc_url($enlaceAd)? esc_url($enlaceAd):'#'; ?>&id_tramite=<?php echo $post_id ?? ''; ?>" class='btn btn-success btn-sm'>Ver detalles</a>
                            </div>
                        </div>
                    </div>
            <?php
            }
        endif;
        ?>
        <nav aria-label="...">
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
</div>

<?php
get_footer();