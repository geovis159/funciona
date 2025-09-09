<?php
/*
* Template Name: Enlaces de interes
*/

$post_type = 'enlace_interes';

$args = array(
    'post_type' => $post_type, 
    'posts_per_page' => -1, 
    'fields' => 'ids'
);

$posts_query = new WP_Query($args);

?>



<div class="container p-4">

    <div class="row mb-4">
        <div class="col-lg-1" style="max-width: 50px;">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
        <div class="col-lg-3">
            <h4 class='card-title text-success'>Enlases de interés</h4>
        </div>
        <div class="col-lg">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
    </div>
    <div class="row">
        <?php 
              
              if($posts_query->have_posts()){
               while ($posts_query->have_posts()) { 
                   $posts_query->the_post();
                   $post_id = get_the_ID();
                   
            ?>
        <div class='col-sm-4'>
            <div class='card' style='margin-bottom: 20px; border: none; width: 350px;'>
                <div class='card-body text-center'>

                    <img src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='card-img-top mx-auto'
                        alt='imagen' width='50' height='270'>
                </div>
                <div class='card-footer bg-transparent' style='border: none;'>
                    <div class='row'>
                        <div class='col px-0'>
                            <a href="<?php echo esc_url(get_field('enlace_item', $post_id)['url']) ?? '#'; ?>">
                                <p class='card-text'>
                                    <?php echo get_field('enlace_texto', $post_id); ?>
                                </p>
                            </a>
                        </div>
                        <div class=' col-lg-1 px-0 text-lg-start'>
                            <a href="<?php echo esc_url(get_field('enlace_item', $post_id)['url']) ?? '#'; ?>">
                                <i class='bi bi-box-arrow-up-right'></i>
                            </a>

                        </div>
                    </div>


                </div>
            </div>
        </div>

        <?php 
            }
                wp_reset_postdata();
            } else {
                echo 'No hay registro(s).';
            }?>
    </div>
</div>

<!-- Section: Bolivia a tu Servicio -->
<?php get_template_part('template/canales-servicio'); ?>
<!-- Section: Bolivia a tu Servicio -->