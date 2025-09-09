<?php
/*
* Template Name: Notas de prensa
*/
global $wpdb;

$post_type = 'nota_prensa';
$meta_key = 'enlace_list';

// Realizar la consulta para obtener el meta_value
$meta_value = $wpdb->get_var(
    $wpdb->prepare(
        "SELECT pm.meta_value
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = %s
        AND pm.meta_key = %s",
        $post_type,
        $meta_key
    )
);

if (!$meta_value) {
    return;
} 

$meta_value_deserializado = maybe_unserialize($meta_value);
$enlace = $meta_value_deserializado['url'];
?>

<div class="container p-4">
    <div class="row mb-4">
        <div class="col-2">
            <h4 class='card-title text-success'>Servicios</h4>
        </div>
        <div class="col">
            <hr class="hr text-success ">
            </hr>
        </div>
    </div>
    <div class="row">
        <a href="<?php echo esc_url($enlace); ?>">
            <p class='text-lg-end'>Ver todos las notas <i class='bi bi-arrow-right'></i></p>
        </a>
    </div>

    <div class="row" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <?php 
           // Consulta para obtener todos los IDs de los posts del tipo especificado
           $args = array(
               'post_type' => $post_type, // Tipo de posts 
               'posts_per_page' => 6, // Obtener todos los posts del tipo especificado
               'fields' => 'ids' // Solicitar solo los IDs de las entradas
           );

           $posts_query = new WP_Query($args);
        
           if($posts_query->have_posts()){
            while ($posts_query->have_posts()) { 
                $posts_query->the_post();
                // Obtener el ID del post y mostrarlo
                $post_id = get_the_ID();
                
                ?>
        <div class='col-sm-4'>
            <div class='card ' style='margin-bottom: 25px;'>
                <img src='<?php echo esc_url(get_field('imagen', $post_id)['url']) ?>' class='card-img-top mx-auto'
                    alt='imagen' width='50' height='270'>
                <div class='card-body'>
                    <p class='card-text'><small class='text-muted'>
                            <?php echo get_field('fecha_de_publicacion', $post_id) ?> |
                            <?php echo get_field('lugar', $post_id) ?>
                        </small></p>
                    <h5 class='card-title'>
                        <?php echo get_field('titulo', $post_id);?>
                    </h5>

                </div>
                <div class='card-footer bg-transparent' style='border: none;'>
                    <a
                        href="<?php echo esc_url(get_field('enlace_item', $post_id)['url']) ?>&id_nota=<?php echo $post_id; ?>">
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