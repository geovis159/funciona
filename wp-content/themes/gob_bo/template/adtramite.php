<?php
/*
 * Template Name: Detalles tramite
 */

get_header();
if (!isset($_GET['id_tramite'])) {
    echo 'Identificador invalido';
}
$post_id = $_GET['id_tramite'];
$posts_por_pagina = 10;
$pagina_actual = (get_query_var('paged')) ? get_query_var('paged') : 1;
$indicePrimerElemento = ($pagina_actual - 1) * $posts_por_pagina;
$indiceUltimoElemento = $indicePrimerElemento + $posts_por_pagina - 1;

if ($post_id) :
    $codigo = get_field('codigo', $post_id);
    $descripcion = get_field('descripcion', $post_id);
    $tramite = get_field('tramite', $post_id);
    $dirigido = get_field('dirigido', $post_id);
    $detalles = get_field('detalles', $post_id);
    $requisitos = get_field('requisitos', $post_id);
    $obtenido = get_field('obtenido', $post_id);
    $vigencia = get_field('vigencia', $post_id);
    $costo = get_field('costo', $post_id);
?>
    <section id="actualizacion-tramite">
        <div class="container p-4 texto-descripcion-sitio">
            <div class="row mb-2">
                <div class="col-12">
                    <h2 class=''>Actualizacion de Datos <br>
                        <?php echo esc_html($tramite) . " " . esc_html($codigo); ?>
                    </h2>
                    <small>
                        <p class='card-text'> Modalidades | <b class="px-2 ">
                                Virtual <i class="bi bi-phone px-2"></i>
                                Presencial <i class="bi bi-people px-2"></i>
                            </b></p>
                    </small>
                </div>
            </div>
            <div class="row">
                <div class=" col-12 col-md-8">
                    <div class="row">
                        <div class='col-12 m-1 my-3'>
                            <a class="link-dark" data-bs-toggle="collapse" href="#collapseDescripcion" role="button" aria-expanded="false" aria-controls="collapseDescripcion" style="text-decoration: none;">
                                <div class='card card' style='border-radius: 10px;'>
                                    <div class='card-body' style="display: flex; justify-content: space-between;">
                                        <h5 class="p-0 m-0 "><b class="p-0 m-0">Descripción</b>
                                        </h5>
                                        <i class="bi bi-chevron-compact-down"></i>
                                    </div>
                                    <div class="collapse show" id="collapseDescripcion">
                                        <hr class="hr p-0 m-0  texto-descripcion-sitio">
                                        <div class="p-3  texto-descripcion-sitio" style="white-space: pre-wrap;">
                                            <?php echo $descripcion; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class='col-12 m-1 my-3'>
                            <a class="link-dark" data-bs-toggle="collapse" href="#collapseDirigido" role="button" aria-expanded="false" aria-controls="collapseDirigido" style="text-decoration: none;">
                                <div class='card card ' style='border-radius: 10px;'>
                                    <div class='card-body' style="display: flex; justify-content: space-between;">
                                        <h5 class="p-0 m-0 "><b class="p-0 m-0">¿A quién va dirigido?</b></h5>
                                        <i class="bi bi-chevron-compact-down"></i>
                                    </div>
                                    <div class="collapse" id="collapseDirigido">
                                        <hr class="hr p-0 m-0  texto-descripcion-sitio">
                                        <div class="p-3 texto-descripcion-sitio" style="white-space: pre-wrap;">
                                            <?php echo $dirigido; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class='col-12 m-1 my-3'>
                            <a class="link-dark" data-bs-toggle="collapse" href="#collapseDetalles" role="button" aria-expanded="false" aria-controls="collapseDetalles" style="text-decoration: none;">
                                <div class='card card ' style='border-radius: 10px;'>
                                    <div class='card-body' style="display: flex; justify-content: space-between;">
                                        <h5 class="p-0 m-0 "><b class="p-0 m-0">Detalles</b></h5>
                                        <i class="bi bi-chevron-compact-down"></i>
                                    </div>
                                    <div class="collapse" id="collapseDetalles">
                                        <hr class="hr p-0 m-0  texto-descripcion-sitio">
                                        <div class="p-3 texto-descripcion-sitio" style="white-space: pre-wrap;">
                                            <?php echo $detalles; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class='col-12 m-1 my-3'>
                            <a class="link-dark" data-bs-toggle="collapse" href="#collapseRequisitos" role="button" aria-expanded="false" aria-controls="collapseRequisitos" style="text-decoration: none;">
                                <div class='card card ' style='border-radius: 10px;'>
                                    <div class='card-body' style="display: flex; justify-content: space-between;">
                                        <h5 class="p-0 m-0 "><b class="p-0 m-0">Requisitos</b></h5>
                                        <i class="bi bi-chevron-compact-down"></i>
                                    </div>
                                    <div class="collapse" id="collapseRequisitos">
                                        <hr class="hr p-0 m-0  texto-descripcion-sitio">
                                        <div class="p-3 texto-descripcion-sitio" style="white-space: pre-wrap;">
                                            <?php echo $requisitos; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class='col-12 m-1 my-3'>
                            <a class="link-dark" data-bs-toggle="collapse" href="#collapseDocumento" role="button" aria-expanded="false" aria-controls="collapseDocumento" style="text-decoration: none;">
                                <div class='card card ' style='border-radius: 10px;'>
                                    <div class='card-body' style="display: flex; justify-content: space-between;">
                                        <h5 class="p-0 m-0 "><b class="p-0 m-0">Documento obtenido</b></h5>
                                        <i class="bi bi-chevron-compact-down"></i>
                                    </div>
                                    <div class="collapse" id="collapseDocumento">
                                        <hr class="hr p-0 m-0  texto-descripcion-sitio">
                                        <div class="p-3 texto-descripcion-sitio" style="white-space: pre-wrap;">
                                            <?php echo $obtenido; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class='col-12 m-1 my-3'>
                            <a class="link-dark" data-bs-toggle="collapse" href="#collapseVigencia" role="button" aria-expanded="false" aria-controls="collapseVigencia" style="text-decoration: none;">
                                <div class='card card ' style='border-radius: 10px;'>
                                    <div class='card-body' style="display: flex; justify-content: space-between;">
                                        <h5 class="p-0 m-0 "><b class="p-0 m-0">Vigencia del documento obtenido</b></h5>
                                        <i class="bi bi-chevron-compact-down"></i>
                                    </div>
                                    <div class="collapse" id="collapseVigencia">
                                        <hr class="hr p-0 m-0  texto-descripcion-sitio">
                                        <div class="p-3 texto-descripcion-sitio" style="white-space: pre-wrap;">
                                            <?php echo $vigencia; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class='col-12 m-1 my-3'>
                            <a class="link-dark" data-bs-toggle="collapse" href="#collapseCosto" role="button" aria-expanded="false" aria-controls="collapseCosto" style="text-decoration: none;">
                                <div class='card card ' style='border-radius: 10px;'>
                                    <div class='card-body' style="display: flex; justify-content: space-between;">
                                        <h5 class="p-0 m-0 "><b class="p-0 m-0">Costo</b></h5>
                                        <i class="bi bi-chevron-compact-down"></i>
                                    </div>
                                    <div class="collapse" id="collapseCosto">
                                        <hr class="hr p-0 m-0  texto-descripcion-sitio">
                                        <div class="p-3 texto-descripcion-sitio" style="white-space: pre-wrap;">
                                            <?php echo $costo; ?> bs
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
                <div class=" col-12 col-md-4 px-5">
                    <div class='card card p-2 text-center' style='border-radius: 20px;'>
                        <div class='card-body'>
                            <h4 class='card-title'><b> ¿Necesitas más Ayuda?</b></h4>
                            <p class='card-text'>Encuentranos en redes sociales</p>
                            <div>
                                <div>
                                    <?php
                                    // Implementando hook rede social
                                    get_template_part('template/redes-cociales');
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
<?php
endif;
?>
<?php
get_footer();
