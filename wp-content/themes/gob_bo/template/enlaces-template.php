<?php

get_header();

$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';
$post_type = 'enlace'; // tipo de post 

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

// Obtener la gestión de publicación mínima para el filtro
$meta_key = 'fecha_de_publicacion';
$args = array(
    'post_type'      => $post_type,
    's'              => $search_query,
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
    'meta_query'     => array(
        'relation' => 'AND',
    ),
);

if (!empty($gestion_query) && $gestion_query != '0') {
    $args['meta_query'][] = array(
        'key'     => 'fecha_de_publicacion',
        'value'   => $gestion_query,
        'compare' => 'LIKE',
        'type'    => 'numeric',
    );
}

if (!empty($_GET['tipo'])) {
    $args['meta_query'][] = array(
        'key'     => 'tipo',
        'value'   => $_GET['tipo'],
        'compare' => 'LIKE',
    );
}

$posts_query = new WP_Query($args);
global $wpdb;
$post_type = 'enlace';
$tipos = $wpdb->get_col("
    SELECT DISTINCT meta_value 
    FROM {$wpdb->postmeta} 
    INNER JOIN {$wpdb->posts} ON {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
    WHERE {$wpdb->posts}.post_type = '$post_type' 
    AND {$wpdb->postmeta}.meta_key = 'tipo' 
    AND {$wpdb->posts}.post_status = 'publish'
    ORDER BY meta_value DESC
");
?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container p-4 fondo-default">
    <div class="row">
        <div class="col-12 col-md-12">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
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

                <form id="form-buscar_enlace" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 py-3">

                        <!-- Filtro Tipo -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroTipoId" class="icono-color form-label fw-semibold">Tipo</label>
                            <select id="filtroTipoId" name="tipo" class="form-select fondo-default texto-default">
                                <option value="" disabled selected>Seleccione una opcion</option>
                                <?php foreach ($tipos as $tipo): ?>
                                    <option value="<?php echo esc_attr($tipo); ?>" <?php selected(isset($_GET['tipo']) && $_GET['tipo'] == $tipo); ?>>
                                        <?php echo esc_html($tipo); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Botón de Búsqueda -->
                        <div class="col-12 col-md-auto">
                            <button class="btn boton text-white">Buscar en esta categoria <i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </form>


                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="titulo-columna" scope="col">Entidad/Servicio</th>
                                <th class="titulo-columna" scope="col">Tipo</th>
                                <th class="titulo-columna">Enlace</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($posts_query->have_posts()) {
                                while ($posts_query->have_posts()) {
                                    $posts_query->the_post();
                                    $post_id = get_the_ID();

                                    // Obtener la información vinculada al post
                                    $entidad_servicio = get_field('entidad_servicio', $post_id);
                                    $tipo = get_field('tipo', $post_id);
                                    $field_value4 = get_field('url', $post_id);
                                    $url_final = isset($field_value4['url']) ? $field_value4['url'] : '#';

                            ?>
                                    <tr>
                                        <td><?php echo $entidad_servicio; ?></td>
                                        <td><?php echo $tipo; ?></td>
                                        <td scope="row">
                                            <a href="<?php echo $url_final ?>" target="_blank">
                                                Visitar enlace
                                                <i class="icono-color bi bi-link-45deg"></i>
                                            </a>
                                        </td>


                                    </tr>
                                <?php
                                }
                                wp_reset_postdata();
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 fw-semibold">No se encontraron registros</td>
                                </tr>
                            <?php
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
                                echo "<li class='page-item " . (strpos($link_with_class, 'current') !== false ? 'active' : '') . "'>$link_with_class</li>";
                            }
                        }
                        ?>
                    </ul>
                </nav>
            </article>
        </div>
    </div>
</div>

<?php
get_footer();
?>