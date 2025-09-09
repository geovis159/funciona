<?php

$titulo_widget = $args['titulo'];
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';
$cantidad = isset($args['cantidad']) ? $args['cantidad'] : 6;
$enlace_pagina = isset($args['page_id']) ? get_permalink($args['page_id']) : '';

$api_option = get_theme_mod('api_tramites_option', 'option_api');
$api_url = get_theme_mod('api_tramites');

// Estado de plugin de tramites

$plugin_activo = in_array('tramite-api-plugin/tramite-api-plugin.php', apply_filters('active_plugins', get_option('active_plugins')));


// Posts de trámite locales
$post_type = 'tramite';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $cantidad,
    'post_status' => 'publish',
    'fields' => 'ids',
    'orderby'   => 'date', // Ordenar por fecha de publicación
    'order'     => 'DESC' // Orden descendente (más reciente primero)
);

$posts_query = new WP_Query($args);

// Posts de trámite por API
$post_type = 'tramitev2';
$args2 = array(
    'post_type' => $post_type,
    'posts_per_page' => $cantidad,
    'post_status' => 'publish',
    'fields' => 'ids'
);

$posts_query_api = new WP_Query($args2);


if (($plugin_activo && $posts_query_api->have_posts()) || $posts_query->have_posts()) :
?>
    <div class="container py-4">
        <div id="titulos-bloque">

            <div class="row my-2">
                <div id="divider">
                    <hr>
                    <div>
                        <h4><?php echo $titulo_widget ?></h4>
                    </div>
                </div>
            </div>

            <?php if ($mensaje_boton_widget): ?>
                <div class="row">
                    <a class='text-lg-end'
                        href="<?php echo esc_url($enlace_pagina) ?? '#'; ?>">
                        <?php echo $mensaje_boton_widget ?> <i class='bi bi-arrow-right'></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <div class="row mt-4">

            <?php
            if ($plugin_activo && $posts_query_api->have_posts() && $api_option === 'option_api') :
                while ($posts_query_api->have_posts()) :
                    $posts_query_api->the_post();
                    $post_id = get_the_ID();
                    $codigo = get_field('codigo', $post_id);
                    $descripcion = get_field('descripcion', $post_id);
                    $tramite = get_field('tramite', $post_id);
                    $enlace_pagina = get_permalink($post_id);
            ?>
                    <div class='col-sm-6 col-sx-6 col-md-4 mb-4 '>
                        <div class='card h-100 p-2' style='border-radius: 20px;'>
                            <div class='card-body'>
                                <p class='card-text'><b>
                                        <?= esc_html($codigo); ?>
                                    </b></p>
                                <h4 class='card-title text-white' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;">
                                    <?= esc_html($tramite); ?>
                                </h4>
                                <p class='card-text' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 5;-webkit-box-orient: vertical;">
                                    <?= esc_html($descripcion); ?>
                                </p>
                            </div>
                            <div class='card-footer bg-transparent text-end' style='border: none;'>
                                <a href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>" class='btn btn-sm boton-tramite'>Ver trámite</a>
                            </div>
                        </div>
                    </div>
            <?php
                endwhile;
            endif;
            ?>
            <?php
            if ($posts_query->have_posts() && ($api_option !== 'option_api' || !$plugin_activo)) :
                while ($posts_query->have_posts()) :
                    $posts_query->the_post();
                    $post_id = get_the_ID();
                    $codigo = get_field('codigo', $post_id);
                    $resumen = get_field('resumen', $post_id);
                    $tramite = get_field('tramite', $post_id);
                    $enlace_pagina = get_permalink($post_id);
            ?>
                    <div class='col-sm-6 col-sx-6 col-md-4 mb-4 '>
                        <div class='card h-100 p-2 fondo-verde' style='border-radius: 20px;'>
                            <div class='card-body'>
                                <p class='card-text'><b>
                                        <?= esc_html($codigo); ?>
                                    </b></p>
                                <h4 class='card-title text-white' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;">
                                    <?= esc_html($tramite); ?>
                                </h4>
                                <p class='card-text' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 5;-webkit-box-orient: vertical;">
                                    <?= esc_html($resumen);  ?>
                                </p>
                            </div>
                            <div class='card-footer bg-transparent text-end' style='border: none;'>
                                <a href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>" class='btn btn-sm boton-tramite'>Ver trámite</a>
                            </div>
                        </div>
                    </div>

            <?php
                endwhile;

            endif;
            ?>
        </div>
    <?php endif;
