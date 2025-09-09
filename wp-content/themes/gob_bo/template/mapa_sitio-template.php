<?php
/*
* Template Name: Template -  Mapa de sitio
*/

get_header();

?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container p-4 fondo-default">
    <div class="row">
        <div class="col-12 col-md-12">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php the_title(); ?></li>

                    </ol>
                </nav>
                <?php the_title('<h2 class="titulo-pagina">', '</h2>'); ?>


                <div class="texto-default">
                    <?php the_content() ?>
                </div>
                <?php

                $walker_map = new Wp_mapa_sitio_walker();

                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'menu_class'     => '',
                    'container'      => false,
                    'depth'          => 3,
                    'walker'         => $walker_map,
                ));
                ?>


            </article>
        </div>
    </div>
</div>


<?php
get_footer();
?>