 <!-- Section: Bolivia a tu Servicio -->
 <section id="servicios-bolivia">

<?php
 $telefono = get_theme_mod('telefono_');
 $linea_gratuita = get_theme_mod('Linea_gratuita');
 $correo_electronico = get_theme_mod('Correo_electronico');
 ?>
<div class="container py-4">
    <div class="row mb-4">
        <div id="divider">
            <hr>
            <div>
                <h4>Bolivia a tu servicio</h4>
            </div>
        </div>

    </div>
    <!--Grid row-->
    <div class="row">

        <!--Grid column-->
        <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
            <p><i class="bi bi-telephone-fill"></i> Teléfono: <?php echo esc_html($telefono); ?></p>
            <p><i class="bi bi-telephone-fill"></i> Línea gratuita: <?php echo esc_html($linea_gratuita); ?></p>
            <p><i class="bi bi-envelope"></i></i> Correo electrónico: <?php echo esc_html($correo_electronico); ?></p>
        </div>
        <!--Grid column-->

        <!--Grid column-->
        <div class="col-lg-6 col-md-12 mb-4 mb-md-0 order-lg-2 text-lg-end">
            <h5><strong>Encuéntranos en nuestras redes sociales</strong></h5>


            <!-- Right -->
            <div>
                <?php
                 // Implementando hook rede social
                 get_template_part('template/redes-sociales');
                 ?>
            </div>

            <!-- Right -->
        </div>
        <!--Grid column-->
    </div>
    <!--Grid row-->
</div>
<!-- Grid container -->
</section>
<!-- Section: Boliviq a tu Servicio -->
