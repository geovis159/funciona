<?php
/*
* Template Name: Lista template - Comunicados
*/

get_header();

$posts_por_pagina = 10;
$pagina_actual = (get_query_var('paged')) ? get_query_var('paged') : 1;

$post_type = 'comunicados';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => $posts_por_pagina,
    'paged' => $pagina_actual,
    'post_status' => 'publish',
    'orderby'   => 'date', // Ordenar por fecha de publicación
    'order'     => 'DESC' // Orden descendente (más reciente primero)

);



if (isset($_GET['texto']) && !empty($_GET['texto'])) {
    // $args['s'] = sanitize_text_field($_GET['texto']);
    $args['meta_query']['relation'] = 'OR';
    $args['meta_query'][] = array(
        'key' => 'titulo',
        'value' => sanitize_text_field($_GET['texto']),
        'compare' => 'LIKE'
    );
    $args['meta_query'][] = array(
        'key' => 'resumen',
        'value' => sanitize_text_field($_GET['texto']),
        'compare' => 'LIKE'
    );
}
// Filtro de rango de fechas
if (!empty($_GET['fecha_desde'])) {
    $meta_query[] = array(
        'key' => 'fecha',
        'value' => $_GET['fecha_desde'],
        'compare' => '>=',
        'type' => 'DATE',
    );
}
if (!empty($_GET['fecha_hasta'])) {
    $meta_query[] = array(
        'key' => 'fecha',
        'value' => $_GET['fecha_hasta'],
        'compare' => '<=',
        'type' => 'DATE',
    );
}
// Agregar meta_query al query principal
if (!empty($meta_query)) {
    $args['meta_query'] = $meta_query;
}


$posts_query = new WP_Query($args);


$post_data = []
?>

<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container py-4 fondo-default list-comunicado " id="comunicado">
    <div class="row" style='margin-bottom: 25px;'>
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

    </div>

    <form id="form-buscar_comunicado" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
        <div
            class="row align-items-end gy-3 py-3">

            <!-- Filtro Fecha Desde -->
            <div class="col-12 col-md-auto">
                <label for="fechaDesde" class="icono-color form-label fw-semibold">Fecha Desde</label>

                <div class="input-group texto-default" style="display: flex !important; ">

                    <input type="date" id="fechaDesde" name="fecha_desde" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha_desde']) ? esc_attr($_GET['fecha_desde']) : ''; ?>">
                    <button style="cursor: pointer;" onclick="resetarFormulario('fechaDesde', 'form-buscar_comunicado' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                </div>
            </div>

            <!-- Filtro Fecha Hasta -->
            <div class="col-12 col-md-auto">
                <label for="fechaHasta" class="icono-color form-label fw-semibold">Fecha Hasta</label>

                <div class="input-group texto-default" style="display: flex !important; ">

                    <input type="date" id="fechaHasta" name="fecha_hasta" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha_hasta']) ? esc_attr($_GET['fecha_hasta']) : ''; ?>">
                    <button style="cursor: pointer;" onclick="resetarFormulario('fechaHasta', 'form-buscar_comunicado' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                </div>
            </div>
            <!-- Filtro Titulo -->

            <div class="col-12 col-md-auto">
                <label for="filtroTituloId" class="icono-color form-label fw-semibold">Nombre o Descripción</label>

                <div class="input-group texto-default" style="display: flex !important; ">

                    <input type="text" id="filtroTituloId" name="texto" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['texto']) ? esc_attr($_GET['texto']) : ''; ?>">
                    <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_comunicado' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                </div>
            </div>
            <!-- Botón de Búsqueda -->
            <div class="col-12 col-md-auto">
                <button class="btn boton text-white">Buscar comunicados
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
    </form>

    <?php if ($posts_query->have_posts()) { ?>
        <div class="row">
            <?php
            while ($posts_query->have_posts()) {
                $posts_query->the_post();
                $post_id = get_the_ID();
                $archivo = get_field('archivo_pdf', $post_id);
                $url_archivo = isset($archivo['url']) ? $archivo['url'] : '#';
                $post_data[$post_id] = array(
                    'titulo' => get_field('titulo', $post_id),
                    'resumen' => get_field('resumen', $post_id),
                    'fecha' => get_field('fecha', $post_id),
                    'lugar' => get_field('lugar', $post_id),
                    'contenido' => get_post_field('post_content', $post_id),
                    'archivo' => get_field('archivo_pdf', $post_id)
                );

            ?>
                <div class='col-sm-12'>
                    <div class='card' style='margin-bottom: 25px;'>
                        <div class='card-body '>
                            <p class='card-text'><small class='texto-default text-muted'><?php echo get_field('fecha', $post_id); ?> | <?php echo get_field('lugar', $post_id); ?></small></p>
                            <h5 class='card-title'><?php echo get_field('titulo', $post_id); ?></h5>
                            <p class="resumen card-text "><?php echo get_field('resumen', $post_id); ?></p>
                        </div>
                        <div class='card-footer bg-transparent' style='border: none;'>
                            <div class="d-flex justify-content-end">
                                <a href="<?php echo $url_archivo; ?>" class="btn" role="button" style='border: none;' target="_blank">
                                    <p>Descargar PDF <i class="bi bi-download"></i></p>
                                </a>
                                <a href="#" class="btn" role="button" style='border: none;'>
                                    <p class='text-lg-end lista-comunicado' data-bs-toggle="modal" data-bs-target="#listaComunicado" data-post-id="<?php echo $post_id; ?>">Ver comunicado
                                        <i class='bi bi-arrow-right'></i>
                                    </p>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="row">
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center custom-pagination">
                    <?php
                    $pagination_args = array(
                        'base'         => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format'       => '?paged=%#%',
                        'total'        => $posts_query->max_num_pages,
                        'current'      => max(1, get_query_var('paged')),
                        'show_all'     => false,
                        'end_size'     => 1,
                        'mid_size'     => 2,
                        'prev_next'    => true,
                        'prev_text'    => __('Anterior'),
                        'next_text'    => __('Siguiente'),
                        'type'         => 'array',
                        'add_args'     => $_GET,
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
    <?php } else { ?>
        <p>No hay comunicados disponibles.</p>
    <?php } ?>
</div>


<div id="comunicado">

    <!-- Modal -->
    <div class="modal fade" id="listaComunicado" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="listaComunicadoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 800px;">
            <div id="modal-comunicado" class="fondo-default modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="listaComunicadoLabel"><strong>Comunicado</strong></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0 mb-0">
                    <strong class="text-center">
                        <h5 class=" text-center" id="modal-titulo"></h5>
                    </strong>
                    <div class="contenido-modal texto-default" id="modal-contenido"></div>
                </div>
                <div class="modal-footer pt-0 mt-0">
                    <a href="" target="_blank" id="modal-archivo" class="btn">Descargar <i class="bi bi-file-earmark-pdf-fill"></i></a>
                </div>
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
    document.querySelectorAll('.lista-comunicado').forEach(item => {
        item.addEventListener('click', event => {
            const postId = item.getAttribute('data-post-id');
            const titulo = document.getElementById('modal-titulo');
            const contenido = document.getElementById('modal-contenido');
            const archivo = document.getElementById('modal-archivo');

            const post = postData[postId];
            titulo.textContent = post.titulo;
            contenido.innerHTML = post.contenido;
            archivo.setAttribute('href', post.archivo.url);
        });
    });
</script>



<?php
get_footer();
?>