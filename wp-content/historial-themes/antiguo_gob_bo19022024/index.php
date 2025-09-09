<?php get_template_part('header'); ?>


<!-- Section: carrusel de imagenes-->
<?php get_template_part('template/carrousel'); ?>
<!-- Section: carrusel de imagenes-->

<!-- Section: Tramites-->
<section>
    <?php get_template_part('template/tramites');
    ?>
</section>
<!-- Section: Tramites-->

<!-- Section: Servicios-->
<section>
    <?php get_template_part('template/servicios'); ?>
</section>
<!-- Section: Servicios-->


<!-- Section: Notas de prensa-->
<section>
    <?php
    get_template_part('template/notas-prensa');
    ?>
</section>
<!-- Section: Notas de prensa-->


<!-- Section: Comunicados-->
<section>
    <?php
    get_template_part('template/comunicados');
    ?>
</section>
<!-- Section: Comunicados-->


<!-- Section: Enlaces de interés -->
<section>

    <?php get_template_part('template/enlacesDeInteres'); ?>

</section>
<!-- Section: Enlaces de interés -->

<?php get_footer(); ?>