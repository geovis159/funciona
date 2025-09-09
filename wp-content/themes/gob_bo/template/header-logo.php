<?php
$abreviatura = get_theme_mod('abreviatura_');
$entidad = get_theme_mod('Entidad_');
$descripcion = get_theme_mod('Descipcion_entidad');
$logo_header = get_theme_mod('logo_header');
$logo_ministerio = get_theme_mod('logo_ministerio');

$logo_header_dark = get_theme_mod('logo_header_dark');
$logo_ministerio_dark = get_theme_mod('logo_ministerio_dark');

?>
<a href="<?php echo esc_url(home_url('/')); ?>" style="text-decoration: none;" class="text-dark">

    <?php
    if (wp_is_mobile()) {
    ?><div class="container">
            <div class="row">
                <div class="col-6 col-md-6">

                    <?php if (strlen($logo_ministerio) > 0): ?>
                        <img style="object-fit: contain;" src="<?php echo esc_html($logo_ministerio); ?>" class=" w-100 my-2 <?php echo (strlen($logo_ministerio_dark) > 1) ? 'logo' : 'd-block' ?> logo-light" alt="<?= $entidad; ?>" height="100px">
                    <?php endif; ?>
                    <?php if (strlen($logo_ministerio_dark) > 0): ?>
                        <img style="object-fit: contain;" src="<?php echo esc_html($logo_ministerio_dark); ?>" class=" w-100 my-2 logo logo-dark" alt="<?= $entidad; ?>" height="100px">
                    <?php endif; ?>

                </div>
                <div class="col-6 col-md-6">
                    <?php if (strlen($logo_header) > 0): ?>

                        <img style="object-fit: contain;" src="<?php echo esc_html($logo_header); ?>" class=" w-100 my-2 <?php echo (strlen($logo_header_dark) > 1) ? 'logo' : 'd-block' ?> logo logo-light" alt="<?= $entidad; ?>" height="100px">
                    <?php endif; ?>
                    <?php if (strlen($logo_header_dark) > 0): ?>
                        <img style="object-fit: contain;" src="<?php echo esc_html($logo_header_dark); ?>" class=" w-100 my-2 logo logo-dark" alt="<?= $entidad; ?>" height="100px">
                    <?php endif; ?>
                </div>
                <div class="col-12 col-md-8">
                    <h1>

                        <?= $abreviatura; ?>
                    </h1>
                    <h4>
                        <?= $entidad; ?>
                    </h4>
                    <h6>
                        <?= $descripcion; ?>
                    </h6>
                </div>

            </div>
        </div>
    <?php

    } else {

    ?>
        <div class="container p-4">
            <div class="row">
                <div class="col-3 col-md-2">
                    <?php if (strlen($logo_ministerio) > 0): ?>
                        <img style="object-fit: contain;" src="<?php echo esc_html($logo_ministerio); ?>" class=" w-100 my-2 <?php echo (strlen($logo_ministerio_dark) > 1) ? 'logo' : 'd-block' ?> logo-light" alt="<?= $entidad; ?>" height="140px">
                    <?php endif; ?>
                    <?php if (strlen($logo_ministerio_dark) > 0): ?>
                        <img style="object-fit: contain;" src="<?php echo esc_html($logo_ministerio_dark); ?>" class=" w-100 my-2 logo logo-dark" alt="<?= $entidad; ?>" height="140px">
                    <?php endif; ?>

                </div>
                <div class="col-6 col-md-8">
                    <h1>

                        <?= $abreviatura; ?>
                    </h1>
                    <h4>
                        <?= $entidad; ?>
                    </h4>
                    <h6>
                        <?= $descripcion; ?>
                    </h6>
                </div>
                <div class="col-3 col-md-2">
                    <?php if (strlen($logo_header) > 0): ?>

                        <img style="object-fit: contain;" src="<?php echo esc_html($logo_header); ?>" class=" w-100 my-2 <?php echo (strlen($logo_header_dark) > 1) ? 'logo' : 'd-block' ?> logo logo-light" alt="<?= $entidad; ?>" height="140px">
                    <?php endif; ?>
                    <?php if (strlen($logo_header_dark) > 0): ?>
                        <img style="object-fit: contain;" src="<?php echo esc_html($logo_header_dark); ?>" class=" w-100 my-2 logo logo-dark" alt="<?= $entidad; ?>" height="140px">
                    <?php endif; ?>

                </div>

            </div>
        </div>
    <?php
    }
    ?>

</a>
<div class="linea-cabecera" class="m-0 p-0"></div>