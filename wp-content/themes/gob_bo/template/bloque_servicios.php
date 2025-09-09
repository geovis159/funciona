<?php
$titulo_widget = $args['titulo'];
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';
$etiqueta_widget = $args['etiqueta'];
$cantidad = isset($args['cantidad']) ? $args['cantidad'] : 6;
$enlace_pagina = isset($args['page_id']) ? get_permalink($args['page_id']) : '';



$post_type = 'servicio';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $cantidad,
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
                    'taxonomy' => 'tipo_servicio',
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



        <div class="row mt-2">
            <?php
            if ($posts_query->have_posts()) :
                while ($posts_query->have_posts()) :
                    $posts_query->the_post();
                    $post_id = get_the_ID();
                    $titulo = get_field('titulo', $post_id);
                    $descripcion = get_field('descripcion', $post_id);
                    $icono = get_field('icono', $post_id);

                    $enlace_pagina = isset(get_field('enlace_item', $post_id)['url']) ? get_field('enlace_item', $post_id)['url'] :  get_permalink($post_id);
                    $target =  isset(get_field('enlace_item', $post_id)['target']) ?  get_field('enlace_item', $post_id)['target'] : '';

            ?>
                    <div class=' col-12 col-sm-6 col-md-4 g-4'>
                        <a style="text-decoration: none;" id='servicios-card' href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>" target="<?php echo $target ?>">
                            <div class='card  h-100 p-2  texto-default' style='border-radius: 20px;'>
                                <div class='card-body '>
                                    <div class='row align-items-center g-0'>
                                        <div class="col-10 col-sm-9 justify-content-center">
                                            <p class="titulo"><?php echo esc_html($titulo); ?></p>
                                            <div class="anuncio" style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;"><?php echo esc_html($descripcion); ?></div>

                                        </div>
                                        <div class="col-2 col-sm-3 d-flex align-items-center justify-content-center">
                                            <img style="object-fit: contain;" src="<?php echo isset($icono['url']) ? esc_url($icono['url']) : '' ?>" class='text-success img-fluid' width='50' height='50'>

                                        </div>


                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
            <?php
                endwhile;
            else:
                echo '<p>No hay registro(s).</p>';
            endif;
            ?>
        </div>
    </div>
<?php endif;
