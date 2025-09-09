<?php
/*
* Template Name: TABLA - Programas y Proyectos de Inversión
*/

get_header();

$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';
$post_type = 'programa-proyecto'; // tipo de post 

// Construir la consulta principal
$args = array(
    'post_type'      => $post_type,
    's'              => $search_query,
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
    'meta_key'       => 'anio',
    'orderby'        => 'meta_value_num',
    'order'          => 'DESC',
    'meta_query'     => array(
        'relation' => 'OR',
    ),
);

// Agregar meta consulta para `fecha_de_publicacion` si está configurada
if (!empty($gestion_query) && $gestion_query != '0') {
    $args['meta_query'][] = array(
        'key'     => 'fecha_de_publicacion',
        'value'   => $gestion_query,
        'compare' => 'LIKE',
    );
}


if (!empty($_GET['estado'])) {
    $args['meta_query'][] = array(
        'key'     => 'estado',
        'value'   => $_GET['estado'],
        'compare' => 'LIKE',
    );
}

if (isset($_GET['sisin']) && !empty($_GET['sisin'])) {
    $args['meta_query'][] = array(
        'key' => 'codigo',
        'value' => sanitize_text_field($_GET['sisin']),
        'compare' => 'LIKE'
    );
}


if (isset($_GET['descripcion']) && !empty($_GET['descripcion'])) {
    $args['meta_query'][] = array(
        'key' => 'nombre',
        'value' => sanitize_text_field($_GET['descripcion']),
        'compare' => 'LIKE'
    );
    $args['meta_query'][] = array(
        'key' => 'descripcion',
        'value' => sanitize_text_field($_GET['descripcion']),
        'compare' => 'LIKE'
    );
}


// Realizar la consulta principal
$posts_query = new WP_Query($args);

// Obtener años únicos de la base de datos basados en `anio`
global $wpdb;
$years = $wpdb->get_col("
    SELECT DISTINCT meta_value 
    FROM {$wpdb->postmeta} 
    INNER JOIN {$wpdb->posts} ON {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
    WHERE {$wpdb->posts}.post_type = '$post_type' 
    AND {$wpdb->postmeta}.meta_key = 'anio' 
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
                <form id="form_programas_proyectos" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 py-3">

                        <!-- Filtro Nombre -->

                        <div class="col-12 col-md-auto">
                            <label for="filtroTituloId" class="icono-color form-label fw-semibold">Nombre</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroTituloId" name="descripcion" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['descripcion']) ? esc_attr($_GET['descripcion']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form_programas_proyectos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>
                        <!-- Filtro Cósdigo SISIN -->

                        <div class="col-12 col-md-auto">
                            <label for="filtroCodigoId" class="icono-color form-label fw-semibold">Código SISIN</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroCodigoId" name="sisin" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['sisin']) ? esc_attr($_GET['sisin']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroCodigoId', 'form_programas_proyectos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Filtro Estado -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroAnioId" class="icono-color form-label fw-semibold">Estado</label>
                            <select id="filtroAnioId" name="estado" class="form-select fondo-default texto-default">
                                <option value="" selected>Seleccionar estado</option>
                                <option value="1" <?php selected(isset($_GET['estado']) && $_GET['estado'] == 1); ?>>
                                    Ejecutado
                                </option>
                                <option value="0" <?php selected(isset($_GET['estado']) && $_GET['estado'] == 0); ?>>
                                    Sin Ejecutar
                                </option>
                            </select>
                        </div>

                        <!-- Botón de Búsqueda -->
                        <div class="col-12 col-md-auto">
                            <button class="btn boton text-white">Buscar en esta categoría <i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="titulo-columna" scope="col">Nro</th>
                                <th class="titulo-columna" scope="col">Código SISIN</th>
                                <th class="titulo-columna">Nombre</th>
                                <th class="titulo-columna">Descripción</th>
                                <th class="titulo-columna" scope="col">Monto de Inversión</th>
                                <th class="titulo-columna" scope="col">Estado</th>
                                <th class="titulo-columna" scope="col">Enlace a sistema</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($posts_query->have_posts()) {
                                $index = 1;
                                while ($posts_query->have_posts()) {
                                    $posts_query->the_post();
                                    $post_id = get_the_ID();
                                    $nro = $index + ((max(1, get_query_var('paged')) - 1)  * 10);
                                    $index++;
                                    // Validar y obtener campos personalizados
                                    $codigo = get_field('codigo', $post_id) ?: 'Sin código';
                                    $nombre = get_field('nombre', $post_id) ?: 'Sin nombre';
                                    $descripcion = get_field('descripcion', $post_id) ?: 'Sin descripción';
                                    $monto = get_field('monto_de_inversion', $post_id) ?: '0';
                                    $estado = get_field('estado', $post_id);
                                    $enlace = get_field('enlace', $post_id);

                                    echo '<tr>';
                                    echo '<td>' . esc_html($nro) . '</td>';
                                    echo '<td>' . esc_html($codigo) . '</td>';
                                    echo '<td>' . esc_html($nombre) . '</td>';
                                    echo '<td>' . esc_html($descripcion) . '</td>';
                                    echo '<td>' . esc_html($monto) . '</td>';
                                    echo '<td>' . ($estado ? 'Ejecutado' : 'No ejecutado') . '</td>';
                            ?>
                                    <td>
                                        <?php if (!empty($enlace['url'])): ?>
                                            <a href="<?php echo esc_url($enlace['url']); ?>" target="_blank" class="texto-default">
                                                <i class="bi bi-box-arrow-up-right"></i>
                                                <?php echo strlen($enlace['title']) > 1 ? $enlace['title'] : 'Ver enlace' ?>

                                            </a>
                                        <?php endif; ?>
                                    </td>
                                <?php

                                    echo '</tr>';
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
                            'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                            'format'    => '?paged=%#%',
                            'total'     => $posts_query->max_num_pages,
                            'current'   => max(1, get_query_var('paged')),
                            'show_all'  => false,
                            'end_size'  => 1,
                            'mid_size'  => 2,
                            'prev_next' => true,
                            'prev_text' => __('&laquo; Anterior'),
                            'next_text' => __('Siguiente &raquo;'),
                            'type'      => 'array',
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