<?php

get_header();


?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container pt-0 detalle-nota fondo-default">
    <?php
    if ($post) {
    ?>
        <div class="row">
            <div class='col-sm-8'>
                <div class="pt-4 pb-2" style='border: none;'>
                    <div class="card-body pt-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <?php echo get_field('titulo'); ?></li>

                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </div>
        <div class="row texto-default">

            <div class='col-12 col-sm-12 col-md-10 col-lg-9'>
                <div>

                    <div class="card-body pt-0">

                        <h2><?php echo get_field('titulo'); ?></h2>
                        <div class="d-flex justify-content-end " style='margin-bottom: 10px;'>
                            <?php
                            // Implementando hook rede social
                            get_template_part('template/compartir-redes-sociales');
                            ?>

                        </div>
                        <p class="card-text parrafo"><?php echo get_field('resumenTitulo'); ?></p>
                        <div class="pb-2">
                            <img src='<?php echo esc_url(get_field('imagen')['url']) ?>' class='card-img-top mx-auto'>
                            <p style="font-size: 12px;" class="pt-2 card-text"><?php echo get_field('infImagen'); ?></p>
                        </div>
                        <div style="font-size: 16px;font-weight: 700;""><?php echo get_field('lugar'); ?>, <?php echo get_the_date(); ?>
                        </div>
                        <div class=" pt-2" id="contenido-nota-prensa" style="text-align: justify;"><?php echo get_field('descripcion'); ?>
                        </div>
                    </div>
                    <!-- <div class="card-footer bg-transparent border-success">Footer</div> -->
                </div>

            </div>
            <!-- <div class='col-sm-4'>

        </div> -->

        </div>
    <?php
    } else {
        echo 'No hay registro';
    }
    ?>
</div>
<?php
get_footer();
