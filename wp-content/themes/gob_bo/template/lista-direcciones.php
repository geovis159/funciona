<?php
/*
 * Template Name: Lista template - Direcciones 
 */
get_header();

$args = array(
    'post_type' => 'direccion',
    'posts_per_page' => -1
);

if (!empty($_GET['departamento'])) {
    $args['meta_query'][] = array(
        'key' => 'departamento',
        'value' => sanitize_text_field($_GET['departamento']),
        'compare' => '='
    );
}

if (!empty($_GET['nombre_oficina'])) {
    $args['meta_query'][] = array(
        'key' => 'nombre_de_oficina',
        'value' => sanitize_text_field($_GET['nombre_oficina']),
        'compare' => 'LIKE'
    );
}

$posts_query = new WP_Query($args);

?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<section id="direcciones">
    <div class="container py-4 texto-default fondo-default">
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
        <div class="row gy-4">

            <div class="col-12 col-md-10 col-lg-9">

                <div class="container pt-0 detalle-nota">
                    <section class="filtros-busqueda py-4">
                        <form method="get" action="" class="row g-3">
                            <div class="col-md-4">
                                <label for="departamento" class="form-label">Departamento</label>
                                <select name="departamento" id="departamento" class="form-select fondo-default texto-default">
                                    <option value="" <?php echo empty($_GET['departamento']) ? 'selected' : ''; ?>>Selecciona un departamento</option>
                                    <?php
                                    global $wpdb;
                                    $departamentos = $wpdb->get_col("SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = 'departamento' ORDER BY meta_value ASC");

                                    if (!empty($departamentos)) {
                                        foreach ($departamentos as $departamento) {
                                    ?>
                                            <option value="<?php echo esc_attr($departamento); ?>"
                                                <?php echo (isset($_GET['departamento']) && $_GET['departamento'] == $departamento) ? 'selected' : ''; ?>>
                                                <?php echo esc_html($departamento); ?>
                                            </option>
                                    <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="nombre-oficina" class="form-label">Nombre de la Oficina</label>
                                <input type="text" id="nombre-oficina" name="nombre_oficina" class="form-control fondo-default texto-default"
                                    placeholder="Ingresa el nombre" value="<?php echo isset($_GET['nombre_oficina']) ? esc_attr($_GET['nombre_oficina']) : ''; ?>">
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn boton text-white">Buscar en esta categoría</button>
                            </div>
                        </form>
                    </section>

                    <?php


                    if ($posts_query->have_posts()) {
                        while ($posts_query->have_posts()) {
                            $posts_query->the_post();
                            $post_id = get_the_ID();
                    ?>
                            <div class="container p-1">
                                <div class="row">
                                    <div class="col">
                                        <div class="card fondo-paper">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12 col-md-12 col-lg-6">
                                                        <p class="text-start h6 mb-3" style="font-weight: bold;">Nombre de oficina:
                                                            <?php echo get_field('nombre_de_oficina', $post_id); ?>
                                                        </p>
                                                        <p class="text-start h7 mb-3"><i class="bi bi-geo-alt small"></i>Dirección:
                                                            <?php echo get_field('direccion', $post_id); ?>
                                                        </p>
                                                        <p class="text-start h7"><i class="bi bi-telephone small"></i>Teléfono:
                                                            <?php echo get_field('numero_de_telefono', $post_id); ?>
                                                        </p>
                                                    </div>

                                                    <div class="col-12 col-md-12 col-lg-6">
                                                        <iframe width="100%" height="130" src="https://www.openstreetmap.org/export/embed.html?bbox=<?php echo get_field('longitud', $post_id); ?>%2C<?php echo get_field('latitud', $post_id); ?>%2C<?php echo get_field('longitud', $post_id); ?>%2C<?php echo get_field('latitud', $post_id); ?>&amp;layer=mapnik&amp;marker=<?php echo get_field('latitud', $post_id); ?>%2C<?php echo get_field('longitud', $post_id); ?>" style="border:0;"></iframe>
                                                        <div class="d-grid gap-2">
                                                            <a class="btn btn-secondary btn-sm boton" target="_blank" href="https://www.openstreetmap.org/?mlat=<?php echo get_field('latitud', $post_id); ?>&mlon=<?php echo get_field('longitud', $post_id); ?>#map=19/<?php echo get_field('latitud', $post_id); ?>/<?php echo get_field('longitud', $post_id); ?>&layers=N">
                                                                Abrir mapa
                                                                <i class="bi bi-box-arrow-up-right"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                        wp_reset_postdata();
                    } else {
                        echo '<p>No hay registros que coincidan con los filtros.</p>';
                    }
                    ?>
                </div>
            </div>


        </div>
    </div>
</section>
<?php get_footer(); ?>