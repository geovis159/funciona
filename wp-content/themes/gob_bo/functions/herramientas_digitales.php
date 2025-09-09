<?php
/*
* Template Name: Lista de herramientas
*/

get_header();

$args = array(
    'post_type' => 'herramienta',
    'posts_per_page' => -1, 
);

$posts_query = new WP_Query($args);
?>

<img style="position: absolute;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container py-4 pt-0 list-herramienta" id="herramienta">
    <div class="row mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lista de herramientas</li>
            </ol>
        </nav>
        <h1>Herramientas</h1>
    </div>

    <?php if ($posts_query->have_posts()) { ?>
        <div class="row">
            <?php
            while ($posts_query->have_posts()) {
                $posts_query->the_post();
                $post_id = get_the_ID();
                $titulo = get_field('titulo', $post_id); 
                $descripcion = get_field('descripcion', $post_id); 
                $archivo = get_field('enlace', $post_id); 
                $url_archivo = isset($archivo) ? $archivo : '#';
                $imagen = get_field('imagen', $post_id); 
                ?>

                <div class="col-12 mb-3">
                    <div class="d-flex align-items-center border p-3 rounded">
                        <div class="me-3">
                                <img src="<?php echo esc_url($imagen['url']); ?>" width="50" height="50">
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-1"><?php echo esc_html($titulo); ?></h5>
                            <p class="text-muted mb-0"><?php echo esc_html($descripcion); ?></p>
                        </div>
                        <div>
                            <a href="<?php echo esc_url($url_archivo); ?>" class="btn btn-outline-secondary" target="_blank">
                                Ir a la herramienta
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <p>No hay herramientas disponibles.</p>
    <?php } ?>

</div>

<?php
get_footer();
?>
