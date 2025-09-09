<?php
/*
 * Template Name: Lista template - Direcciones 
 */
get_header();
// Lista de departamento
$id_page = get_the_ID();
?>
<section id="direcciones">
    <div class="container p-0 texto-default">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php the_title(); ?></li>

            </ol>
        </nav>
        <?php the_title('<h2 class="titulo-pagina">', '</h2>'); ?>
        <div class="row gy-4">

            <div class="col-12 col-md-10 col-lg-9">

                <?php
                get_template_part('template/direccion');
                ?>
            </div>


        </div>
    </div>
</section>
<?php get_footer(); ?>