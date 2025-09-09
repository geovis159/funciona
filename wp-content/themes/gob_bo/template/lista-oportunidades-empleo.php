<?php
/*
* Template Name: TABLA - Oportunidades de empleo
*/

get_header();

$post_type = 'empleo'; // tipo de post 




// Obtener la gestión de publicación mínima para el filtro

$args = array(
    'post_type'      => $post_type,
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
    'meta_query'     => array(
        'relation' => 'AND',
    ),
);



if (!empty($_GET['titulo'])) {
    $args['meta_query'][] = array(
        'key'     => 'puesto',
        'value'   => $_GET['titulo'],
        'compare' => 'LIKE',
    );
}

if (!empty($_GET['tipo'])) {
    $args['meta_query'][] = array(
        'key'     => 'tipo_contratacion',
        'value'   => $_GET['tipo'],
        'compare' => 'LIKE',
    );
}

if (!empty($_GET['fecha_hasta'])) {
    $args['meta_query'][] = array(
        'key' => 'fecha',
        'value' => $_GET['fecha_hasta'],
        'compare' => '<=',
        'type' => 'DATE',
    );
}

$posts_query = new WP_Query($args);


// Obtener años únicos de la base de datos
global $wpdb;


$puestos = $wpdb->get_col("
    SELECT DISTINCT meta_value 
    FROM {$wpdb->postmeta} 
    INNER JOIN {$wpdb->posts} ON {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
    WHERE {$wpdb->posts}.post_type = '$post_type' 
    AND {$wpdb->postmeta}.meta_key = 'puesto' 
    AND {$wpdb->posts}.post_status = 'publish'
    ORDER BY meta_value DESC
");

$formaciones = $wpdb->get_col("
    SELECT DISTINCT meta_value 
    FROM {$wpdb->postmeta} 
    INNER JOIN {$wpdb->posts} ON {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
    WHERE {$wpdb->posts}.post_type = '$post_type' 
    AND {$wpdb->postmeta}.meta_key = 'formacion' 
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

                <form id="form-buscar_oportunidades" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 py-3">

                        <!-- Filtro Fecha Hasta Cierre -->
                        <div class="col-12 col-md-auto">
                            <label for="fechaHasta" class="icono-color form-label fw-semibold">Fecha de cierre</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="date" id="fechaHasta" name="fecha_hasta" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['fecha_hasta']) ? esc_attr($_GET['fecha_hasta']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('fechaHasta', 'form-buscar_oportunidades' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Filtro puesto -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroTipoId" class="icono-color form-label fw-semibold">Puesto</label>
                            <select id="filtroTipoId" name="puesto" class="form-select fondo-default texto-default">
                                <option value="" selected>Seleccionar puesto</option>
                                <?php foreach ($puestos as $puesto): ?>
                                    <option value="<?php echo esc_attr($puesto); ?>" <?php selected(isset($_GET['puesto']) && $_GET['puesto'] == $puesto); ?>>
                                        <?php echo esc_html($puesto); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- Filtro formacion -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroTipoId" class="icono-color form-label fw-semibold">Formación academica</label>
                            <select id="filtroTipoId" name="formacion" class="form-select fondo-default texto-default">
                                <option value="" selected>Seleccionar</option>
                                <?php foreach ($formaciones as $formacion): ?>
                                    <option value="<?php echo esc_attr($formacion); ?>" <?php selected(isset($_GET['formacion']) && $_GET['formacion'] == $formacion); ?>>
                                        <?php echo esc_html($formacion); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>




                        <!-- Botón de Búsqueda -->
                        <div class="col-12 col-md-auto">
                            <button class="btn boton text-white">Buscar <i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </form>


                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="titulo-columna" scope="col">Nro</th>
                                <th class="titulo-columna" scope="col">Tipo de contratación</th>
                                <th class="titulo-columna">Puesto</th>
                                <th class="titulo-columna">Cantidad</th>
                                <th class="titulo-columna" scope="col">Formación académica</th>
                                <th class="titulo-columna" scope="col">Experiencia Laboral</th>
                                <th class="titulo-columna" scope="col">Actividades Especificas</th>
                                <th class="titulo-columna" scope="col">Fecha de cierre</th>
                                <th class="titulo-columna" scope="col">Enlace</th>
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
                                    $tipo_contratacion = get_field('tipo_contratacion', $post_id);
                                    $puesto = get_field('puesto', $post_id);
                                    $cantidad = get_field('cantidad', $post_id);
                                    $formacion = get_field('formacion', $post_id);
                                    $experiencia = get_field('experiencia', $post_id);
                                    $actividades = get_field('actividades', $post_id);
                                    $fecha = get_field('fecha', $post_id);
                                    $documentos = get_post_meta($post_id, '_documentos_empleo', true);
                                    $enlace = get_field('enlace', $post_id);
                            ?>
                                    <tr>
                                        <td><?php echo $nro; ?></td>
                                        <td><?php echo $tipo_contratacion; ?></td>
                                        <td><?php echo $puesto; ?></td>
                                        <td><?php echo $cantidad; ?></td>
                                        <td><?php echo $formacion; ?></td>
                                        <td><?php echo $experiencia; ?></td>
                                        <td><?php echo $actividades; ?></td>
                                        <td><?php echo $fecha; ?></td>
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
                                                <?php if (!empty($enlace['url'])): ?>
                                                    <li>

                                                        <a href="<?php echo esc_url($enlace['url']); ?>" target="_blank" class="texto-default">
                                                            <i class="bi bi-box-arrow-up-right"></i>
                                                            <?php echo strlen($enlace['title']) > 1 ? $enlace['title'] : 'Ver enlace' ?>
                                                        </a>
                                                    </li>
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