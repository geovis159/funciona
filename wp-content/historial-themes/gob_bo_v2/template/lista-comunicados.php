<?php

/*
* Template Name: Lista de comunicados
*/

get_header();

$posts_por_pagina = 9;
$pagina_actual = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

$post_type = 'comunicados';
$post_type_enlace = 'enlacep';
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
  'posts_per_page' => $posts_por_pagina,
  'paged' => $pagina_actual,
  'fields' => 'ids' 
);

$posts_query = new WP_Query($args);

?>


<div class="container p-4 pt-0">
    <div class="row">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    Lista de comunicados</li>

            </ol>
        </nav>
        <p class="h1">Comunicados</p>
    </div>

    <?php if($posts_query->have_posts()){ ?>

    <div class="row">
        <?php 
        if ($posts_query->have_posts()):
            for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
                if ($i >= $posts_query->found_posts) {
                    break; 
                }
                $posts_query->the_post();
                $post_id = get_the_ID();

                $archivo = get_field('archivo_pdf', $post_id);
                $url_archivo = isset($archivo['url']) ? $archivo['url']: '#';
                $post_data[$post_id] = array(
                    'titulo' => get_field('titulo', $post_id),
                    'resumen' => get_field('resumen', $post_id),
                    'fecha' => get_field('fecha', $post_id),
                    'lugar' => get_field('lugar', $post_id),
                    'contenido' => get_field('contenido', $post_id)
                );
        ?>
        <div class='col-sm-12'>
            <div class='card ' style='margin-bottom: 25px;'>
                <div class='card-body'>
                    <p class='card-text'><small class='text-muted'><?php echo get_field('fecha', $post_id); ?> |
                            <?php echo get_field('lugar', $post_id); ?></small></p>
                    <h5 class='card-title'><?php echo get_field('titulo', $post_id); ?></h5>
                    <p class="card-text"><?php echo get_field('resumen', $post_id); ?></p>
                </div>
                <div class='card-footer bg-transparent' style='border: none;'>
                    <div class="d-flex justify-content-end">
                        <a href="<?php echo $url_archivo; ?>" class="btn" role="button" style='border: none;'>Descargar
                            PDF <i class="bi bi-download"></i></a>


                        <a href="<?php echo esc_url($url_item) ?? '#'; ?>&id_comunicado=<?php echo $post_id ?? ''; ?>" class="btn" role="button" style='border: none;'>
                            <p class='text-lg-end'>Ver comunicado
                                <i class='bi bi-arrow-right'></i>
                            </p>
                        </a>
                        <!-- button ver comunicado en modal -->
                        <!-- <a href="#" class="btn" role="button" style='border: none;'>
                            <p class='text-lg-end ver-comunicado' data-bs-toggle="modal"
                                data-bs-target="#staticBackdrop" data-post-id="<?php echo $post_id; ?>">Ver comunicado
                                <i class='bi bi-arrow-right'></i>
                            </p>
                        </a> -->
                    </div>
                </div>


            </div>
        </div>
        <?php } 
            endif;?>
    </div>

    <div class="row">
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <?php 
                $pagination_args = array(
                    'base'         => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                    'format'       => '?paged=%#%',
                    'total'        => $posts_query->max_num_pages,
                    'current'      => max(1, get_query_var('paged')),
                    'show_all'     => false,
                    'end_size'     => 1,
                    'mid_size'     => 2,
                    'prev_next'    => true,
                    'prev_text'    => __('&laquo; Anterior'),
                    'next_text'    => __('Siguiente &raquo;'),
                    'type'         => 'array',
                    'add_args'     => false,
                    'add_fragment' => '',
                );
                $pagination_links = paginate_links($pagination_args);
                if ($pagination_links) {
                    foreach ($pagination_links as $link) {
                        $link_with_class = str_replace('page-numbers', 'page-link', $link);
                        if (strpos($link_with_class, 'current') !== false) {
                            echo "<li class='page-item active'>$link_with_class</li>";
                        } else {
                            echo "<li class='page-item'>$link_with_class</li>";
                        }
                    }
                }
        ?>
            </ul>
        </nav>
    </div>

    <?php 
    } else {
        echo 'No hay registro(s).';
    }
    ?>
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
<?php
get_footer();