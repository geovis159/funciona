<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.1/css/all.css" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Gob.bo</title>
    <?php wp_head(); ?>
</head>

<body>
    <header class="text-dark ">
        <div style="background-color: #dee2e6;">
            <div class="container px-4 py-1">
                <div class="row">
                    <div class="col p-0 m-0">
                            <div class="dropdown p-0 m-0">
                                <img class="mx-2" height="15" width="auto"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bandera-bolivia.png'); ?>"
                                alt="Bolivia">
                                <?php
                                    $descripcion_sitio='Sitio oficial del estado plurinacional de Bolivia';
                                ?>
                                <small class="text-muted"><?php echo $descripcion_sitio;?></small>

                                    <button class="btn btn-link text-dark px-1 py-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                                        <i class="bi bi-info-circle py-0"></i>
                                    </button>

                                <div class="collapse" id="collapseExample">
                                    <div class="row">
                                        <div class="col d-flex">
                                            <div class="p-1">
                                                <i class="bi bi-buildings" style="font-size: 3em;"></i>
                                                </div>
                                                <div class="p-1">
                                                    <small>
                                                        <b>Uso de .gob.bo</b>
                                                        <p>
                                                            Los portales oficiales del Estado Plurinacional de Bolivia <br>
                                                            emplean el dominio .gob.bo de forma exclusiva.  
                                                        </p>
                                                    </small>
                                                </div>                                               
                                            </div>
                                            <div class="col d-flex">
                                                <div class="p-1"> 
                                                <i class="bi bi-lock" style="font-size: 3em;"></i>
                                                </div>
                                                <div class="p-1">
                                                    <small>
                                                        <b>Uso de https://</b>
                                                        <p>
                                                        Los portales oficiales incorporan en sus direcciones el protocolo https:// y/o
                                                        muestran un candado en la barra de direccion del navegador. <br>
                                                        Esto significa que estás conectado a un dominio .gob.bo de manera segura.
                                                        <br>Se sugiere compartir información sensible únicamnete con portales oficiales asegurados.    
                                                    </p>
                                                    </small>
                                                </div>                                               
                                            </div>
                                    </div>
                                </div>
                            </div>
                      
                    </div>
                </div>
            </div>
        </div>
    </header>
    <?php get_template_part('template/header-buscar'); ?>
    <?php get_template_part('template/header-logo'); ?>
    <?php get_template_part('components/mega-menu/mega-menu'); ?>
    <br>