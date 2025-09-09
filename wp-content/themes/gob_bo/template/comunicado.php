<?php

get_header();


$post_type_enlace = 'enlacep';
$post_type = 'comunicados';
$args = array(
    'post_type' => $post_type_enlace,
    'posts_per_page' => 1,
    'meta_query' => array(
        array(
            'key' => 'keyPagina',
            'value' => 'lista_comunicados',
        ),
    ),
);

$posts = new WP_Query($args);
$url_list_items = "#";
if ($posts->have_posts()) {
    while ($posts->have_posts()) {
        $posts->the_post();
        $post_id = get_the_ID();
        $url_list_items = get_field('enlace', $post_id)['url'] ?? "#";
    }
    wp_reset_postdata();
}

//obtiene el id de la url
$url_actual = $_SERVER['REQUEST_URI'];

$url_partes = parse_url($url_actual);
parse_str($url_partes['query'], $query_params);

if (!isset($query_params['id_nota'])) {
    echo 'Identificador invalido';
}
$post_id = $query_params['id_nota'];
echo "El ID de la nota es:  $post_id";

$post = get_post($post_id);

setlocale(LC_TIME, 'es_ES');

$meses = array(
    1 => 'enero',
    2 => 'febrero',
    3 => 'marzo',
    4 => 'abril',
    5 => 'mayo',
    6 => 'junio',
    7 => 'julio',
    8 => 'agosto',
    9 => 'septiembre',
    10 => 'octubre',
    11 => 'noviembre',
    12 => 'diciembre'
);

// formato personalizado pero mes en ingles
// $fecha_formateada = strftime("%d de %B de %Y", strtotime(str_replace('/', '-', get_field('fecha_de_publicacion', $post_id))));

// formato personalizado
$fecha_array = explode('/', get_field('fecha', $post_id));
$fecha_formateada = $fecha_array[0] . ' de ' . $meses[intval($fecha_array[1])] . ' de ' . $fecha_array[2];

?>

<div class="container p-4 pt-0">
    <?php
    if ($post) {
    ?>
        <div class="row">
            <div class='col-sm-8'>
                <div class="card" style='border: none;'>
                    <div class="card-body pt-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                                <li class="breadcrumb-item"><a
                                        href="<?php echo esc_url($url_list_items) ?? '#'; ?>">Comunicados</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <?php echo get_field('titulo', $post_id); ?></li>

                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </div>
        <div class="row">

            <div class='col-sm-8'>
                <div class="card" style='border: none;'>

                    <div class="card-body pt-0">

                        <h5 class="card-title" style="font-size: 3.5em;"><?php echo get_field('titulo', $post_id); ?></h5>
                        <div class="text-lg-end" style='margin-bottom: 20px;'>
                            <?php
                            // Implementando hook rede social
                            get_template_part('template/redes-sociales');
                            ?>

                        </div>
                        <div class="card" style='margin-bottom: 20px; border: none;'>
                        </div>
                        <h4 class="card-title"><?php echo get_field('lugar', $post_id); ?>, <?php echo $fecha_formateada; ?>
                        </h4>
                        <div style="white-space: pre-wrap;"><?php echo get_field('contenido', $post_id); ?>
                        </div>
                    </div>
                    <!-- <div class="card-footer bg-transparent border-success">Footer</div> -->
                </div>

            </div>
            <!-- <div class='col-sm-4'>

        </div> -->

        </div>
    <?php
    } else {
        echo 'No hay registro';
    }
    ?>
</div>
<?php
get_footer();
