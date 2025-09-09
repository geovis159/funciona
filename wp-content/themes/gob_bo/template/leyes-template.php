<?php


get_header();

$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';
$post_type = 'ley'; // tipo de post 

$args = array(
    'post_type'      => $post_type,
    's'              => isset($search_query) ? $search_query : '',
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1
);
if ($gestion_query != '0') {

    $args['meta_query'] = array(
        array(
            'key' => 'fecha_de_publicacion',
            'value' => $gestion_query,
            'compare' => 'LIKE',
            'type' => 'numeric',

        ),
    );
}

$posts_query = new WP_Query($args);

// Obteniendo  gestión de publicación mínima para filtro
$meta_key = 'fecha_de_publicacion';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => 1, // Obtener un solo post
    // 'order' => 'ASC',
    'meta_query' => array(
        array(
            'key' => $meta_key,
        ),
    ),
    'orderby' => array(
        'fecha_de_publicacion' => 'ASC', // Obtener la publicación más antigua 
    ),
);
$posts_leyes = get_posts($args, 'OBJECT', '0,1');
$post_id_minima_gestion = count($posts_leyes) > 0 ? $posts_leyes[0]->ID : '';
$gestion_minima = $post_id_minima_gestion != '' ?  intval(explode('/', get_field('fecha_de_publicacion', $post_id_minima_gestion))[2]) : 0;

?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container p-4 fondo-default">

    <div class="row">
        <div class="col-12 col-md-12">

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php the_title('<h1 class="titulo-pagina">', '</h1>');
                if ($gestion_minima != 0) :
                ?>
                    <form id="form-buscar" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                        <div class="row align-items-end gy-3 py-3">
                            <div class="col-12 col-md-auto">
                                <label for="filtroTituloId" class="icono-color form-label fw-semibold">Título</label>
                                <div style="border-radius: 6px;" class="input-group border border-1">

                                    <input id="filtroTituloId" type="search" value="<?php echo $search_query; ?>" name="b" class="form-control border border-0 fondo-default icono-color " placeholder="Buscar...">

                                </div>
                            </div>
                            <div class="col-12 col-md-auto">

                                <label for="filtroGestionId" class="icono-color form-label fw-semibold">Gestión</label>
                                <select id="filtroGestionId" class="icono-color  form-select fondo-default" name="g" aria-label="Default select example">
                                    <option value="0">Seleccionar gestión</option>
                                    <?php
                                    while ($gestion_minima <= intval(date('Y'))) {
                                        echo '<option ' . ($gestion_minima . '' == $gestion_query ? 'selected' : '') . ' value="' . $gestion_minima . '">' . $gestion_minima . '</option>';
                                        $gestion_minima++;
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-auto">
                                <button class="btn boton text-white">Buscar <i class="bi bi-search"></i></button>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="titulo-columna" scope="col">Título </th>
                                <th class="titulo-columna" scope="col">Descripción</th>
                                <th class="titulo-columna">Fecha </th>
                                <th class="titulo-columna" scope="col">Descargar</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            // Verificar si se encontraron posts del tipo especificado
                            if ($posts_query->have_posts()) {
                                // Iterar sobre los IDs de los posts
                                while ($posts_query->have_posts()) {
                                    $posts_query->the_post();
                                    // Obtener el ID del post y mostrarlo
                                    $post_id = get_the_ID();

                                    //Obtener la información  vinculada al POST 
                                    $titulo = get_field('titulo', $post_id);
                                    $descripcion = get_field('descripcion', $post_id);
                                    $fecha_de_publicacion = get_field('fecha_de_publicacion', $post_id);
                                    $field_value4 = get_field('descargar', $post_id);
                                    $url_final = isset($field_value4['url']) ? $field_value4['url'] : '#';

                            ?>
                                    <tr>
                                        <td><?php echo $titulo ?></td>
                                        <td><?php echo $descripcion ?></td>
                                        <td><?php echo $fecha_de_publicacion ?></td>
                                        <th scope="row">
                                            <a href="<?php echo $url_final ?>" target="_blank">
                                                <i class="bi bi-file-earmark-pdf icono-pdf"></i>
                                            </a>
                                        </th>
                                    </tr>
                                <?php
                                }
                                // Restaurar datos de la consulta original de WordPress
                                wp_reset_postdata();
                            } else {
                                ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 fw-semibold">No se encontraron registros</td>
                                </tr>
                            <?php
                                // echo 'No se encontraron ' . $post_type . '.';
                            }
                            ?>


                        </tbody>
                    </table>
                </div>

                <nav aria-label="...">
                    <ul class="custom-pagination pagination justify-content-center">
                        <?php
                        $pagination_args = array(
                            'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                            'format' => '?paged=%#%',
                            'total' => $posts_query->max_num_pages,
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

            </article><!-- #post-<?php the_ID(); ?> -->
        </div>
    </div>
</div>



<?php
get_footer();
