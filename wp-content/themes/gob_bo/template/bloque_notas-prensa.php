<?php

$titulo_widget = $args['titulo'];
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';
$cantidad = isset($args['cantidad']) ? $args['cantidad'] : 6;
$etiqueta_widget = $args['etiqueta'];
$enlace_pagina = isset($args['page_id']) ? get_permalink($args['page_id']) : '';


$post_type = 'nota_prensa';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $cantidad,
    'post_status' => 'publish',
    'fields' => 'ids',
    'orderby'   => 'date', // Ordenar por fecha de publicación
    'order'     => 'DESC' // Orden descendente (más reciente primero)
);

if ($etiqueta_widget != -1) {
    $args = array_merge(
        $args,
        array(
            'tax_query' => array(
                array(
                    'taxonomy' => 'tipo_nota',
                    'terms' => array($etiqueta_widget),
                )
            )
        )
    );
}

$posts_query = new WP_Query($args);


if ($posts_query->have_posts()) :
?>
    <div class="container py-3 fondo-default">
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
                                <h5 class='card-title' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;">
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
