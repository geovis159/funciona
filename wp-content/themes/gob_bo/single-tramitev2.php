<?php

get_header();

$wp_api_external = plugin_dir_path(__FILE__) . '/api_external_tramites.php';
if (file_exists($wp_api_external)) {
    require_once $wp_api_external;
}

$url = gobbo_api_obtener_url();

$url_armado = $url . '/tramites/embed/' . get_field('slug_tramite');


?>

<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<section id="actualizacion-tramite">

    <div class="container p-4 fondo-default texto-descripcion-sitio">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php the_title(); ?> </li>

            </ol>
        </nav>
        <div class="row">
            <div class="col-12 col-md-12 ">
                <iframe id='myIframe' style="border-radius: 20px; border:none; z-index: 5; overflow: auto; width: 100%;" src="<?php echo $url_armado ?>">
                </iframe>
            </div>
        </div>
    </div>
</section>

<div id="contenido">

</div>
<?php
get_footer();
?>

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