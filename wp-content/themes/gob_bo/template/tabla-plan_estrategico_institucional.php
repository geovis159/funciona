<?php
/*
 * Template Name: TABLA - Plan Estratégico Institucional (PEI)
 */

get_header();


$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';
$post_type = 'pei'; // tipo de post 

$args = array(
    'post_type' => $post_type,
    's' => isset($search_query) ? $search_query : '',
    'posts_per_page' => 10,
    'post_status' => 'publish',
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1
);

if (isset($_GET['descripcion']) && !empty($_GET['descripcion'])) {
    $args['meta_query'][] = array(
        'key' => 'descripcion',
        'value' => sanitize_text_field($_GET['descripcion']),
        'compare' => 'LIKE'
    );
}

$posts_query = new WP_Query($args);

?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container p-4 fondo-default">
    <div class="row">
        <div class="col-12 col-md-12 texto-default">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php the_title(); ?> </li>

                    </ol>
                </nav>
                <?php the_title('<h2 class="titulo-pagina">', '</h2>'); ?>

                <div class="texto-default">
                    <?php the_content() ?>
                </div>
                <form id="form-buscar_estrategico" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div
                        class="row align-items-end gy-3 py-3">

                        <!-- Filtro Descripción -->

                        <div class="col-12 col-md-auto">
                            <label for="filtroTituloId" class="icono-color form-label fw-semibold">Descripción</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroTituloId" name="descripcion" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['descripcion']) ? esc_attr($_GET['descripcion']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_estrategico' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Botón de Búsqueda -->
                        <div class="col-12 col-md-auto">
                            <button class="btn boton text-white">Buscar en esta categoria
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </form>


                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="titulo-columna" scope="col">Nro</th>
                                <th class="titulo-columna">Descripción</th>
                                <th class="titulo-columna" scope="col">Documentos</th>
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
                                    $descripcion = get_field('descripcion', $post_id);
                                    $descargar = get_field('descargar', $post_id);
                                    $documentos = get_post_meta($post_id, '_documentos_pei', true);
                            ?>
                                    <tr>
                                        <td><?php echo $nro; ?></td>
                                        <td><?php echo $descripcion; ?></td>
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
                    <ul
                        class="custom-pagination pagination justify-content-center">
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