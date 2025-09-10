<?php
/*
* Template Name: TABLA - Plan Operativo Anual (POA)
*/

get_header();

$search_query = isset($_GET['b']) ? sanitize_text_field($_GET['b']) : '';
$gestion_query = isset($_GET['g']) ? sanitize_text_field($_GET['g']) : '0';
$post_type = 'poa';

// Obtener términos de la taxonomía 'tipo_poa'
$terms = get_terms([
    'taxonomy'   => 'tipo_poa',
    'hide_empty' => false,
]);

// Asegurarnos de que $terms sea un array válido
if (is_wp_error($terms) || empty($terms)) {
    $terms = [];
}

// Buscar el ID de "POA por unidad organizacional"
$id_term_poa_unidad_organizacional = null;
foreach ($terms as $term) {
    if ($term->name === 'POA por unidad organizacional') {
        $id_term_poa_unidad_organizacional = $term->term_id;
        break;
    }
}

// Configurar argumentos para WP_Query
$args = [
    'post_type'      => $post_type,
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
    'meta_key'       => 'anio',
    'orderby'        => 'meta_value_num',
    'order'          => 'DESC',
];

// Filtros de búsqueda
$args['s'] = $search_query ?: '';

if (!empty($_GET['titulo'])) {
    $args['meta_query'][] = [
        'key'     => 'titulo',
        'value'   => sanitize_text_field($_GET['titulo']),
        'compare' => 'LIKE',
    ];
}

if (!empty($_GET['unidad'])) {
    $args['meta_query'][] = [
        'key'     => 'unidad',
        'value'   => sanitize_text_field($_GET['unidad']),
        'compare' => 'LIKE',
    ];
}

if (!empty($_GET['anio'])) {
    $args['meta_query'][] = [
        'key'     => 'anio',
        'value'   => sanitize_text_field($_GET['anio']),
        'compare' => 'LIKE',
    ];
}

// Filtro por tipo de POA
$tipo_por_defecto = $terms[0]->term_id ?? null;
$tipo_get = isset($_GET['tipo']) ? sanitize_text_field($_GET['tipo']) : $tipo_por_defecto;

if ($tipo_get) {
    $args['tax_query'] = [
        [
            'taxonomy' => 'tipo_poa',
            'terms'    => $tipo_get,
        ]
    ];
}

$posts_query = new WP_Query($args);

// Obtener años únicos
global $wpdb;
$years = $wpdb->get_col($wpdb->prepare("
    SELECT DISTINCT meta_value 
    FROM {$wpdb->postmeta} 
    INNER JOIN {$wpdb->posts} ON {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
    WHERE {$wpdb->posts}.post_type = %s 
    AND {$wpdb->postmeta}.meta_key = 'anio' 
    AND {$wpdb->posts}.post_status = 'publish'
    ORDER BY meta_value DESC
", $post_type));

?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container p-4 fondo-default">
    <div style='border: none;'>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li>
            </ol>
        </nav>
    </div>

    <div class="row pt-2">
        <div class="col-12 col-md-12">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php the_title('<h2 class="titulo-pagina">', '</h2>'); ?>
                <div class="texto-default"><?php the_content(); ?></div>

                <!-- Tabs -->
                <ul class="nav nav-tabs">
                    <?php foreach ($terms as $nro => $term): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($nro === 0 && empty($_GET['tipo'])) || ($tipo_get == $term->term_id) ? 'active' : ''; ?>" href="<?php echo esc_url(get_permalink(get_the_ID()) . '?tipo=' . $term->term_id); ?>"><?php echo esc_html($term->name); ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <!-- Formulario de búsqueda -->
                <form id="form-buscar_poa" role="search" method="get" class="form-inline border border-0 py-2" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 py-3">
                        <!-- Año -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroAnioId" class="icono-color form-label fw-semibold">Año</label>
                            <select id="filtroAnioId" name="anio" class="form-select fondo-default texto-default">
                                <option value="">Seleccionar año</option>
                                <?php foreach ($years as $year): ?>
                                    <option value="<?php echo esc_attr($year); ?>" <?php selected($_GET['anio'] ?? '', $year); ?>><?php echo esc_html($year); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Título -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroTituloId" class="icono-color form-label fw-semibold">Descripción</label>
                            <div class="input-group texto-default">
                                <input type="text" placeholder="Introduzca descripción" id="filtroTituloId" name="titulo" class="form-control fondo-default texto-default" value="<?php echo esc_attr($_GET['titulo'] ?? ''); ?>">
                                <button type="button" style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_poa')" class="input-group-text fondo-default"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Unidad organizacional -->
                        <?php if ($tipo_get == $id_term_poa_unidad_organizacional): ?>
                            <div class="col-12 col-md-auto">
                                <label for="filtroUnidadId" class="icono-color form-label fw-semibold">Unidad organizacional</label>
                                <div class="input-group texto-default">
                                    <input type="text" placeholder="Unidad organizacional" id="filtroUnidadId" name="unidad" class="form-control fondo-default texto-default" value="<?php echo esc_attr($_GET['unidad'] ?? ''); ?>">
                                    <button type="button" style="cursor: pointer;" onclick="resetarFormulario('filtroUnidadId', 'form-buscar_poa')" class="input-group-text fondo-default"><i class="bi bi-x-circle-fill texto-default"></i></button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <input type="hidden" name="tipo" value="<?php echo esc_attr($tipo_get); ?>">

                        <!-- Botón Buscar -->
                        <div class="col-12 col-md-auto">
                            <button class="btn boton text-white">Buscar en esta categoría <i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </form>

                <!-- Tabla de resultados -->
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Nro</th>
                            <th>Año</th>
                            <th>Descripción</th>
                            <?php if ($tipo_get == $id_term_poa_unidad_organizacional): ?>
                                <th>Unidad organizacional</th>
                            <?php endif; ?>
                            <th>Documento</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($posts_query->have_posts()):
                            $index = 1;
                            while ($posts_query->have_posts()): $posts_query->the_post();
                                $post_id = get_the_ID();
                                $nro = $index + ((max(1, get_query_var('paged')) - 1) * 10);
                                $index++;
                                $anio = get_field('anio', $post_id);
                                $titulo = get_field('titulo', $post_id);
                                $unidad = get_field('unidad', $post_id);
                                $documentos = get_post_meta($post_id, '_documentos_poa', true);
                                ?>
                                <tr>
                                    <td><?php echo $nro; ?></td>
                                    <td><?php echo esc_html($anio); ?></td>
                                    <td><?php echo esc_html($titulo); ?></td>
                                    <?php if ($tipo_get == $id_term_poa_unidad_organizacional): ?>
                                        <td><?php echo esc_html($unidad); ?></td>
                                    <?php endif; ?>
                                    <td>
                                        <ul class="list-unstyled mb-0 pb-0">
                                            <?php if (!empty($documentos) && is_array($documentos)):
                                                foreach ($documentos as $documento):
                                                    $desc = !empty($documento['descripcion']) ? $documento['descripcion'] : 'Descargar archivo';
                                                    $url = $documento['url'] ?? '#';
                                                    ?>
                                                    <li>
                                                        <a href="<?php echo esc_url($url); ?>" target="_blank" class="texto-default">
                                                            <i class="bi bi-file-earmark-pdf icono-pdf"></i>
                                                            <?php echo esc_html($desc); ?>
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </ul>
                                    </td>
                                </tr>
                            <?php endwhile; wp_reset_postdata(); ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 fw-semibold">No se encontraron registros</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <nav aria-label="...">
                    <ul class="custom-pagination pagination justify-content-center">
                        <?php
                        $pagination_args = [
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
                        ];
                        $pagination_links = paginate_links($pagination_args);
                        if ($pagination_links):
                            foreach ($pagination_links as $link):
                                $link_with_class = str_replace('page-numbers', 'page-link', $link);
                                echo "<li class='page-item " . (strpos($link_with_class, 'current') !== false ? 'active' : '') . "'>$link_with_class</li>";
                            endforeach;
                        endif;
                        ?>
                    </ul>
                </nav>
            </article>
        </div>
    </div>
</div>

<?php get_footer(); ?>
