<?php
/*
* Template Name: Enlaces de interes
*/
$titulo_widget = $args['titulo'];
$post_type = 'enlace_interes';

$args = array(
    'post_type' => $post_type,
    'posts_per_page' => -1,
    'fields' => 'ids'
);

$posts_query = new WP_Query($args);

if ($posts_query->have_posts()) :
?>
    <div class="container py-4">

        <div class="row mb-4">
            <div id="divider">
                <hr>
                <div>
                    <h4><?php echo $titulo_widget ?></h4>
                </div>
            </div>
        </div>
        <div class="row">
            <?php

            if ($posts_query->have_posts()) {
                while ($posts_query->have_posts()) {
                    $posts_query->the_post();
                    $post_id = get_the_ID();
            ?>
                    <div class='col-sm-3'>
                        <div class='card'>
                            <div class='card-body text-center'>
                                <img style="object-fit: contain;" src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='card-img-top mx-auto' alt='imagen' width='50' height='270'>
                            </div>
                            <div class='card-footer bg-transparent' style='border: none;'>
                                <div class='row justify-content-center'>
                                    <div class='col-auto px-0'>
                                        <a style="display: flex;" href="<?php echo esc_url(get_field('enlace_item', $post_id)['url']) ?? '#'; ?>" target="_blank">
                                            <p class='card-text px-0'>
                                                <?php echo get_field('enlace_texto', $post_id); ?>
                                            </p>
                                            <i class='px-2 mb-2 bi bi-box-arrow-up-right'></i>
                                        </a>
                                    </div>
                                    <!-- <div class=' col-lg-1 px-0 '>
                                        <a href="<?php echo esc_url(get_field('enlace_item', $post_id)['url']) ?? '#'; ?>" target="_blank">
                                            <i class='bi bi-box-arrow-up-right'></i>
                                        </a>

                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>

            <?php
                }
                wp_reset_postdata();
            } else {
                echo 'No hay registro(s).';
            } ?>
        </div>
    </div>
<?php endif; ?>