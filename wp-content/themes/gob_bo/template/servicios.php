<?php
$titulo_widget = $args['titulo'];
$mensaje_boton_widget = isset($args['mensaje_boton']) ? $args['mensaje_boton'] : '';

$the_slug = 'lista-servicios-page';
$args = array(
    'name'           => $the_slug,
    'post_type'      => 'page',
    'post_status'    => 'publish',
    'posts_per_page' => 1
);
$posts_servicios = get_posts($args);
$post_id_servicios = count($posts_servicios) > 0 ? $posts_servicios[0]->ID : '';
if (count($posts_servicios) == 0) {
    // Datos de la nueva página para lista de servicios
    $page_data = array(
        'post_name' => 'lista-servicios-page',
        'post_title'    => 'Página lista servicios (Template)',
        'post_content'  => '',
        'post_status'   => 'publish',
        'post_type'     => 'page',
        'post_author'   => 1,
        'page_template' => 'template/lista-servicios.php',
    );
    $page_id = wp_insert_post($page_data);
    if (!is_wp_error($page_id)) {
        $post_id_servicios = $page_id;
    }
}

// Link para página de lista de servicios
$enlacePaginaServicios = get_permalink($post_id_servicios);
// Posts de trámite locales


$post_type = 'servicio';
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => 6,
    'fields' => 'ids'
);

$posts_query = new WP_Query($args);

if ($posts_query->have_posts()) :
?>
    <div class="container py-2">ç
        <div id="titulos-bloque">

            <div class="row mb-4">
                <div id="divider">
                    <hr>
                    <div>
                        <h4><?php echo $titulo_widget ?></h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <a class='text-lg-end' href="<?php echo esc_url($enlacePaginaServicios) ?? '#'; ?>">
                <?php echo $mensaje_boton_widget ?> <i class='bi bi-arrow-right'></i>
                </a>
            </div>
        </div>



        <div class="row mt-3">
            <?php
            if ($posts_query->have_posts()) :
                while ($posts_query->have_posts()) :
                    $posts_query->the_post();
                    $post_id = get_the_ID();
                    $titulo = get_field('titulo', $post_id);
                    $descripcion = get_field('descripcion', $post_id);
                    $icono = get_field('icono', $post_id);

                    $enlace_pagina = get_permalink($post_id);
                 

            ?>
                    <div class=' col-12 col-sm-6 col-md-4 pb-4'>
                        <a style="text-decoration: none;"  id='servicios-card' href="<?= $enlace_pagina ? esc_url($enlace_pagina) : '#';  ?>">
                            <div class='card  h-100 p-2  texto-default' style='border-radius: 20px;'>
                                <div class='card-body '>
                                    <div class='row'>
                                        <div class='col-12'>
                                            <h5><?php echo esc_html($titulo); ?></h5>
                                        </div>
                                        <div class='col-9 col-sm-8 col-md-9'>
                                            <p style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;"><?php echo esc_html($descripcion); ?></p>
                                        </div>
                                        <div class='col-3 col-sm-4 col-md-3 text-center px-0'>
                                            <img style="object-fit: contain;" src="<?php echo isset($icono['url']) ? esc_url($icono['url']) : '' ?>" class='text-success' width='50' height='50'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
            <?php
                endwhile;
            else :
                echo '<p>No hay registro(s).</p>';
            endif;
            ?>
        </div>
    </div>
<?php endif;
