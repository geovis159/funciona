<?php get_template_part('header'); ?>


<?php
$param_busqueda = isset($_GET['s']) ? $_GET['s'] : '-1';
if ($param_busqueda != '-1') {
    get_template_part('template/template-buscar_contenido');
} else {
?>
    <!-- Section: carrusel de imagenes-->
    <?php get_template_part('template/lista-carrousel'); ?>
    <!-- Section: carrusel de imagenes-->

    <img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

    <?php if (is_active_sidebar('sidebar-1')) {
        dynamic_sidebar('sidebar-1');
    } ?>

<?php }
get_footer(); ?>