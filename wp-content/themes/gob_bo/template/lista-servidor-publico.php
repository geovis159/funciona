<?php
/*
 * Template Name: TABLA - Nómina de Servidores Públicos
 */

get_header();

$search_query = isset($_GET['b']) ? $_GET['b'] : '';
$gestion_query = isset($_GET['g']) ? $_GET['g'] : '0';
$post_type = 'servidor_publico'; // tipo de post 

$args = array(
    'post_type' => $post_type,
    's' => isset($search_query) ? $search_query : '',
    'posts_per_page' => 10,
    'post_status' => 'publish',
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
    'meta_key'       => 'unidad',
    'orderby'        => 'meta_value',
    'order'          => 'DESC',
);

if (isset($_GET['texto']) && !empty($_GET['texto'])) {
    // $args['s'] = sanitize_text_field($_GET['texto']);
    // $args['meta_query']['relation'] = 'OR';
    $args['meta_query'][] = array(
        'key' => 'nombre',
        'value' => sanitize_text_field($_GET['texto']),
        'compare' => 'LIKE'
    );
}
if (isset($_GET['cargo']) && !empty($_GET['cargo'])) {

    $args['meta_query'][] = array(
        'key' => 'cargo',
        'value' => sanitize_text_field($_GET['cargo']),
        'compare' => 'LIKE'
    );
}
if (isset($_GET['unidad']) && !empty($_GET['unidad'])) {

    $args['meta_query'][] = array(
        'key' => 'unidad',
        'value' => sanitize_text_field($_GET['unidad']),
        'compare' => 'LIKE'
    );
}



$posts_query = new WP_Query($args);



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

                <form id="form-buscar_servidores-publicos" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div
                        class="row align-items-end gy-3 py-3">

                        <!-- Filtro Titulo -->

                        <div class="col-12 col-md-auto">
                            <label for="filtroTituloId" class="icono-color form-label fw-semibold">Nombre</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroTituloId" name="texto" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['texto']) ? esc_attr($_GET['texto']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroTituloId', 'form-buscar_servidores-publicos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Filtro cargo -->

                        <div class="col-12 col-md-auto">
                            <label for="filtroCargoId" class="icono-color form-label fw-semibold">Cargo</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroCargoId" name="cargo" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['cargo']) ? esc_attr($_GET['cargo']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroCargoId', 'form-buscar_servidores-publicos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>
                        </div>

                        <!-- Filtro unidad -->

                        <div class="col-12 col-md-auto">
                            <label for="filtroUnidadId" class="icono-color form-label fw-semibold">Área/unidad</label>

                            <div class="input-group texto-default" style="display: flex !important; ">

                                <input type="text" id="filtroUnidadId" name="unidad" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['unidad']) ? esc_attr($_GET['unidad']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('filtroUnidadId', 'form-buscar_servidores-publicos' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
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
                                <th class="titulo-columna">Área/unidad</th>
                                <th class="titulo-columna" scope="col">Cargo</th>
                                <th class="titulo-columna">Nombre</th>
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
                                    $unidad = get_field('unidad', $post_id);
                                    $cargo = get_field('cargo', $post_id);
                                    $nombre = get_field('nombre', $post_id);
                            ?>
                                    <tr>
                                        <td><?php echo $nro; ?></td>
                                        <td><?php echo $unidad; ?></td>
                                        <td><?php echo $cargo; ?></td>
                                        <td><?php echo $nombre; ?></td>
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