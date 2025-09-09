<?php
/*
* Template Name: TABLA - Plan Operativo Anual (POA)
*/

get_header();

$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';
$post_type = 'poa'; // tipo de post 


$args = array(
    'taxonomy'   => 'tipo_poa', // Reemplaza 'category' por tu taxonomía personalizada si es necesario
    'hide_empty' => false,      // Mostrar términos sin entradas asociadas
);
$terms = get_terms($args);
$clave = array_search('POA por unidad organizacional', array_column($terms, 'name'));

$id_term_poa_unidad_organizacional = $terms[$clave]->term_id;

$args = array(
    'post_type'      => $post_type,
    's'              => isset($search_query) ? $search_query : '',
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
    'meta_key'       => 'anio',
    'orderby'        => 'meta_value_num',
    'order'          => 'DESC',
);
if (isset($_GET['titulo']) && !empty($_GET['titulo'])) {
    // $args['s'] = sanitize_text_field($_GET['titulo']);
    $args['meta_query'][] = array(
        'key' => 'titulo',
        'value' => sanitize_text_field($_GET['titulo']),
        'compare' => 'LIKE'
    );
}
if (isset($_GET['unidad']) && !empty($_GET['unidad'])) {
    // $args['s'] = sanitize_text_field($_GET['unidad']);
    $args['meta_query'][] = array(
        'key' => 'unidad',
        'value' => sanitize_text_field($_GET['unidad']),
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
if ($terms[0]) {
    $tipo_por_defecto = $terms[0]->term_id;
    if (!empty($_GET['tipo'])) {
        $tipo_por_defecto = $_GET['tipo'];
    }
    $args = array_merge(

        $args,
        array(
            'tax_query' => array(
                array(
                    'taxonomy' => 'tipo_poa',
                    'terms' => $tipo_por_defecto,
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
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container p-4 fondo-default">
    <div style='border: none;'>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>

                <li class="breadcrumb-item active" aria-current="page">
                    <?php echo the_title(); ?></li>

            </ol>
        </nav>

    </div>
    <div class="row pt-2">
        <div class="col-12 col-md-12">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php the_title('<h2 class="titulo-pagina">', '</h2>'); ?>
                <div class="texto-default">
                    <?php the_content() ?>
                </div>

                <ul class="nav nav-tabs">
                    <?php foreach ($terms as $nro => $term): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($nro == 0 && empty($_GET['tipo']))  || (!empty($_GET['tipo']) && $term->term_id == $_GET['tipo']) ? 'active' : ''  ?>" href="<?php echo esc_url(get_permalink(get_the_ID())) . '?tipo=' . $term->term_id; ?>"><?php echo $term->name; ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <form id="form-buscar_poa" role="search" method="get" class="form-inline border border-0 py-2" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 py-3">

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

                                <input type="text" placeholder="Introduzca descripción" id="filtroTituloId" name="titulo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['titulo']) ? esc_attr($_GET['titulo']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_poa' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <?php if (($_GET['tipo'] == $id_term_poa_unidad_organizacional)): ?>
                            <div class="col-12 col-md-auto">
                                <label for="filtroUnidadId" class="icono-color form-label fw-semibold">Unidad organizacional</label>

                                <div class="input-group texto-default" style="display: flex !important; ">

                                    <input type="text" placeholder="Unidad organizacional" id="filtroUnidadId" name="unidad" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['unidad']) ? esc_attr($_GET['unidad']) : ''; ?>">
                                    <button style="cursor: pointer;" onclick="resetarFormulario('filtroUnidadId', 'form-buscar_poa' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Por tipo de tab  -->

                        <input hidden type="text" placeholder="Introduzca el título" id="filtroTabId" name="tipo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['tipo']) ? esc_attr($_GET['tipo']) : ''; ?>">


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
                                <th class="titulo-columna" scope="col">Nro</th>
                                <th class="titulo-columna" scope="col">Año</th>
                                <th class="titulo-columna">Descripción</th>

                                <?php if (($_GET['tipo'] == $id_term_poa_unidad_organizacional)): ?>
                                    <th class="titulo-columna">Unidad organizacional</th>
                                <?php endif; ?>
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
                                    $anio = get_field('anio', $post_id);
                                    $titulo = get_field('titulo', $post_id);
                                    $unidad = get_field('unidad', $post_id);
                                    $fecha_aprobacion = get_field('fecha_aprobacion', $post_id);
                                    $documentos = get_post_meta($post_id, '_documentos_poa', true);

                            ?>
                                    <tr>
                                        <td><?php echo $nro; ?></td>
                                        <td><?php echo $anio; ?></td>
                                        <td><?php echo $titulo; ?></td>

                                        <?php if (($_GET['tipo'] == $id_term_poa_unidad_organizacional)): ?>
                                            <td class="titulo-columna"><?php echo $unidad; ?></td>
                                        <?php endif; ?>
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