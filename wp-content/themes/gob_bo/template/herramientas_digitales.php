<?php
/*
* Template Name: Lista template - Herramientas Digitales
*/
get_header(); // Incluye el header

// Consulta de las herramientas personalizadas
$args = array(
    'post_type' => 'herramienta',
    'posts_per_page' => -1,
    'orderby'   => 'date', // Ordenar por fecha de publicación
    'order'     => 'DESC', // Orden descendente (más reciente primero)
    'meta_query'     => array(
        'relation' => 'OR',
    ),
);
if (isset($_GET['titulo']) && !empty($_GET['titulo'])) {
    // $args['s'] = sanitize_text_field($_GET['titulo']);
    $args['meta_query'][] = array(
        'key' => 'titulo',
        'value' => sanitize_text_field($_GET['titulo']),
        'compare' => 'LIKE'
    );
    $args['meta_query'][] = array(
        'key' => 'enlace_texto',
        'value' => sanitize_text_field($_GET['titulo']),
        'compare' => 'LIKE'
    );
}

$posts_query = new WP_Query($args);
?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<!-- Contenedor principal -->
<div id="servicios" class="container py-4 list-herramienta fondo-default" id="herramienta">
    <div class="row mb-2">
        <!-- Migas de pan -->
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


    <form id="form-herramientas" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
        <div class="row align-items-end gy-3 pb-4">
            <!-- Filtro Titulo -->

            <div class="col-12 col-md-auto">
                <label for="filtroTituloId" class="icono-color form-label fw-semibold">Nombre</label>

                <div class="input-group texto-default" style="display: flex !important; ">

                    <input type="text" id="filtroTituloId" name="titulo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
                    <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-herramientas' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                </div>
            </div>
            <!-- Botón de Búsqueda -->
            <div class="col-12 col-md-auto">
                <button class="btn boton text-white">Buscar en esta categoria <i class="bi bi-search"></i></button>
            </div>
        </div>
    </form>
    <!-- Verifica si hay publicaciones -->
    <?php if ($posts_query->have_posts()) { ?>
        <div class="row">
            <?php
            while ($posts_query->have_posts()) {
                $posts_query->the_post();
                $post_id = get_the_ID();
                $titulo = get_field('titulo', $post_id);
                $descripcion = get_field('descripcion', $post_id);
                $archivo = get_field('enlace', $post_id);
                $url_archivo = isset($archivo) ? $archivo : '#';
                $imagen = get_field('imagen', $post_id);
            ?>

                <div class='col-12 col-md-12 m-2'>
                    <div class='card  h-100 card p-0 ' style='border-radius: 20px;'>
                        <div class='card-body '>
                            <div class='d-flex flex-column flex-md-row align-items-center'>

                                <img class='text-success pe-4' style="object-fit: contain;" src="<?php echo get_field('imagen', $post_id) ?  esc_url(get_field('imagen', $post_id)['url']) : '' ?>" width='75' height='75'>

                                <div class="align-middle pb-2">
                                    <p class="titulo "><?php echo get_field('enlace_texto', $post_id); ?></p>

                                    <div class="texto-default" style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;"><?php echo get_field('descripcion', $post_id); ?></div>
                                </div>
                                <div class="ms-auto align-self-center">

                                    <a target="_blank" class="btn btn-outline-dark  ms-4" style="--bs-btn-color:var(--texto-default);--bs-btn-border-color:var(--primary-main);text-decoration: none;min-width: 180px;" href="<?php echo esc_url(get_field('enlace_item', $post_id)['url']) ?? '#'; ?>">Ir a la herramienta
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


            <?php } ?>
        </div>
    <?php } else { ?>
        <!-- Mensaje si no hay herramientas -->
        <p>No hay herramientas disponibles.</p>
    <?php } ?>

</div>

<?php
get_footer(); // Incluye el footer
?>