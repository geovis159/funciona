<!-- Footer -->
<footer class="bg-white text-lg-start">

    <!-- Section: Bolivia a tu Servicio -->
    <?php get_template_part('template/canales-servicio'); ?>
    <!-- Section: Bolivia a tu Servicio -->

    <!-- Section: Contacto  -->
    <?php 
        $titulo = get_theme_mod('titulo_footer');
        $telefono = get_theme_mod('telefono_footer');
        $linea_gratuita = get_theme_mod('Linea_gratuita_footer');
        $correo_electronico = get_theme_mod('Correo_electronico_footer');
        $logo_derecho = get_theme_mod('logo_derecho_footer');
        $logo_central = get_theme_mod('logo_central_footer');
        $pie_de_pagina = get_theme_mod('pie_de_pagina_footer');
    ?>
    <section>
        <div class="container p-4">
            <div class="row mb-4">
                <div class="col-lg-1" style="max-width: 50px;">
                    <hr class="hr text-success " style="border-width: 3px;">
                    </hr>
                </div>
                <div class="col-lg-1">
                    <h4 class='card-title text-success'>Contacto</h4>
                </div>
                <div class="col-lg">
                    <hr class="hr text-success " style="border-width: 3px;">
                    </hr>
                </div>
            </div>
            <!--Grid row-->
            <div class="row">
                <!--Grid column-->
                <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
                    <h5 class="text-uppercase"><?php echo esc_html($titulo); ?></h5>

                    <p>
                        <i class="bi bi-geo-alt"></i> Direcciones: <a href="#">Ver todas las direcciones</a>
                    </p>
                    <p><i class="bi bi-telephone-fill"></i> Teléfono: <?php echo esc_html($telefono); ?></p>
                    <p>
                        <i class="bi bi-telephone-fill"></i> Línea gratuita: <?php echo esc_html($linea_gratuita); ?>
                    </p>
                    <p><i class="bi bi-envelope"></i> Correo electrónico: <?php echo esc_html($correo_electronico); ?>
                    </p>
                </div>
                <!--Grid column-->

                <!--Grid column-->
                <div class="col-lg-6 col-md-12 mb-4 mb-md-0 order-lg-2 text-lg-end">

                    <!--Grid row para las nuevas columnas-->
                    <div class="row">
                        <!--Columna de imagen-->
                        <div class="col-md-12 mb-4">
                            <img src="<?php echo esc_html($logo_derecho); ?>" alt="Logo" width="400" height="100">
                        </div>
                        <!--Fin Columna de imagen-->

                        <!--Columna de texto-->
                        <!-- <div class="col-md-6 mb-4 text-lg-start">
                            <p>
                                MINISTERIO DE JUSTICIA Y TRANSPARENCIA INSTITUCIONAL
                            </p>
                        </div> -->
                        <!--Fin Columna de texto-->
                    </div>
                    <!--Fin Grid row para las nuevas columnas-->
                </div>
                <!--Grid column-->
            </div>
            <!--Grid row-->
        </div>
        <!-- Grid container -->

        <div class="text-center">
            <img src="<?php echo esc_html($logo_central); ?>" alt="Logo" class="img-fluid" width="250" height="150">
        </div>
    </section>
    <!-- Section: Contacto  -->

    <!-- Pie de pagina -->
    <div class="text-center p-4">
        <a class="text-reset fw-bold" href="http://localhost:8090/"
            style="text-decoration: none;"><?php echo esc_html($pie_de_pagina); ?></a>
    </div>
    <!-- Pie de pagina -->

</footer>
<!-- Footer -->

<?php wp_footer(); ?>
</body>

</html>