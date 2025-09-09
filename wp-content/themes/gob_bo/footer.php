<footer class="text-lg-start">

    <!-- Section: Contacto  -->
    <?php


    $the_slug = 'lista-direcciones-page';
    $args = array(
        'name' => $the_slug,
        'post_type' => 'page',
        'post_status' => 'publish',
        'posts_per_page' => 1
    );
    $posts_direcciones = get_posts($args);
    $post_id_lista_direcciones = count($posts_direcciones) > 0 ? $posts_direcciones[0]->ID : '';
    if (count($posts_direcciones) == 0) {
        // Datos de la nueva página para lista de trámites
        $page_data = array(
            'post_name' => 'lista-direcciones-page',
            'post_title' => 'Página lista de direcciones (Template)',
            'post_content' => '',
            'post_status' => 'publish',
            'post_type' => 'page',
            'post_author' => 1,
            'page_template' => 'template/direcciones-template.php',
        );
        $page_id = wp_insert_post($page_data);
        if (!is_wp_error($page_id)) {
            $post_id_lista_direcciones = $page_id;
        }
    }

    // Link para página de lista de tramites
    $enlacePaginaDirecciones = get_permalink($post_id_lista_direcciones);



    $titulo = get_theme_mod('titulo_footer');
    $telefono = get_theme_mod('telefono_footer');
    $linea_gratuita = get_theme_mod('Linea_gratuita_footer');
    $correo_electronico = get_theme_mod('Correo_electronico_footer');
    $logo_derecho = get_theme_mod('logo_derecho_footer');
    $logo_central = get_theme_mod('logo_central_footer');
    $pie_de_pagina = get_theme_mod('pie_de_pagina_footer');

    $id_terminos = get_theme_mod('termino_condiciones');
    $id_mapa_sitio = get_theme_mod('mapa_sitio');

    $id_politica_privacidad = get_theme_mod('politicas_privacidad');
    ?>
    <section id="pie-pagina">
        <div style="position: relative; width: 100%; height: 100%;">
            <div style="position: absolute;top: 0%;right:0%;color: black;pointer-events: none;">
                <img height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-footer.png'); ?>" alt="Bolivia">
            </div>

            <div class="container" style="position: relative; z-index: 1;">
                <div class="row my-4">
                    <div id="divider">
                        <hr>
                        <div>
                            <h4>Contacto</h4>
                        </div>
                    </div>
                </div>
                <!--Grid row-->
                <div
                    class="row">
                    <!--Grid column-->
                    <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
                        <h5
                            class="footer-titulo"><?php echo esc_html($titulo); ?>
                        </h5>

                        <p>
                            <i class="bi bi-geo-alt"></i>
                            Direcciones:
                            <a href="<?= esc_url($enlacePaginaDirecciones) ? esc_url($enlacePaginaDirecciones) : '#'; ?>">
                                Ver todas las direcciones
                                <i class='bi bi-arrow-right'></i>
                            </a>
                        </p>
                        <p>
                            <i class="bi bi-telephone-fill"></i>
                            Teléfono:
                            <?php echo esc_html($telefono); ?>
                        </p>
                        <p>
                            <i class="bi bi-telephone-fill"></i>
                            Línea gratuita:
                            <?php echo esc_html($linea_gratuita); ?>
                        </p>
                        <p>
                            <i class="bi bi-envelope"></i>
                            Correo electrónico:
                            <?php echo esc_html($correo_electronico); ?>
                        </p>
                    </div>
                    <!--Grid column-->

                    <!--Grid column-->
                    <div
                        class="col-lg-6 col-md-12 mt-md-5 mb-3 order-lg-2 text-lg-end">

                        <h5><strong>Encuéntranos en nuestras redes sociales</strong></h5>


                        <!-- Right -->
                        <div>
                            <?php
                            // Implementando hook rede social
                            get_template_part('template/redes-sociales');
                            ?>
                        </div>

                    </div>
                    <!--Grid column-->
                </div>
                <!--Grid row-->

                <div
                    id="logo-container" class="text-center">
                    <!-- <img style="width: 166px; height: 83px; object-fit: contain;" src="<?php echo esc_html($logo_central); ?>" alt="Logo" class="img-fluid" width="250" height="150"> -->

                    <?php
                    if (strlen($logo_central) > 0) { ?>
                        <img
                            style="width: 166px; height: 83px; object-fit: contain;" src="<?php echo esc_html($logo_central); ?>" alt="Logo" class="img-fluid" width="250" height="150">

                    <?php
                    }
                    ?>
                </div>


            </div>
        </div>


        <!-- Grid container -->
    </section>

    <div style="background-image:url(<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-cinta.png'); ?>); background-repeat:repeat-x; background-size: contain; height: 48px; "></div>

    <hr class="hr">
    </hr>
    <div class="text-center">

        <?php if ($id_terminos): ?>
            <a class="footer-credito text-center pe-2" target="_blank" href="<?php echo esc_url(get_permalink($id_terminos)); ?>" style="text-decoration: none;">Términos y codiciones de uso
                <i class="bi bi-arrow-right-short"></i>
            </a>
        <?php endif; ?>
        <?php if ($id_politica_privacidad): ?>
            <a class="footer-credito text-center pe-2" target="_blank" href="<?php echo esc_url(get_permalink($id_politica_privacidad)); ?>" style="text-decoration: none;">Políticas de privacidad
                <i class="bi bi-arrow-right-short"></i>
            </a>
        <?php endif; ?>
        <?php if ($id_mapa_sitio): ?>
            <a class="footer-credito text-center" target="_blank" href="<?php echo esc_url(get_permalink($id_mapa_sitio)); ?>" style="text-decoration: none;">Mapa del sítio
                <i class="bi bi-arrow-right-short"></i>
            </a>
        <?php endif; ?>


    </div>

    <!-- Pie de pagina -->
    <div id="pie-pagina" class="footer-credito text-center mb-3">
        <a class="" href="#" style="text-decoration: none;"><?php echo esc_html($pie_de_pagina); ?></a>
    </div>
    <!-- Pie de pagina -->
    <!-- Section: Contacto  -->


</footer>

<!-- Footer -->

<?php wp_footer(); ?>
</body>

</html>