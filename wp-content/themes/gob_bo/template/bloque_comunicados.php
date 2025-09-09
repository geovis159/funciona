<?php

$titulo_widget = isset($args['titulo']) ? $args['titulo'] : '';
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';
$enlace_pagina = isset($args['page_id']) ? get_permalink($args['page_id']) : '';
$cantidad = isset($args['cantidad']) ? $args['cantidad'] : 6;

$post_type = 'comunicados';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $cantidad,
    'fields' => 'ids'
);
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
        <div class="texto-default mt-3 justify-content-center comunicados">
            <div style="display: flex;" id="comunicadosCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="position-relative mx-2">
                    <a class="position-absolute top-50 start-50 translate-middle" href="#comunicadosCarousel" role="button" data-bs-slide="prev">
                        <i class="align-middle bi bi-caret-left-fill"></i>
                    </a>
                </div>
                <div class="carousel-inner row row-cols-md-4 row-cols-lg-5" role="listbox">
                    <?php

                    if ($posts_query->have_posts()) {
                        $bandera = true;
                        $index = 0;
                        while ($posts_query->have_posts()) {

                            $posts_query->the_post();
                            $post_id = get_the_ID();
                            $post_data[$index] = array(
                                'titulo' => get_field('titulo', $post_id),
                                'resumen' => get_field('resumen', $post_id),
                                'fecha' => get_field('fecha', $post_id),
                                'lugar' => get_field('lugar', $post_id),
                                // 'contenido' => get_field('contenido', $post_id),
                                'contenido' => get_post_field('post_content', $post_id),
                                'archivo' => get_field('archivo_pdf', $post_id)

                            );
                            $contenido = $posts_query->post_content;

                    ?>
                            <div class="carousel-item <?php echo $bandera ? 'active' : '' ?> mt-2">
                                <div class="col">
                                    <div class='card mx-2 p-0 mb-2' style="max-height: 134px;min-height: 134px;">
                                        <div class='card-body pb-0'>
                                            <p class='card-text ver-comunicado'>
                                                <small>
                                                    <?php echo get_field('fecha', $post_id); ?> |
                                                    <?php echo get_field('lugar', $post_id); ?>
                                                </small>
                                            </p>
                                            <div class='card-title titulo' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 2;-webkit-box-orient: vertical;">
                                                <?php echo get_field('titulo', $post_id); ?>
                                            </div>

                                            <!-- button ver comunicado en modal -->
                                        </div>
                                        <div class='card-footer mt-0 pt-0 bg-transparent' style='border: none;'>
                                            <a href="#">
                                                <p class='text-lg-end ver-comunicado mb-1' data-bs-toggle="modal" data-bs-target="#modalComunicado" data-post-id="<?php echo $index; ?>">Ver comunicado <i class='bi bi-arrow-right'></i></p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                            $bandera = false;
                            $index++;
                        }
                        wp_reset_postdata();
                    } else {
                        echo 'No hay registro(s).';
                    } ?>


                </div>
                <div class="position-relative mx-2">
                    <a class="position-absolute top-50 start-50 translate-middle" href="#comunicadosCarousel" role="button" data-bs-slide="next">
                        <i class="bi bi-caret-right-fill"></i>
                    </a>
                </div>
            </div>
        </div>



    </div>



<?php endif; ?>


<div class="modal fade" id="modalComunicado" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="modalComunicadoLabel" aria-hidden="true">
    <div class=" modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 800px;">
        <div id="modal-comunicado" class="fondo-default modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalComunicadoLabel">
                    <strong>Comunicado</strong>
                </h5>
                <button type="button" class="texto-default btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <div style="display: flex;">
                    <a class="floating-button" style="left: 0px;" onclick="anteriorComunicadoModal()"
                        href="#comunicadosCarousel" role="button" data-bs-slide="prev">
                        <i class="bi bi-caret-left-fill icono-color"></i>
                    </a>
                    <div class="">

                        <div class="mt-2 " style="margin-left: 26px;margin-right: 26px;">
                            <h5 class="text-center" id="modal-titulo"></h5>
                            <div class="contenido-modal texto-default" id="modal-contenido">
                            </div>
                        </div>

                    </div>
                    <a class="floating-button" style="right: 0px;" href="#comunicadosCarousel"
                        onclick="siguienteComunicadoModal()" role="button" data-bs-slide="next">
                        <i class="bi bi-caret-right-fill icono-color"></i>
                    </a>
                </div>
            </div>

            <div class="modal-footer">
                <a href="" target="_blank" id="modal-archivo" class="btn">Descargar
                    <i class="bi bi-file-earmark-pdf-fill icono-color"></i>
                </a>
            </div>

        </div>
    </div>
</div>

<?php
// Imprimir los datos de todas las publicaciones como un objeto JavaScript
echo '<script>';
echo 'const postData = ' . json_encode($post_data) . ';';
echo '</script>';
?>

<script>
    let items = document.querySelectorAll('.comunicados .carousel .carousel-item')
    var width = window.innerWidth;
    let currentComunicado = 1;
    const titulo = document.getElementById('modal-titulo');
    const contenido = document.getElementById('modal-contenido');
    const archivo = document.getElementById('modal-archivo');
    items.forEach((el) => {
        const minPerSlide = width > 992 ? 5 : 4
        let next = el.nextElementSibling
        for (var i = 1; i < minPerSlide; i++) {
            if (!next) {
                next = items[0]
            }
            let cloneChild = next.cloneNode(true)
            el.appendChild(cloneChild.children[0])
            next = next.nextElementSibling
        }
    })
    document.querySelectorAll('.ver-comunicado').forEach(item => {
        item.addEventListener('click', event => {
            const postId = item.getAttribute('data-post-id');
            this.currentComunicado = postId;
            const post = postData[postId];
            actualizarModal(post)
        });
    });

    function actualizarModal(post) {
        titulo.textContent = post.titulo;
        contenido.innerHTML = post.contenido;
        archivo.setAttribute('href', post.archivo.url);
    }
    document.querySelectorAll('.ver-comunicado').forEach(item => {
        item.addEventListener('click', event => {
            const postId = item.getAttribute('data-post-id');

            this.currentComunicado = postId;
            const post = postData[postId];
            actualizarModal(post)
        });
    });

    function siguienteComunicadoModal() {

        currentComunicado = (parseInt(currentComunicado) + 1) % postData.length

        const post = postData[currentComunicado];
        actualizarModal(post)
    }

    function anteriorComunicadoModal() {
        currentComunicado = (parseInt(currentComunicado) - 1 + postData.length) % postData.length
        const post = postData[currentComunicado];
        actualizarModal(post)
    }




    jQuery(document).ready(function() {

        <?php if (get_theme_mod('modal_comunicados')): ?>
            actualizarModal(postData[0])
            jQuery("#modalComunicado").modal('show');
        <?php endif; ?>

    });
</script>