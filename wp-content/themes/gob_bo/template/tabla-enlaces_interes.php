<?php
/*
* Template Name: TABLA - Enlaces de interes
*/

get_header();

$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';
$post_type = 'enlace_interes'; // tipo de post 
$etiqueta_widget = isset($_GET['etiqueta']) ? $_GET['etiqueta'] : -1;


$args = array(
    'post_type'      => $post_type,
    's'              => isset($search_query) ? $search_query : '',
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1
);


if (!empty($_GET['tipo'])) {
    $args['meta_query'][] = array(
        'key'     => 'tipo_pagina',
        'value'   => $_GET['tipo'],
        'compare' => 'LIKE',
    );
}
if ($etiqueta_widget != -1) {
    $args = array_merge(
        $args,
        array(
            'tax_query' => array(
                array(
                    'taxonomy' => 'tipo_enlace',
                    'terms' => array($etiqueta_widget),
                )
            )
        )
    );
}

$posts_query = new WP_Query($args);


// Obtener años únicos de la base de datos
global $wpdb;
$tipos = $wpdb->get_col("
SELECT DISTINCT meta_value 
FROM {$wpdb->postmeta} 
INNER JOIN {$wpdb->posts} ON {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
WHERE {$wpdb->posts}.post_type = '$post_type' 
AND {$wpdb->postmeta}.meta_key = 'tipo_pagina' 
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


                <form id="form-buscar_contrato" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 py-3">



                        <!-- Filtro tipo -->
                        <div class="col-12 col-md-auto">
                            <label for="filtroTipoId" class="icono-color form-label fw-semibold">Tipo</label>
                            <select id="filtroTipoId" name="tipo" class="form-select fondo-default texto-default">
                                <option value="" selected>Seleccionar tipo</option>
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


                <div class="table-responsive" style="width: 80%;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="titulo-columna" scope="col">Nro</th>
                                <th class="titulo-columna" scope="col">Entidad/Servicio</th>
                                <th class="titulo-columna" scope="col">Tipo</th>
                                <th class="titulo-columna">Enlace</th>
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
                                    // Obtener la información vinculada al post
                                    $enlace_texto = get_field('enlace_texto', $post_id);
                                    $tipo = get_field('tipo_pagina', $post_id);
                                    $enlace_item = get_field('enlace_item', $post_id);

                            ?>
                                    <tr>
                                        <td><?php echo $nro; ?></td>
                                        <td><?php echo $enlace_texto; ?></td>
                                        <td><?php echo $tipo; ?></td>
                                        <td>
                                            <a target="_blank" href="<?= $enlace_item ? $enlace_item['url'] : '#';  ?>">
                                                <p class=''>Visitar enlace <i class="bi bi-box-arrow-up-right"></i></p>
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