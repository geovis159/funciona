<?php

/*
* Template Name: item nota de prensa
*/

get_header();
    // Obtener el ID del post de la URL
    if(!isset($_GET['id_nota'])){
        echo 'Identificador invalido';
    }
    $post_id = $_GET['id_nota'];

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

<div class="container p-4">
    <div class="row">
    <?php 
    if($post){
    ?>
        <div class='col-sm-8'>
            <div class="card" style='border: none;'>
                <!-- <div class="card-header">Header</div> -->
                <div class="card-body">
                    <h5 class="card-title" style="font-size: 3.5em;"><?php echo get_field('titulo', $post_id); ?></h5>
                    <div class="text-lg-end" style='margin-bottom: 20px;'>
                        <a href="" class="me-4 text-reset">
                            <i class="bi bi-whatsapp fs-3"></i>
                        </a>
                        <a href="" class="me-4 text-reset">
                            <i class="bi bi-twitter fs-3"></i>
                        </a>
                        <a href="" class="me-4 text-reset">
                            <i class="bi bi-instagram fs-3"></i>
                        </a>
                        <a href="" class="me-4 text-reset">
                            <i class="bi bi-facebook fs-3"></i>
                        </a>
                        <a href="" class="me-4 text-reset">
                            <i class="bi bi-usb-c fs-3"></i>
                        </a>
                    </div>
                    <p class="card-text"><?php echo get_field('resumenTitulo', $post_id);?></p>
                    <div class="card" style='margin-bottom: 20px; border: none;'>
                        <img src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>'
                            class='card-img-top mx-auto'>
                        <p class="card-text"><?php echo get_field('infImagen', $post_id);?></p>
                    </div>
                    <h4 class="card-title"><?php echo get_field('lugar', $post_id); ?>, <?php echo $fecha_formateada; ?></h4>
                    <p class="card-text"><?php echo get_field('descripcion', $post_id); ?></p>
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