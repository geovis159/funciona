<?php
$titulo_widget = isset($args['titulo']) ? $args['titulo'] : '';
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';
$enlace_pagina = isset($args['page_id']) ? get_permalink($args['page_id']) : '';
$cantidad = isset($args['cantidad']) ? $args['cantidad'] : 6;



$post_type = 'herramienta';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $cantidad,
    'fields' => 'ids'
);

$numeroRandom = rand(1, 10000);
$posts_query = new WP_Query($args);

if ($posts_query->have_posts()):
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

        <div id="herramientasCarrousel" class="texto-default row mx-auto my-2 justify-content-center herramientas<?php echo $numeroRandom ?>">
            <div style="display: flex;" id="h_carrousel<?php echo $numeroRandom ?>" class="carousel slide" data-bs-ride="carousel">
                <div class="position-relative mx-2">
                    <a class="position-absolute top-50 start-50 translate-middle" href="#h_carrousel<?php echo $numeroRandom ?>" role="button" data-bs-slide="prev">
                        <i class="align-middle bi bi-caret-left-fill"></i>
                    </a>
                </div>
                <div
                    class="carousel-inner" role="listbox">


                    <?php

                    if ($posts_query->have_posts()) {

                        $bandera = true;
                        while ($posts_query->have_posts()) {
                            $posts_query->the_post();
                            $post_id = get_the_ID();
                    ?>
                            <div class="carousel-item <?php echo $bandera ? 'active' : '' ?> mt-2">
                                <div class='col-6 col-sm-3'>
                                    <div class='card fondo-default' style="border: 1px;">
                                        <div class='card-body text-center'>
                                            <img style="object-fit: contain;" src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='card-img-top mx-auto' alt='imagen' width='50' height='270'>
                                        </div>
                                        <div class='card-footer bg-transparent' style='border: none;'>
                                            <div class='row justify-content-center'>
                                                <div class='col-auto px-0'>
                                                    <a style="display: flex;" href="<?php echo esc_url(get_field('enlace_item', $post_id)['url']) ?? '#'; ?>" target="_blank">
                                                        <p
                                                            class='card-text px-0'><?php echo get_field('enlace_texto', $post_id); ?>
                                                        </p>
                                                        <i class='px-2 mb-2 bi bi-box-arrow-up-right'></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
                    <a class="position-absolute top-50 start-50 translate-middle" href="#h_carrousel<?php echo $numeroRandom ?>" role="button" data-bs-slide="next">
                        <i class="bi bi-caret-right-fill"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
<?php endif; ?>

<script>
    <?php echo 'var postData' . json_encode($numeroRandom); ?> = document.querySelectorAll('.herramientas<?php echo json_encode($numeroRandom); ?> .carousel .carousel-item')
    <?php echo 'postData' . json_encode($numeroRandom); ?>.forEach((el) => {
        const minPerSlide = 4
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