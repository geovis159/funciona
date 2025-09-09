<?php
/*
* Template Name: Notas de prensa
*/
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

$args = array(
    'post_type' => $post_type_enlace,
    'posts_per_page' => 1, 
    'meta_query' => array(
        array(
            'key' => 'keyPagina', 
            'value' => 'detalle_nota', 
        ),
    ),
);

// print_r($args);

//echo "hola mundo > ";
//print_r($post);


$posts = new WP_Query($args);

//echo "hola mundo > ";
//print_r($post);


$url_item = "#";
if ($posts->have_posts()) {
    while ($posts->have_posts()) {
        $posts->the_post(); 
        $post_id = get_the_ID();
        $url_item = get_field('enlace', $post_id)['url'] ?? "#";
	//echo "verificar🌲 ". $url_item ." --> ". $post_id;
    }
    wp_reset_postdata();
}


$args = array(
    'post_type' => $post_type, 
    'posts_per_page' => 6, 
    'fields' => 'ids'
);

$posts_query = new WP_Query($args);
?>

<div class="container p-4">
    <div class="row mb-4">
        <div class="col-lg-1" style="max-width: 50px;">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
        <div class="col-lg-3">
            <h4 class='card-title text-success'>Notas de prensa</h4>
        </div>
        <div class="col-lg">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
    </div>

    <div class="row">
        <a href="<?php echo esc_url($url_list_items) ?? '#'; ?>">
            <p class='text-lg-end'>Ver todos las notas <i class='bi bi-arrow-right'></i></p>
        </a>
    </div>

    <div class="row">
        <?php         
           if($posts_query->have_posts()){
            while ($posts_query->have_posts()) { 
                $posts_query->the_post();
                $post_id = get_the_ID();
                
                ?>
        <div class='col-sm-4'>
            <div class='card ' style='margin-bottom: 25px;'>
                <img src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='card-img-top mx-auto'
                    alt='imagen' width='50' height='270'>
                <div class='card-body'>
                    <p class='card-text'><small class='text-muted'>
                            <?php echo get_field('fecha_de_publicacion', $post_id); ?> |
                            <?php echo get_field('lugar', $post_id); ?>
                        </small></p>
                    <h5 class='card-title'>
                        <?php echo get_field('titulo', $post_id);?>
                    </h5>

                </div>
                <div class='card-footer bg-transparent' style='border: none;'>
                    <a 
                    href="<?php echo esc_url($url_item) ?? '#'; ?>&id_nota=<?php echo $post_id ?? ''; ?>">
                        <p class='text-lg-end'>Leer nota <i class='bi bi-arrow-right'></i></p>
                    </a>
                </div>
            </div>
        </div>

        <?php 
            }
                wp_reset_postdata();
            } else {
                echo 'No hay registro(s).';
            }

        ; ?>
    </div>
</div>
