<?php
/*
* Template Name: Notas de prensa
*/
$titulo_widget = $args['titulo'];
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';

$the_slug = 'lista-notas-prensa-page';
$args = array(
    'name'           => $the_slug,
    'post_type'      => 'page',
    'post_status'    => 'publish',
    'posts_per_page' => 1
);
$posts_nota_prensa = get_posts($args);
$post_id_notas_prensa = count($posts_nota_prensa) > 0 ? $posts_nota_prensa[0]->ID : '';
if (count($posts_nota_prensa) == 0) {
    // Datos de la nueva página para lista de notas de prensa
    $page_data = array(
        'post_name' => 'lista-notas-prensa-page',
        'post_title'    => 'Página notas de prensa (Template)',
        'post_content'  => '',
        'post_status'   => 'publish',
        'post_type'     => 'page',
        'post_author'   => 1,
        'page_template' => 'template/lista-notas-prensa.php',
    );
    $page_id = wp_insert_post($page_data);
    if (!is_wp_error($page_id)) {
        $post_id_notas_prensa = $page_id;
    }
}

// Link para página de lista de notas de prensa
$enlacePaginaNotasPrensa = get_permalink($post_id_notas_prensa);
// Posts de trámite locales



$post_type = 'nota_prensa';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => 6,
    'post_status' => 'publish',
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
            <a class='text-lg-end' href="<?php echo esc_url($enlacePaginaNotasPrensa) ?? '#'; ?>">
            <?php echo $mensaje_boton_widget ?> <i class='bi bi-arrow-right'></i>
            </a>
        </div>

        <div class="row mt-3">
            <?php
            if ($posts_query->have_posts()) {
                while ($posts_query->have_posts()) {
                    $posts_query->the_post();
                    $post_id = get_the_ID();

                    $enlace_pagina = get_permalink($post_id);
                    $fecha_publicacion_post = get_the_date('d/m/Y');
            ?>
                    <div class='col-sm-4' style='margin-bottom: 25px;'>
                        <div class='card h-100'>
                            <img style="object-fit: cover;" src='<?php echo get_field('imagen', $post_id) ?  esc_url(get_field('imagen', $post_id)['url']) : '' ?>' class='card-img-top mx-auto' alt='imagen' width='50' height='270'>
                            <div class='card-body'>
                                <p class='card-text'><small class='text-muted'>
                                        <?php echo $fecha_publicacion_post; ?> |
                                        <?php echo get_field('lugar', $post_id); ?>
                                    </small></p>
                                <h5 class='card-title'>
                                    <?php echo get_field('titulo', $post_id); ?>
                                </h5>

                            </div>
                            <div class='card-footer bg-transparent' style='border: none;'>

                                <a href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>">
                                    <p class='text-lg-end'>Leer nota <i class='bi bi-arrow-right'></i></p>
                                </a>

                            </div>
                        </div>

                    </div>

            <?php
                }
                wp_reset_postdata();
            } else {
                echo 'No hay registro(s).';
            }; ?>
        </div>
    </div>
<?php endif;
