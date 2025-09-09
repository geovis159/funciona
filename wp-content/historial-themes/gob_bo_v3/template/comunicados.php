<?php
/*
* Template Name: Comunicados
*/

$post_type_enlace = 'enlacep';
$post_type = 'comunicados';
$args = array(
    'post_type' => $post_type_enlace ,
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


$args = array(
    'post_type' => $post_type_enlace,
    'posts_per_page' => 1, 
    'meta_query' => array(
        array(
            'key' => 'keyPagina', 
            'value' => 'detalle_comunicado', 
        ),
    ),
);
$posts = new WP_Query($args);

$url_item = "#";
if ($posts->have_posts()) {
    while ($posts->have_posts()) {
        $posts->the_post(); 
        $post_id = get_the_ID();
        $url_item = get_field('enlace', $post_id)['url'] ?? "#";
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
        <div class="col-2">
            <h4 class='card-title text-success'>Comunicados</h4>
        </div>
        <div class="col">
            <hr class="hr text-success ">
            </hr>
        </div>
    </div>
    <div class="row">
        <a href="<?php echo esc_url($url_list_items) ?? '#'; ?>">
            <p class='text-lg-end'>Ver todos los comunicados <i class='bi bi-arrow-right'></i></p>
        </a>
    </div>

    <div class="row">
        <?php

           if($posts_query->have_posts()){
            while ($posts_query->have_posts()) {
                $posts_query->the_post();
                $post_id = get_the_ID();
                $post_data[$post_id] = array(
                    'titulo' => get_field('titulo', $post_id),
                    'resumen' => get_field('resumen', $post_id),
                    'fecha' => get_field('fecha', $post_id),
                    'lugar' => get_field('lugar', $post_id),
                    'contenido' => get_field('contenido', $post_id)
                );
            ?>
        <div class='col-sm-4'>
            <div class='card' style='margin-bottom: 25px;'>
                <div class='card-body'>
                    <p class='card-text'><small class='text-muted'><?php echo get_field('fecha', $post_id); ?> |
                            <?php echo get_field('lugar', $post_id); ?></small></p>
                    <h5 class='card-title'><?php echo get_field('titulo', $post_id); ?></h5>
                    <p class='card-text'><?php echo get_field('resumen', $post_id); ?></p>

                    <a 
                    href="<?php echo esc_url($url_item) ?? '#'; ?>&id_comunicado=<?php echo $post_id ?? ''; ?>">
                        <p class='text-lg-end'>Ver comunicado <i class='bi bi-arrow-right'></i></p>
                    </a>
                    <!-- button ver comunicado en modal -->
                    <!-- <a href="#"><p class='text-lg-end ver-comunicado' data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-post-id="<?php echo $post_id; ?>">Ver comunicado <i class='bi bi-arrow-right'></i></p></a> -->
                </div>
                <div class='card-footer bg-transparent' style='border: none;'>

                </div>
            </div>
        </div>

        <?php
            }
                wp_reset_postdata();
            } else {
                echo 'No hay registro(s).';
            }?>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" style="max-width: 800px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Comunicado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 id="modal-titulo"></h5>
                <div id="modal-contenido" style="white-space: pre-wrap;"></div>
            </div>
        </div>
    </div>
</div>

<?php
// Imprimir los datos de todas las publicaciones como un objeto JavaScript
echo '<script>';
echo 'const postData = ' . json_encode($post_data) . ';';
echo '</script>';
?>

<script>
document.querySelectorAll('.ver-comunicado').forEach(item => {
    item.addEventListener('click', event => {
        const postId = item.getAttribute('data-post-id');
        const titulo = document.getElementById('modal-titulo');
        const contenido = document.getElementById('modal-contenido');

        const post = postData[postId];

        titulo.textContent = post.titulo;
        contenido.textContent = post.contenido;
    });
});
</script>