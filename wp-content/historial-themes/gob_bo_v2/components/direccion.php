<?php
/*
 * Template Name: Direcciones
 */
get_header();
// Lista de departamento
$lDepartamento = array("La Paz", "Cochabamba", "Santa Cruz", "Oruro", "Potosí", "Chuquisaca", "Tarija", "Beni", "Pando");
$id_page = get_the_ID();
?>
<div class="container p-4">
    <?
    $params_value = "Hola";
    if (isset($_GET['q'])) {
        $params_value = $_GET['q'];
    } else {
        $params_value = "A";
    }
    ?>
    <p class="text-start h4 mb-3" style="font-weight: bold;">Direcciones</p>
    <div class="row">
        <div class="col-10">
            <p class="text-start h5 mb-1" style="font-weight: bold;">
                <? echo $params_value ?>
            </p>
            <?php
            while (have_posts('nombre_oficina')):
                the_post();
                get_template_part('template/direccion');
            endwhile; ?>
        </div>
        <div class="col-2">
            <div class="card border-light">
                <div class="card-body">
                    <?php foreach ($lDepartamento as $value) { ?>
                        <p class="text-start 75 mb-3">
                            <a href="<? echo get_permalink($id_page) . '&q=' . $value; ?>"><!-- class="text-light"-->
                                <?php echo $value ?> <i class="bi bi-arrow-right"></i></i>
                            </a>
                        </p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<? get_footer(); ?>