<?php

get_header();

?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container pt-2 fondo-default">
    <div class="row">
        <div class='col-sm-8'>
            <div class="pt-4" style='border: none;'>
                <div class="card-body pt-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                            <li class="breadcrumb-item active">
                                <?php
                                the_title();

                                ?>
                            </li>
                        </ol>
                    </nav>
                </div>

            </div>
        </div>
    </div>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <div class="texto-default">
            <div class="col-12 col-sm-12 col-md-10 col-lg-9">
                <?php
                the_title('<h2 class="entry-title">', '</h2>');
                the_content();
                ?>
            </div>
        </div>


    </article><!-- #post-<?php the_ID(); ?> -->
</div>


<?php
get_footer();
