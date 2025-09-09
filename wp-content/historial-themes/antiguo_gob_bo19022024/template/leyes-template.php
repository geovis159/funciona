<?php
/*
* Template Name: Leyes template
*/

get_header();

?>
<div class="container p-4">

    <div class="row">
        <div class="col-10">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div>
                    <?php the_title('<h1 class="titulo-pagina">', '</h1>'); ?>
                    <table class="table">
                        <thead style="background-color: #E9ECEF;" class="">
                            <tr>
                                <th class="titulo-columna" scope="col">Título</th>
                                <th class="titulo-columna" scope="col">Descripción</th>
                                <th class="titulo-columna">Fecha de publicación</th>
                                <th class="titulo-columna" scope="col">Descargar</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $post_type = 'ley'; // tipo de post 

                            // Consulta para obtener todos los IDs de los posts del tipo especificado
                            $args = array(
                                'post_type' => $post_type, // Tipo de posts 
                                'posts_per_page' => -1, // Obtener todos los posts del tipo especificado
                                'fields' => 'ids' // Solicitar solo los IDs de las entradas
                            );

                            $posts_query = new WP_Query($args);

                            // Verificar si se encontraron posts del tipo especificado
                            if ($posts_query->have_posts()) {
                                // Iterar sobre los IDs de los posts
                                while ($posts_query->have_posts()) {
                                    $posts_query->the_post();
                                    // Obtener el ID del post y mostrarlo
                                    $post_id = get_the_ID();

                                    //Obtener la información  vinculada al POST 
                                    $titulo = get_field('titulo', $post_id);
                                    $descripcion = get_field('descripcion', $post_id);
                                    $fecha_de_publicacion = get_field('fecha_de_publicacion', $post_id);
                                    $field_value4 = get_field('descargar', $post_id);

                                    $url_final = isset($field_value4['url']) ? $field_value4['url'] : '#';

                            ?>
                                    <tr>
                                        <td><?php echo $titulo ?></td>
                                        <td><?php echo $descripcion ?></td>
                                        <td><?php echo $fecha_de_publicacion ?></td>
                                        <th scope="row">
                                            <a href="<?php echo $url_final ?>" target="_blank">
                                                <i class="bi bi-download text-dark"></i>
                                            </a>
                                        </th>
                                    </tr>
                            <?php
                                }
                                // Restaurar datos de la consulta original de WordPress
                                wp_reset_postdata();
                            } else {
                                echo 'No se encontraron ' . $post_type . '.';
                            }
                            ?>


                        </tbody>
                    </table>
                </div>


            </article><!-- #post-<?php the_ID(); ?> -->
        </div>
        <div class="col-2"> </div>
    </div>
</div>



<?php
get_footer();
