<?php

$titulo_widget = $args['titulo'];
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';

$api_option = get_theme_mod('api_tramites_option', 'option_api');
$api_url = get_theme_mod('api_tramites');

// Estado de plugin de tramites

$plugin_activo = in_array('tramite-api-plugin/tramite-api-plugin.php', apply_filters('active_plugins', get_option('active_plugins')));


$the_slug = 'lista-tramites-page';
$args = array(
    'name'           => $the_slug,
    'post_type'      => 'page',
    'post_status'    => 'publish',
    'posts_per_page' => 1
);
$posts_tramites = get_posts($args);
$post_id_lista_tramite = count($posts_tramites) > 0 ? $posts_tramites[0]->ID : '';
if (count($posts_tramites) == 0) {
    // Datos de la nueva página para lista de trámites
    $page_data = array(
        'post_name' => 'lista-tramites-page',
        'post_title'    => 'Página lista de tramites',
        'post_content'  => '',
        'post_status'   => 'publish',
        'post_type'     => 'page',
        'post_author'   => 1,
        'page_template' => 'template/ver-tramites.php',
    );
    // Inserta la nueva página
    $page_id = wp_insert_post($page_data);
    // Verifica si la página se creó correctamente
    if (is_wp_error($page_id)) {
        $errors = $page_id->get_error_messages();
        foreach ($errors as $error) {
            // echo $error;
        }
    } else {
        // echo 'La página se creó correctamente. ID: ' . $page_id;
        $post_id_lista_tramite = $page_id;
    }
}

// Link para página de lista de tramites
$enlacePaginaTramites = get_permalink($post_id_lista_tramite);
// Posts de trámite locales
$post_type = 'tramite';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => 6,
    'post_status' => 'publish',
    'fields' => 'ids'
);

$posts_query = new WP_Query($args);

// Posts de trámite por API
$post_type = 'tramitev2';
$args2 = array(
    'post_type' => $post_type,
    'posts_per_page' => 6,
    'post_status' => 'publish',
    'fields' => 'ids'
);

$posts_query_api = new WP_Query($args2);

$template_url =  get_template_directory_uri() . '/template/ver-tramites.php';

if (($plugin_activo && $posts_query_api->have_posts()) || $posts_query->have_posts()) :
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
            <a href="<?= esc_url($enlacePaginaTramites) ?>" class='text-lg-end mb-2'><?php echo $mensaje_boton_widget ?> <i class='bi bi-arrow-right'></i></a>
        </div>
        <div class="row mt-3">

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
                        <div class='card h-100 p-2 fondo-verde' style='border-radius: 20px;'>
                            <div class='card-body'>
                                <p class='card-text'><b>
                                        <?= esc_html($codigo); ?>
                                    </b></p>
                                <h3 class='card-title text-white' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;">
                                    <?= esc_html($tramite); ?>
                                </h3>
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
                                <h3 class='card-title text-white' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;">
                                    <?= esc_html($tramite); ?>
                                </h3>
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
