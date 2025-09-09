<?php

get_header();



$cursos = get_post_meta(get_the_ID(), '_curso_programados', true);
?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container pt-0 fondo-default detalle-nota">
    <?php
    if ($post) {
    ?>
        <div class="row">
            <div class='col-sm-8'>
                <div class="py-4" style='border: none;'>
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

            <div class='col-sm-8'>
                <div class="py-2" style='border: none;'>

                    <div class="card-body pt-0">

                        <h2><?php echo get_field('titulo'); ?></h2>
                        <div>

                            <small>
                                <p class='card-text'> Modalidad <?php echo get_field('modalidad') == 'virtual' ? '<b class="px-2 ">
                                        Virtual <i class="bi bi-phone px-2"></i>
                                    | </b> ' : '<b class="px-2 ">
                                    Presencial <i class="bi bi-people px-2"></i>
                                | </b> ' ?>
                                    Tiempo de duración <b><?php echo get_field('duracion') ?> </b>
                                </p>

                            </small>


                        </div>
                        <div class="text-lg-end" style='margin-bottom: 20px;'>
                            <?php
                            // Implementando hook rede social
                            get_template_part('template/compartir-redes-sociales');
                            ?>

                        </div>
                        <p class="card-text parrafo"><?php echo get_field('resumenTitulo'); ?></p>
                        <div class="pb-4">
                            <img src='<?php echo esc_url(get_field('imagen')['url']) ?>' class='card-img-top mx-auto'>
                            <p style="font-size: 12px;" class="pt-2 card-text"><?php echo get_field('infImagen'); ?></p>
                        </div>

                        <div class="pt-2" id="contenido-nota-prensa" style="text-align: justify;"><?php echo get_field('descripcion'); ?></div>

                        <h4 class="card-title"> Cursos programados
                        </h4>
                        <div class="row p-4">

                            <?php if ($cursos):
                                foreach ($cursos as $curso):
                            ?>
                                    <div class="col-12 col-md-6 ">
                                        <p class='card-text pb-2'>
                                            <b>Identificador</b> <?php echo $curso['codigo'] ?>
                                        </p>
                                        <p class='card-text '>
                                            <b>Fecha de inicio</b> <?php echo $curso['fecha'] ?>
                                        </p>
                                        <hr>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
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
