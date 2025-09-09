<?php
    $args = array(
        'post_type' => 'enlacep',
        'posts_per_page' => 1, 
        'meta_query' => array(
            array(
                'key' => 'keyPagina', 
                'value' => 'ver_tramites', 
            ),
        ),
    );

    $posts = new WP_Query($args);
    $enlaceVerTramites = "#";
    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post(); 
            $post_id = get_the_ID();
            $enlaceVerTramites = get_field('enlace', $post_id)['url'] ? get_field('enlace', $post_id)['url'] : "#"; // Corregido aquí
        }
        wp_reset_postdata();
    }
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

    $post_type = 'tramite';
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
        <div class="col-lg-1">
            <h4 class='card-title text-success'>Trámites</h4>
        </div>
        <div class="col-lg">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
    </div>
    <div class="row">
        <a href= "<?= esc_url($enlaceVerTramites)? esc_url($enlaceVerTramites):'#'; ?>" class='text-lg-end text-success mb-2'>Ver todos los trámites <i class='bi bi-arrow-right'></i></a>
    </div>
    <div class="row">

        <?php 
        if ($posts_query->have_posts()):
            while ($posts_query->have_posts()) :
                $posts_query->the_post();
                $post_id = get_the_ID();
                $codigo = get_field('codigo', $post_id);
                $resumen = get_field('resumen', $post_id);
                $tramite = get_field('tramite', $post_id);
            ?>
                    <div class='col-sm-6 col-sx-6 col-md-4 mb-4'>
                        <div class='card border-success h-100 bg-success text-white p-2' style='border-radius: 20px;'>
                            <div class='card-body'>
                                <p class='card-text'><b> <?php echo esc_html($codigo); ?></b></p>
                                <h4 class='card-title'><?php echo esc_html($tramite); ?></h4>
                                <p class='card-text'><?php echo esc_html($resumen); ?></p>
                            </div>
                            <div class='card-footer bg-transparent text-end' style='border: none;'>
                                <a href="<?= esc_url($enlaceAd) ? esc_url($enlaceAd) : '#';?><?= strpos($enlaceAd, '?') !== false ? '&':'?';?>id_tramite=<?php echo esc_html($post_id) ?? ''; ?>" 
                                class='btn btn-light btn-sm'>Iniciar trámite</a>
                            </div>
                        </div>
                    </div>
            <?php
            endwhile;
        endif;
        ?>
    </div>
</div>

