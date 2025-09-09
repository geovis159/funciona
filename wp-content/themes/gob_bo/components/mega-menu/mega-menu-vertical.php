<?php
/*
 **  Seccion: Mega - menu vertical
 **  Descripción: Componente de mega menu vertical responsivo
 */

?>
<div class="mostrar-en-movil">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">

            <div class="offcanvas offcanvas-start fondo" tabindex="-1" id="main-menu-vertical" aria-labelledby="offcanvasNavbarLabel">
                <!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel"> -->
                <div class="offcanvas-header">
                    <a href="<?php echo esc_url(home_url('/')); ?>" style="text-decoration: none;" id="theme-toggle" class="btn"><i class=" icono-color bi bi-house-door-fill"></i></a>

                    <button class='btn' class="icono-color" data-bs-dismiss="offcanvas" aria-label="Close"><i class=" icono-color bi bi-x-lg"></i></button>
                </div>
                <div class="offcanvas-body fondo">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'main-menu',
                            'container' => false,
                            'menu_class' => '',
                            'fallback_cb' => '__return_false',
                            'items_wrap' => '<ul id="%1$s" class="navbar-nav me-auto mb-2 mb-md-0 %2$s" style="--bs-scroll-height: 100px; padding-left: 0.15rem">%3$s</ul>',
                            'depth' => 3,
                            'walker' => new wp_nav_menu_walker_vertical()
                        )
                    );
                    ?>
                </div>
                <!-- </div> -->
            </div>
        </div>
    </nav>
</div>