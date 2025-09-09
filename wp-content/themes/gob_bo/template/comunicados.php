<?php
/*
 * Template Name: Comunicados
 */
$titulo_widget = isset($args['titulo']) ? $args['titulo'] : '';
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';

$post_type = 'comunicados';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => 6,
    'fields' => 'ids'
);
$posts_query = new WP_Query($args);
$the_slug = 'lista-comunicados-page';
$args = array(
    'name'           => $the_slug,
    'post_type'      => 'page',
    'post_status'    => 'publish',
    'posts_per_page' => 1
);
$posts_comunicados = get_posts($args);
$post_id_comunicados = count($posts_comunicados) > 0 ? $posts_comunicados[0]->ID : '';
if (count($posts_comunicados) == 0) {
    // Datos de la nueva página para lista de comunicados
    $page_data = array(
        'post_name' => 'lista-comunicados-page',
        'post_title'    => 'Página comunicados (Template)',
        'post_content'  => '',
        'post_status'   => 'publish',
        'post_type'     => 'page',
        'post_author'   => 1,
        'page_template' => 'template/lista-comunicados.php',
    );
    $page_id = wp_insert_post($page_data);
    if (!is_wp_error($page_id)) {
        $post_id_comunicados = $page_id;
    }
}

// Link para página de lista de comunicados
$enlacePaginaNotasPrensa = get_permalink($post_id_comunicados);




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
            <a href="<?php echo esc_url($enlacePaginaNotasPrensa) ?? '#'; ?>" class='text-lg-end'>
            <?php echo $mensaje_boton_widget ?> <i class='bi bi-arrow-right'></i>
            </a>
        </div>

        <div class="row  mx-auto my-2 justify-content-center otro">
            <div style="display: flex;" id="comunicadosCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="position-relative mx-2">
                    <a class="position-absolute top-50 start-50 translate-middle" href="#comunicadosCarousel" role="button" data-bs-slide="prev">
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
                            $post_data[$post_id] = array(
                                'titulo' => get_field('titulo', $post_id),
                                'resumen' => get_field('resumen', $post_id),
                                'fecha' => get_field('fecha', $post_id),
                                'lugar' => get_field('lugar', $post_id),
                                'contenido' => get_field('contenido', $post_id),
                                'archivo' => get_field('archivo_pdf', $post_id)

                            );
                    ?>
                            <div class="carousel-item <?php echo $bandera ? 'active' : '' ?> mt-2">
                                <div class="col-md-4 col-lg-3">
                                    <div class='card mx-2 p-0 mb-2' style="max-height: 220px;min-height: 220px;">
                                        <div class='card-body'>
                                            <p class='card-text'>
                                                <small>
                                                    <?php echo get_field('fecha', $post_id); ?> |
                                                    <?php echo get_field('lugar', $post_id); ?>
                                                </small>
                                            </p>
                                            <h5 class='card-title' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 2;-webkit-box-orient: vertical;">
                                                <?php echo get_field('titulo', $post_id); ?>
                                            </h5>
                                            <p class='card-text' style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 2;-webkit-box-orient: vertical;">
                                                <?php echo get_field('resumen', $post_id); ?>
                                            </p>
                                            <!-- button ver comunicado en modal -->
                                        </div>
                                        <div class='card-footer bg-transparent' style='border: none;'>
                                            <a href="#">
                                                <p class='text-lg-end ver-comunicado mb-1' data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-post-id="<?php echo $post_id; ?>">Ver comunicado <i class='bi bi-arrow-right'></i></p>
                                            </a>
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
                    <a class="position-absolute top-50 start-50 translate-middle" href="#comunicadosCarousel" role="button" data-bs-slide="next">
                        <i class="bi bi-caret-right-fill"></i>
                    </a>
                </div>
            </div>
        </div>



    </div>



<?php endif; ?>
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 800px;">
        <div id="modal-comunicado" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><strong>Comunicado</strong></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 id="modal-titulo"></h5>
                <div class="contenido-modal" id="modal-contenido" style="white-space: pre-wrap;"></div>
            </div>
            <div class="modal-footer">
                <a href="" target="_blank" id="modal-archivo" class="btn">Descargar <i class="bi bi-file-earmark-pdf-fill"></i></a>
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
    let items = document.querySelectorAll('.otro .carousel .carousel-item')
    items.forEach((el) => {
        const minPerSlide = 4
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
            const titulo = document.getElementById('modal-titulo');
            const contenido = document.getElementById('modal-contenido');
            const archivo = document.getElementById('modal-archivo');

            console.log('OSO ENTRA AQUI MODAL', postId)
            const post = postData[postId];
            titulo.textContent = post.titulo;
            contenido.textContent = post.contenido;
            archivo.setAttribute('href', post.archivo.url);
        });
    });
</script>