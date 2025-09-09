<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'> -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.1/css/all.css" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Gob.bo</title>
    <?php wp_head(); ?>

    <script>
        // Resetar formularios
        function resetarFormulario(idElement, idForm) {

            document.getElementById(idElement).value = '';
            document.getElementById(idForm).submit();

        }
    </script>
</head>

<body>
    <?php get_template_part('template/bloque_marca-gobbo'); ?>



    <section id="head">
        <?php get_template_part('template/header-buscar'); ?>

        <div id="cabecera">
            <?php get_template_part('template/header-logo'); ?>
        </div>
        <div id="main-menu" class="fondo-nivel-0">
            <?php get_template_part('components/mega-menu/mega-menu'); ?>
        </div>
    </section>