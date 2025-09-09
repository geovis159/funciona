<?php

get_header();


$codigo = get_field('codigo');
$descripcion = get_field('descripcion');
$tramite = get_field('tramite');
$dirigido = get_field('dirigido');
$detalles = get_field('detalles');
$requisitos = get_field('requisitos');
$obtenido = get_field('obtenido');
$vigencia = get_field('vigencia');
$costo = get_field('costo');
?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<section id="actualizacion-tramite">
    <div class="container py-4 fondo-default">
        <div class="row mb-2 texto-default">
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
                        <div class="link-dark" data-bs-toggle="collapse" href="#collapseDescripcion" role="button" aria-expanded="false" aria-controls="collapseDescripcion" style="text-decoration: none;">
                            <div class='fondo-paper texto-default card' style='border-radius: 10px;'>
                                <div class='card-body' style="display: flex; justify-content: space-between;">
                                    <h5 class="p-0 m-0 "><b class="p-0 m-0">Descripción</b>
                                    </h5>
                                    <i class="bi bi-chevron-compact-down"></i>
                                </div>
                                <div class="collapse show" id="collapseDescripcion">
                                    <hr class="hr p-0 m-0 ">
                                    <div class="p-3 ">
                                        <?php echo $descripcion; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class='col-12 m-1 my-3'>
                        <div class="link-dark" data-bs-toggle="collapse" href="#collapseDirigido" role="button" aria-expanded="false" aria-controls="collapseDirigido" style="text-decoration: none;">
                            <div class='fondo-paper texto-default card ' style='border-radius: 10px;'>
                                <div class='card-body' style="display: flex; justify-content: space-between;">
                                    <h5 class="p-0 m-0 "><b class="p-0 m-0">¿A quién va dirigido?</b></h5>
                                    <i class="bi bi-chevron-compact-down"></i>
                                </div>
                                <div class="collapse" id="collapseDirigido">
                                    <hr class="hr p-0 m-0 ">
                                    <div class="p-3">
                                        <?php echo $dirigido; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class='col-12 m-1 my-3'>
                        <div class="link-dark" data-bs-toggle="collapse" href="#collapseDetalles" role="button" aria-expanded="false" aria-controls="collapseDetalles" style="text-decoration: none;">
                            <div class='fondo-paper texto-default card ' style='border-radius: 10px;'>
                                <div class='card-body' style="display: flex; justify-content: space-between;">
                                    <h5 class="p-0 m-0 "><b class="p-0 m-0">Detalles</b></h5>
                                    <i class="bi bi-chevron-compact-down"></i>
                                </div>
                                <div class="collapse" id="collapseDetalles">
                                    <hr class="hr p-0 m-0 ">
                                    <div class="p-3">
                                        <?php echo $detalles; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class='col-12 m-1 my-3'>
                        <div class="link-dark" data-bs-toggle="collapse" href="#collapseRequisitos" role="button" aria-expanded="false" aria-controls="collapseRequisitos" style="text-decoration: none;">
                            <div class='fondo-paper texto-default card ' style='border-radius: 10px;'>
                                <div class='card-body' style="display: flex; justify-content: space-between;">
                                    <h5 class="p-0 m-0 "><b class="p-0 m-0">Requisitos</b></h5>
                                    <i class="bi bi-chevron-compact-down"></i>
                                </div>
                                <div class="collapse" id="collapseRequisitos">
                                    <hr class="hr p-0 m-0 ">
                                    <div class="p-3">
                                        <?php echo $requisitos; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class='col-12 m-1 my-3'>
                        <div class="link-dark" data-bs-toggle="collapse" href="#collapseDocumento" role="button" aria-expanded="false" aria-controls="collapseDocumento" style="text-decoration: none;">
                            <div class='fondo-paper texto-default card ' style='border-radius: 10px;'>
                                <div class='card-body' style="display: flex; justify-content: space-between;">
                                    <h5 class="p-0 m-0 "><b class="p-0 m-0">Documento obtenido</b></h5>
                                    <i class="bi bi-chevron-compact-down"></i>
                                </div>
                                <div class="collapse" id="collapseDocumento">
                                    <hr class="hr p-0 m-0 ">
                                    <div class="p-3">
                                        <?php echo $obtenido; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class='col-12 m-1 my-3'>
                        <div class="link-dark" data-bs-toggle="collapse" href="#collapseVigencia" role="button" aria-expanded="false" aria-controls="collapseVigencia" style="text-decoration: none;">
                            <div class='fondo-paper texto-default card ' style='border-radius: 10px;'>
                                <div class='card-body' style="display: flex; justify-content: space-between;">
                                    <h5 class="p-0 m-0 "><b class="p-0 m-0">Vigencia del documento obtenido</b></h5>
                                    <i class="bi bi-chevron-compact-down"></i>
                                </div>
                                <div class="collapse" id="collapseVigencia">
                                    <hr class="hr p-0 m-0 ">
                                    <div class="p-3">
                                        <?php echo $vigencia; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class='col-12 m-1 my-3'>
                        <div class="link-dark" data-bs-toggle="collapse" href="#collapseCosto" role="button" aria-expanded="false" aria-controls="collapseCosto" style="text-decoration: none;">
                            <div class='fondo-paper texto-default card ' style='border-radius: 10px;'>
                                <div class='card-body' style="display: flex; justify-content: space-between;">
                                    <h5 class="p-0 m-0 "><b class="p-0 m-0">Costo</b></h5>
                                    <i class="bi bi-chevron-compact-down"></i>
                                </div>
                                <div class="collapse" id="collapseCosto">
                                    <hr class="hr p-0 m-0 ">
                                    <div class="p-3">
                                        <?php echo $costo; ?> bs
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class=" col-12 col-md-4 px-5">
                <div class='fondo-paper texto-default card p-2 text-center' style='border-radius: 20px;'>
                    <div class='card-body'>
                        <h4 class='card-title'><b> ¿Necesitas más Ayuda?</b></h4>
                        <p class='card-text'>Encuentranos en redes sociales</p>
                        <div>
                            <div>
                                <?php
                                // get_template_part('template/redes-sociales');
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
get_footer();
