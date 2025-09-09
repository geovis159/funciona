<?php

get_header();
// $respuesta = gobbo_api_obtener_tramite($post->post_mime_type);
global $post;
$slug = $post->post_name;
$url = gobbo_api_obtener_url();
$url_armado = $url . '/tramites/embed/' . $slug;
?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container pt-0 detalle-nota fondo-default">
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
                                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/index.php/lista-servicios-page')); ?>">servicios</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <?php echo get_field('titulo'); ?></li>

                            </ol>
                        </nav>
                    </div>

                </div>
            </div>



        </div>


        <?php if (get_field('api_gobbo')): ?>
            <section style="z-index: 3;" id="actualizacion-tramite">
                <div style="z-index: 4;" class="container py-4 fondo-default texto-descripcion-sitio">
                    <div class="row">
                        <div class="col-12 col-md-12">
                            <iframe id='myIframe' style="border-radius: 20px; border:none; z-index: 5; overflow: auto; width: 100%;" src="<?php echo $url_armado ?>">
                            </iframe>
                        </div>
                    </div>
                </div>
            </section>


        <?php else: ?>
            <div class="row">

                <div class='col-sm-8'>
                    <div class="py-2" style='border: none;'>

                        <div class="card-body pt-0">

                            <h2><?php echo get_field('titulo'); ?></h2>
                            <div class="text-lg-end">
                                <?php
                                // Implementando hook rede social
                                // get_template_part('template/redes-sociales');
                                ?>

                            </div>


                            <div class="texto-default" id="contenido-nota-prensa" style="text-align: justify;"><?php echo get_field('contenido'); ?></div>
                        </div>
                        <!-- <div class="card-footer bg-transparent border-success">Footer</div> -->
                    </div>

                </div>
                <!-- <div class='col-sm-4'>

</div> -->

            </div>
        <?php endif; ?>
    <?php
    } else {
        echo 'No hay registro';
    }
    ?>
</div>


<script>
    var url = <?php echo json_encode($url_armado); ?>;
    const themeToggle = document.getElementById('theme-toggle');
    var iframe = document.getElementById('myIframe');
    var userTheme = localStorage.getItem('theme');
    cambiar_tema_iframe(userTheme == 'dark' ? 'light' : 'dark');
    themeToggle.addEventListener('click', function() {
        userTheme = localStorage.getItem('theme');
        cambiar_tema_iframe(userTheme);
    })

    function cambiar_tema_iframe(theme) {
        if (theme == 'dark') {
            iframe.setAttribute('src', url + '?theme=light');
        } else {
            iframe.setAttribute('src', url + '?theme=dark');
        }
    }
</script>
<script>
    var base_url = url.toString().split('.bo')[0] + '.bo';
    window.addEventListener('message', (event) => {
        // // Asegúrate de validar el origen del mensaje
        if (event.origin !== base_url) {
            return;
        }

        // Procesa el mensaje recibido
        if (event.data.type === 'setHeight') {
            const iframe = document.getElementById('myIframe');
            iframe.style.height = event.data.valor + 'px';
        }
    });
</script>
<?php
get_footer();
