<?php
/*
* Template Name: Memorias Institucionales
*/

get_header();

    $posts_por_pagina = 10;
    $pagina_actual = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
    $indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
    $indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

    $post_type = 'memoria';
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
        <div class="col-12">
            <h2 class=''>Memorias</h2>
            <p>El ... pone a su disposición las memorias institucioales de las siguientes gestiones</p>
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
                $gestion = get_field('gestion', $post_id);
                $resumen = get_field('resumen', $post_id);
                $titulo = get_field('titulo', $post_id);
                $descargar = get_field('descargar', $post_id);
            ?>
                    <div class='col-12 m-2'>
                        <div class='card border-success h-100 bg-sucess p-2 ' style='border-radius: 20px;'>
                            <div class='card-body'>
                                <p class='card-text'> Gestión <b class="px-2 ">
                                    <?php echo esc_html($gestion); ?>
                                    </b></p>
                                <h3><b><?php echo esc_html($titulo); ?></b></h3>
                                <p class='card-text'><?php echo esc_html($titulo); ?></p>
                            </div>
                            <div class='card-footer bg-transparent text-end' style='border: none;'>
                                <a href="<?php echo esc_url($descargar['url']); ?>" class="link-success mx-2"  style="text-decoration: none;" download>
                                    Descargar PDF
                                    <i class="bi bi-download py-0"></i>
                                </a>
                                <a class="link-dark mx-2" data-bs-toggle="collapse" href="#collapse<?=$post_id?>" role="button" aria-expanded="false" aria-controls="collapse<?=$post_id?>" style="text-decoration: none;">
                                   Ver resumen ejecutivo 
                                    <i class="bi bi-caret-down-fill py-0"></i>
                                </a>
                            </div>

                                <div class="collapse" id="collapse<?=$post_id?>">
                                    <div class="row">
                                        <div class="col d-flex">
                                                <div class="p-3">
                                                        <b>Resumen Ejecutivo de las actividades de ...</b>
                                                        <p>
                                                        <?php echo esc_html($resumen); ?>
                                                        </p>
                                                    
                                                </div>                                               
                                            </div>
                                           
                                    </div>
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