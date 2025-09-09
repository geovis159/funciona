<?php
/*
* Template Name: TABLA - Proveedores
*/

get_header();
$post_type = 'proveedor'; // tipo de post 


$args = array(
    'post_type'      => $post_type,
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,


);


if (!empty($_GET['nombre'])) {
    $args['meta_query'][] = array(
        'key'     => 'proveedor',
        'value'   => $_GET['nombre'],
        'compare' => 'LIKE',
    );
}

if (!empty($_GET['descripcion'])) {
    $args['meta_query'][] = array(
        'key'     => 'descripcion',
        'value'   => $_GET['descripcion'],
        'compare' => 'LIKE',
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
                <form id="form-filtro_proveedor" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(get_permalink(get_the_ID())); ?>">
                    <div class="row align-items-end gy-3 py-3">


                        <!-- Filtro nombre -->
                        <div class="col-12 col-md-auto">

                            <label for="filtroDenominacionId" class="icono-color form-label fw-semibold">Nombre proveedor</label>

                            <div class="input-group texto-default" style="display: flex !important; ">
                                <input type="text" id="idproveedor<?php echo $post_type  ?>" name="nombre" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['nombre']) ? esc_attr($_GET['nombre']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('idproveedor<?php echo $post_type  ?>', 'form-filtro_proveedor' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
                            </div>

                        </div>

                        <!-- Filtro descripción -->
                        <div class="col-12 col-md-auto">

                            <label for="filtroDenominacionId" class="icono-color form-label fw-semibold">Descripción</label>

                            <div class="input-group texto-default" style="display: flex !important; ">
                                <input type="text" id="idDescripcion<?php echo $post_type  ?>" name="descripcion" class="form-control fondo-default texto-default" value="<?php echo isset($_GET['descripcion']) ? esc_attr($_GET['descripcion']) : ''; ?>">
                                <button style="cursor: pointer;" onclick="resetarFormulario('idDescripcion<?php echo $post_type  ?>', 'form-filtro_proveedor' )" class="input-group-text fondo-default" id="clearInput<?php echo $post_type  ?>"><i class="bi bi-x-circle-fill texto-default"></i></button>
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
                                <th class="titulo-columna" scope="col">Nro</th>
                                <th class="titulo-columna" scope="col">Nombre proveedor</th>
                                <th class="titulo-columna">Descripción</th>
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
                                    $proveedor = get_field('proveedor', $post_id);
                                    $descripcion = get_field('descripcion', $post_id);


                            ?>
                                    <tr>
                                        <td><?php echo $nro; ?></td>
                                        <td><?php echo $proveedor; ?></td>
                                        <td><?php echo $descripcion; ?></td>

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