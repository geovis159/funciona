<?php
/*
* Template Name: TABLA - Normativa Nacional
*/

get_header();

$taxonomia = isset($_GET['tipo']) ? sanitize_text_field($_GET['tipo']) : '';

$post_type = 'normativa'; // tipo de post 


$meta_key = 'fecha_de_publicacion';
$args = array(
    'post_type'      => $post_type,
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,

    'meta_query'     => array(
        'relation' => 'AND',
    ),
);

// filtrar por taxonomia
if (!empty($taxonomia)) {
    $args['tax_query'] = [
        [
            'taxonomy' => 'tipo_de_normativa_nacional', // La taxonomía personalizada
            'field'    => 'slug',
            'terms'    => $taxonomia
        ]
    ];
}



if (!empty($_GET['tipo_documento'])) {
    $args['meta_query'][] = array(
        'key'     => 'tipo_documento',
        'value'   => $_GET['tipo_documento'],
        'compare' => 'LIKE',
    );
}


if (!empty($_GET['titulo'])) {
    $args['meta_query'][] = array(
        'key'     => 'titulo',
        'value'   => $_GET['titulo'],
        'compare' => 'LIKE',
    );
}

if (!empty($_GET['fecha_desde'])) {
    $args['meta_query'][] = array(
        'key' => 'fecha_de_publicacion',
        'value' => $_GET['fecha_desde'],
        'compare' => '>=',
        'type' => 'DATE',
    );
}

$posts_query = new WP_Query($args);

$tipos = $wpdb->get_col("
    SELECT DISTINCT meta_value 
    FROM {$wpdb->postmeta} 
    INNER JOIN {$wpdb->posts} ON {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
    WHERE {$wpdb->posts}.post_type = '$post_type' 
    AND {$wpdb->postmeta}.meta_key = 'tipo_documento' 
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
                <form id="form-buscar_normativa-externa" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 py-3">

                        <!-- Filtro Tipo -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroTipoId" class="icono-color form-label fw-semibold">Tipo</label>
                            <select id="filtroTipoId" name="tipo_documento" class="form-select fondo-default texto-default">
                                <option value="" selected>Seleccione una opcion</option>
                                <?php foreach ($tipos as $tipo): ?>
                                    <option value="<?php echo esc_attr($tipo); ?>" <?php selected(isset($_GET['tipo_documento']) && $_GET['tipo_documento'] == $tipo); ?>>
                                        <?php echo esc_html($tipo); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>


                        <!-- Filtro Titulo -->

                        <div class="col-12 col-md-auto">
                            <label for="filtroTituloId" class="icono-color form-label fw-semibold">Título</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroTituloId" name="titulo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_normativa-externa' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Filtro Fecha Publicación -->
                        <div class="col-12 col-md-auto">
                            <label for="idFechaPublicacion" class="icono-color form-label fw-semibold">Fecha</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="date" id="idFechaPublicacion" name="fecha_desde" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha_desde']) ? esc_attr($_GET['fecha_desde']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('idFechaPublicacion', 'form-buscar_oportunidades' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>


                        <!-- Botón de Búsqueda -->
                        <div class="col-12 col-md-auto">
                            <button class="btn boton text-white">Buscar en esta categoria <i class="bi bi-search"></i></button>
                        </div>
                        <!-- Filtro de taxonomia -->
                        <?php if (!empty($taxonomia)): ?>
                            <input type="text" hidden name="tipo" class="form-control fondo-default texto-default" value="<?php echo esc_attr($_GET['tipo']); ?>">
                        <?php endif; ?>
                    </div>
                </form>


                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="titulo-columna" scope="col">Nro</th>
                                <th class="titulo-columna" scope="col">Tipo documento</th>
                                <th class="titulo-columna" scope="col">Titulo</th>
                                <th class="titulo-columna" scope="col">Cite o Referencia</th>
                                <th class="titulo-columna">Fecha de publicación</th>
                                <th class="titulo-columna" scope="col">Documento</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($posts_query->have_posts()) {
                                $index = 1;
                                while ($posts_query->have_posts()) {
                                    $posts_query->the_post();
                                    $post_id = get_the_ID();

                                    // Obtener la información vinculada al post
                                    $nro = $index + ((max(1, get_query_var('paged')) - 1)  * 10);
                                    $index++;
                                    $tipo_documento = get_field('tipo_documento', $post_id);
                                    $titulo = get_field('titulo', $post_id);
                                    $descripcion = get_field('descripcion', $post_id);
                                    $fecha_de_publicacion = get_field('fecha_de_publicacion', $post_id);
                                    $documentos = get_post_meta($post_id, '_documentos_normativa_externa', true);

                            ?>
                                    <tr>
                                        <td><?php echo $nro; ?></td>
                                        <td><?php echo $tipo_documento; ?></td>
                                        <td><?php echo $titulo; ?></td>
                                        <td><?php echo $descripcion; ?></td>
                                        <td><?php echo $fecha_de_publicacion; ?></td>
                                        <td>
                                            <ul class="list-unstyled mb-0 pb-0">
                                                <?php if ($documentos):
                                                    foreach ($documentos as $documento):
                                                ?>
                                                        <li>
                                                            <a href="<?php echo esc_url($documento['url']); ?>" target="_blank" class="texto-default">
                                                                <i class="bi bi-file-earmark-pdf icono-pdf"></i>
                                                                <?php echo strlen($documento['descripcion']) > 1 ? $documento['descripcion'] : ' Descargar archivo' ?>

                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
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

<?php
get_footer();
?>