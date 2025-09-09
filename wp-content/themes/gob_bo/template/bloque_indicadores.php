<?php
$titulo_widget = $args['titulo'];
$etiqueta_widget = $args['etiqueta'];
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';
$enlace_pagina = isset($args['page_id']) ? get_permalink($args['page_id']) : '';
$post_type = 'indicador';

$args = array(
    'post_type' => $post_type,
    'posts_per_page' => -1,
    'fields' => 'ids',
    // 'tag_id' => $etiqueta_widget,+
);

if ($etiqueta_widget != -1) {
    $args = array_merge(
        $args,
        array(
            'tax_query' => array(
                array(
                    'taxonomy' => 'tipo_indicador',
                    'terms' => array($etiqueta_widget),
                )
            )
        )
    );
}
$numeroRandom = rand(1, 10000);
$posts_query = new WP_Query($args);

if ($posts_query->have_posts()):
?>
    <div class="container py-4 fondo-default">
        <div id="titulos-bloque">

            <div class="row my-2">
                <div id="divider">
                    <hr>
                    <div>
                        <h4><?php echo $titulo_widget ?></h4>
                    </div>
                </div>

            </div>

        </div>

        <div id="indicadoresCarrousel"
            class="texto-default row mx-auto my-2  justify-content-center enlaces<?php echo $numeroRandom ?>">
            <div style="display: flex;" id="carrousel<?php echo $numeroRandom ?>" class="carousel slide"
                data-bs-ride="carousel">
                <div class="position-relative mx-2">
                    <a class="position-absolute top-50 start-50 translate-middle"
                        href="#carrousel<?php echo $numeroRandom ?>" role="button" data-bs-slide="prev">
                        <i class="align-middle bi bi-caret-left-fill"></i>
                    </a>
                </div>
                <div class="carousel-inner" role="listbox">


                    <?php

                    if ($posts_query->have_posts()) {

                        $bandera = true;
                        while ($posts_query->have_posts()) {
                            $posts_query->the_post();
                            $post_id = get_the_ID();
                            $post_time = get_the_time('U'); // timestamp de publicación
                            $current_time = current_time('timestamp'); // timestamp actual, considerando zona horaria de WordPress

                            $diff_in_minutes = round(($current_time - $post_time) / 60);

                            $enlace = isset(get_field('enlace_item', $post_id)['url']) ? get_field('enlace_item', $post_id)['url'] :  get_field('documento', $post_id)['url'];

                    ?>
                            <div class="carousel-item <?php echo $bandera ? 'active' : '' ?> mt-2">
                                <div class='col-12 col-sm-6 col-md-4'>
                                    <a target="_blank" href="<?php echo $enlace ?>">

                                        <div class='card'>
                                            <div class='card-footer bg-transparent' style='border: none;'>
                                                <div class='row justify-content-center'>
                                                    <div class="col-12 col-md-4">
                                                        <img style="object-fit: cover;"
                                                            src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>'
                                                            class='card-img-top mx-auto' alt='imagen' width='auto' height='160px'>
                                                    </div>
                                                    <div class='col-12 col-md-8'>
                                                        <div class="titulo" style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 2;-webkit-box-orient: vertical;">

                                                            <?php echo get_field('titulo', $post_id) ?>
                                                        </div>
                                                        <div class="descripcion pt-2" style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;">

                                                            <?php echo get_field('indicaciones', $post_id) ?>
                                                        </div>

                                                    </div>
                                                    <div class="col-12 col-md-4"></div>
                                                    <div class='col-12 col-md-8 pt-3'>
                                                        <div class="tiempo">
                                                            Actualizado hace <?php echo $diff_in_minutes; ?> mins

                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>


                    <?php
                            $bandera = false;
                        }
                        wp_reset_postdata();
                    } else {
                        echo 'No hay registro(s).';
                    } ?>


                </div>
                <div class="position-relative mx-2">
                    <a class="position-absolute top-50 start-50 translate-middle"
                        href="#carrousel<?php echo $numeroRandom ?>" role="button" data-bs-slide="next">
                        <i class="bi bi-caret-right-fill"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
<?php endif; ?>

<script>
    <?php echo 'var postData' . json_encode($numeroRandom); ?> = document.querySelectorAll('.enlaces<?php echo json_encode($numeroRandom); ?> .carousel .carousel-item')
    <?php echo 'postData' . json_encode($numeroRandom); ?>.forEach((el) => {
        const minPerSlide = 3
        let next = el.nextElementSibling
        for (var i = 1; i < minPerSlide; i++) {
            if (!next) {
                next = <?php echo 'postData' . json_encode($numeroRandom); ?>[0]
            }
            let cloneChild = next.cloneNode(true)
            el.appendChild(cloneChild.children[0])
            next = next.nextElementSibling
        }
    })
</script>