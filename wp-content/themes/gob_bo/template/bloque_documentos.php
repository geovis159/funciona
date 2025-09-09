<?php
/*
* Template Name: TABLA - Documentos
*/


$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';

$titulo_widget = $args['titulo'];
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';
$etiqueta_widget = $args['etiqueta'];
$cantidad = isset($args['cantidad']) ? $args['cantidad'] : 6;


$post_type = 'documentos'; // tipo de post 

$args = array(
    'post_type'      => $post_type,
    's'              => isset($search_query) ? $search_query : '',
    'posts_per_page' => $cantidad,
    'post_status'    => 'publish',
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
    'meta_key'       => 'anio',
    'orderby'        => 'meta_value_num',
    'order'          => 'DESC',
);

if (isset($_GET['titulo']) && !empty($_GET['titulo'])) {
    // $args['s'] = sanitize_text_field($_GET['titulo']);
    $args['meta_query'][] = array(
        'key' => 'descripcion',
        'value' => sanitize_text_field($_GET['titulo']),
        'compare' => 'LIKE'
    );
}

if (!empty($_GET['anio'])) {
    $args['meta_query'][] = array(
        'key'     => 'anio',
        'value'   => $_GET['anio'],
        'compare' => 'LIKE',
    );
}

if ($etiqueta_widget != -1) {
    $args = array_merge(
        $args,
        array(
            'tax_query' => array(
                array(
                    'taxonomy' => 'tipo_documento',
                    'terms' => array($etiqueta_widget),
                )
            )
        )
    );
}

$posts_query = new WP_Query($args);

// Obtener años únicos de la base de datos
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
<div class="container p-4">
    <div class="row">
        <div class="col-12 col-md-12">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h4>
                    <?php echo $titulo_widget ?>
                </h4>



                <form id="form-buscar_documentos" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 pb-3">

                        <!-- Filtro Año -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroAnioId" class="icono-color form-label fw-semibold">Año</label>
                            <select id="filtroAnioId" name="anio" class="form-select fondo-default texto-default">
                                <option value="" selected>Seleccionar año</option>
                                <?php foreach ($years as $year): ?>


                                    <option value="<?php echo esc_attr($year); ?>" <?php selected(isset($_GET['anio']) && $_GET['anio'] == $year); ?>>
                                        <?php echo esc_html($year); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Filtro Titulo -->

                        <div class="col-12 col-md-auto">
                            <label for="filtroTituloId" class="icono-color form-label fw-semibold">Descripción</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroTituloId" placeholder="Buscar por descripción" name="titulo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_documentos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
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
                                <th class="titulo-columna" scope="col">Año</th>
                                <th class="titulo-columna">Descripción</th>
                                <th class="titulo-columna" scope="col">Documento</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($posts_query->have_posts()) {
                                while ($posts_query->have_posts()) {
                                    $posts_query->the_post();
                                    $post_id = get_the_ID();

                                    $anio = get_field('anio', $post_id);
                                    $descripcion = get_field('descripcion', $post_id);
                                    $documento = get_field('documento', $post_id)
                            ?>
                                    <tr>
                                        <td><?php echo $anio; ?></td>
                                        <td><?php echo $descripcion; ?></td>
                                        <td>
                                            <ul class="list-unstyled">
                                                <li><a href="<?php echo esc_url($documento['url']); ?>" target="_blank"><i class="bi bi-file-earmark-pdf icono-pdf"></i> Descargar archivo</a></li>
                                            </ul>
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