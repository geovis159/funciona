<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<section id="busqueda" class="content-area ">
    <main id="main" class="site-main">
        <?php if (have_posts()) : ?>

            <div class="container px-4 py-5 fondo-default">
                <div class="row pb-4">
                    <div style="display: flex;">
                        <h3>Resultados para: </h3>
                        <div class="ps-2">
                            <h3><strong>"<?php echo get_search_query(); ?>"</strong></h3>
                        </div>
                    </div>
                </div>
                <?php
                // Comenzar el loop de WordPress.

                while (have_posts()) :
                    the_post();
                    $post_id = get_the_ID();
                ?>

                    <div class="row">
                        <div class='col-12 texto-default'>
                            <a href="<?php echo the_permalink(); ?>" style="text-decoration: none;">
                                <div class="titulo">
                                    <?php echo the_title(); ?>
                                </div>
                            </a>
                            <div class="texto pt-2" style="overflow: hidden; display: -webkit-box;-webkit-line-clamp: 4;line-clamp: 4;-webkit-box-orient: vertical;">
                                <?php echo the_excerpt() ? the_excerpt() :  get_field('descripcion', $post_id); ?>
                            </div>

                        </div>
                    </div>
                    <br>
                <?php

                // Fin del loop.
                endwhile;
                ?>
                <nav aria-label="...">
                    <ul class="custom-pagination pagination justify-content-center">
                        <?php
                        $pagination_args = array(
                            'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                            'format' => '?paged=%#%',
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
            <?php


        // Si no hay resultados.
        else :
            ?><div class="container p-4">
                    <h2>No se encontraron resultados... </h2>
                </div> <?php

                    endif;
                        ?>

            </div>

    </main><!-- #main -->
</section><!-- #primary -->