<?php

/*
* Template Name: Detalle nota de prensa
*/

get_header();


$post_type_enlace = 'enlacep';
$post_type = 'nota_prensa';
$args = array(
    'post_type' => $post_type_enlace ,
    'posts_per_page' => 1, 
    'meta_query' => array(
        array(
            'key' => 'keyPagina', 
            'value' => 'lista_notas', 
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

    // Obtener el ID del post de la URL
    if(!isset($_GET['id_nota'])){
       echo 'Identificador invalido';
    }
	//echo "🌲 aqui--->>>";
	//var_dump( $_GET);
    $post_id = $_GET['id_nota'];
    $post_id = (isset($_GET['id_nota']) && $_GET['id_nota']) ? $_GET['id_nota'] : '770';
	//echo "🌲 aqui--->>>";
	//echo $post_id;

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
    $fecha_array = explode('/', get_field('fecha_de_publicacion', $post_id));
    $fecha_formateada = $fecha_array[0] . ' de ' . $meses[intval($fecha_array[1])] . ' de ' . $fecha_array[2];

?>

<div class="container p-4 pt-0">
    <div class="row">
        <div class='col-sm-8'>
            <div class="card" style='border: none;'>
                <div class="card-body pt-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo esc_url($url_list_items) ?? '#'; ?>">Notas
                                    de prensa</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <?php echo get_field('titulo', $post_id);?></li>

                        </ol>
                    </nav>
                </div>

            </div>
        </div>



    </div>
    <div class="row">
        <?php 
    if($post){
    ?>
        <div class='col-sm-8'>
            <div class="card" style='border: none;'>

                <div class="card-body pt-0">

                    <h5 class="card-title" style="font-size: 3.5em;"><?php echo get_field('titulo', $post_id); ?></h5>
                    <div class="text-lg-end" style='margin-bottom: 20px;'>
                        <?php
                       // Implementando hook rede social
                        get_template_part('template/redes-cociales');
                    ?>

                    </div>
                    <p class="card-text"><?php echo get_field('resumenTitulo', $post_id);?></p>
                    <div class="card" style='margin-bottom: 20px; border: none;'>
                        <img src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>'
                            class='card-img-top mx-auto'>
                        <p class="card-text"><?php echo get_field('infImagen', $post_id);?></p>
                    </div>
                    <h4 class="card-title"><?php echo get_field('lugar', $post_id); ?>, <?php echo $fecha_formateada; ?>
                    </h4>
                    <div style="white-space: pre-wrap;"><?php echo get_field('descripcion', $post_id); ?></div>
                </div>
                <!-- <div class="card-footer bg-transparent border-success">Footer</div> -->
            </div>

        </div>
        <!-- <div class='col-sm-4'>

        </div> -->
        <?php
    }else{
        echo 'No hay registro';
    }
    ?>
    </div>
</div>
<?php
get_footer();
