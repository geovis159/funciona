<?php
/*
 * Template Name: Lista template - Trámites
 */

get_header();

$posts_por_pagina = 10;
$pagina_actual = (get_query_var('paged')) ? get_query_var('paged') : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;


$post_type = 'tramite';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $posts_por_pagina,
    'paged' => $pagina_actual,
    'fields' => 'ids',
    'orderby'   => 'date', // Ordenar por fecha de publicación
    'order'     => 'DESC' // Orden descendente (más reciente primero)
);


// Posts de trámite por API
$post_type = 'tramitev2';
$args2 = array(
    'post_type' => $post_type,
    'posts_per_page' => $posts_por_pagina,
    'paged' => $pagina_actual,
    'post_status' => 'publish',
    'fields' => 'ids'
);

if (isset($_GET['descripcion']) && !empty($_GET['descripcion'])) {
    $args2['meta_query']['relation'] = 'OR';
    $args['meta_query'][] = array(
        'key' => 'descripcion',
        'value' => sanitize_text_field($_GET['descripcion']),
        'compare' => 'LIKE'
    );
    $args2['meta_query'][] = array(
        'key' => 'descripcion',
        'value' => sanitize_text_field($_GET['descripcion']),
        'compare' => 'LIKE'
    );
    $args2['meta_query'][] = array(
        'key' => 'tramite',
        'value' => sanitize_text_field($_GET['descripcion']),
        'compare' => 'LIKE'
    );
}

$posts_query = new WP_Query($args);
$posts_query_api = new WP_Query($args2);

// Estado de plugin de tramites
$plugin_activo = in_array('tramite-api-plugin/tramite-api-plugin.php', apply_filters('active_plugins', get_option('active_plugins')));

$api_option = get_theme_mod('api_tramites_option', 'option_api');
$api_url = get_theme_mod('api_tramites');
?>


<section>
    <img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

    <div class="container py-4 fondo-default">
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

        <form id="form-tramites" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
            <div
                class="row align-items-end gy-3 py-2">
                <!-- Filtro Descripción -->

                <div class="col-12 col-md-auto">
                    <label for="filtroDescripcionId" class="icono-color form-label fw-semibold">Buscar </label>

                    <div class="input-group texto-default" style="display: flex !important; ">

                        <input type="text" id="filtroDescripcionId" name="descripcion" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['descripcion']) ? esc_attr($_GET['descripcion']) : ''; ?>">
                        <button style="cursor: pointer;" onclick="resetarFormulario('filtroDescripcionId', 'form-tramites' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                    </div>
                </div>


                <!-- Botón de Búsqueda -->
                <div class="col-12 col-md-auto">
                    <button class="btn boton text-white">Buscar en esta categoria
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </form>

        <div class="row">

            <?php

            if ($plugin_activo && $posts_query_api->have_posts() && $api_option === 'option_api') :
                for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
                    if ($i >= $posts_query_api->found_posts) {
                        break;
                    }
                    $posts_query_api->the_post();
                    $post_id = get_the_ID();
                    $codigo = get_field('codigo', $post_id);
                    $resumen = get_field('resumen', $post_id);
                    $descripcion = get_field('descripcion', $post_id);

                    $tramite = get_field('tramite', $post_id);
                    $enlace = get_field('enlace', $post_id);
                    $modalidad = get_field('transition');
                    // Obtener el enlace de la página
                    $enlace_pagina = get_permalink($post_id);
            ?>

                    <div class='col-12 m-2'>
                        <div class='card  h-100 p-2 fondo-paper ' style='border-radius: 20px; border-color: var(--texto-default);'>
                            <div class='card-body texto-default'>
                                <p class='card-text'> Modalidades | <b class="px-2 ">
                                        Virtual <i class="bi bi-phone px-2"></i>
                                        Presencial <i class="bi bi-people px-2"></i>
                                    </b></p>
                                <h6><b>
                                        <?php echo esc_html($tramite); ?>
                                    </b></h6>
                                <p class='card-text'>
                                    <?php echo esc_html($descripcion); ?>
                                </p>
                            </div>
                            <div class='card-footer bg-transparent text-end' style='border: none;'>
                                <a target="_blank" href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>" class='btn btn-sm  texto-default'>Ver detalles</a>

                            </div>
                        </div>
                    </div>
                <?php
                }
            endif;

            if ($posts_query->have_posts() && ($api_option !== 'option_api' || !$plugin_activo)) :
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
                    $modalidad = get_field('transition');

                    $descripcion = get_field('descripcion', $post_id);
                    // Obtener el enlace de la página
                    $enlace_pagina = get_permalink($post_id);
                ?>

                    <div class='col-12 m-2'>
                        <div class='card  h-100 p-2 fondo-paper ' style='border-radius: 20px; border-color: var(--texto-default);'>
                            <div class='card-body texto-default'>
                                <p class='card-text'> Modalidades | <b class="px-2 ">
                                        Virtual <i class="bi bi-phone px-2"></i>
                                        Presencial <i class="bi bi-people px-2"></i>
                                    </b></p>
                                <h6><b>
                                        <?php echo esc_html($tramite); ?>
                                    </b></h6>
                                <p class='card-text'>
                                    <?php echo esc_html($descripcion); ?>
                                </p>
                            </div>
                            <div class='card-footer bg-transparent text-end' style='border: none;'>
                                <a target="_blank" href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>" class='btn btn-sm texto-default'>Ver detalles</a>

                            </div>
                        </div>
                    </div>
            <?php
                }
            endif;
            ?>
            <nav aria-label="...">
                <ul class="custom-pagination pagination justify-content-center">
                    <?php
                    $pagination_args = array(
                        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format' => '?paged=%#%',
                        'total' => ($api_option == 'option_api' && $plugin_activo) ? $posts_query_api->max_num_pages : $posts_query->max_num_pages,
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
        </div>
    </div>
</section>

<?php
get_footer();
