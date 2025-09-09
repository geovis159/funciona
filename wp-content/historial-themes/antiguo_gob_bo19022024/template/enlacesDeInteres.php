<?php

class EnlacesInteres
{
    public $titulo;
    public $descripcion;
    public $imagen;

    public function __construct($titulo, $descripcion, $imagen)
    {
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->imagen = $imagen;
    }
}

// Lista de objetos
$enlacesInteres = array(
    new EnlacesInteres("VICEMINISTERIO DE JUSTICIA Y DERECHOS FUNDAMENTALES 1", "Viceministerio de Justicia y Derechos Fundamentales 1", "Artboard1.png"),
    new EnlacesInteres("VICEMINISTERIO DE JUSTICIA Y DERECHOS FUNDAMENTALES 2", "Viceministerio de Justicia y Derechos Fundamentales 2", "Artboard1.png"),
    new EnlacesInteres("VICEMINISTERIO DE JUSTICIA Y DERECHOS FUNDAMENTALES 3", "Viceministerio de Justicia y Derechos Fundamentales 3", "Artboard1.png"),
    new EnlacesInteres("VICEMINISTERIO DE JUSTICIA Y DERECHOS FUNDAMENTALES 4", "Viceministerio de Justicia y Derechos Fundamentales 4", "Artboard1.png"),
    new EnlacesInteres("VICEMINISTERIO DE JUSTICIA Y DERECHOS FUNDAMENTALES 5", "Viceministerio de Justicia y Derechos Fundamentales 5", "Artboard1.png"),
    new EnlacesInteres("VICEMINISTERIO DE JUSTICIA Y DERECHOS FUNDAMENTALES 6", "Viceministerio de Justicia y Derechos Fundamentales 6", "Artboard1.png")
);


?>



<div class="container p-4">

    <div class="row mb-4">
        <div class="col-lg-1" style="max-width: 50px;">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
        <div class="col-lg-3">
            <h4 class='card-title text-success'>Enlases de interés</h4>
        </div>
        <div class="col-lg">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
    </div>
    <div class="row">
        <?php

        foreach ($enlacesInteres as $key => $value) { ?>
            <div class='col-sm-4'>
                <div class='card' style='margin-bottom: 20px; border: none; width: 350px;'>
                    <div class='card-body text-center'>

                        <img src='<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/Marcas-Ministerios/<?php echo $value->imagen; ?>'
                            class='card-img-top mx-auto' alt='imagen' width='50' height='270'>
                        <br><br>
                        <!-- <h5 class='card-title'><?php echo $value->titulo; ?></h5> -->
                    </div>
                    <div class='card-footer bg-transparent' style='border: none;'>
                        <div class='row'>
                            <div class='col px-0'>
                                <p class='card-text'>
                                    <?php echo $value->descripcion ?>
                                </p>
                            </div>
                            <div class='col col-lg-1 px-0 text-lg-start'>
                                <a href=""><i class='bi bi-box-arrow-up-right'></i></a>

                            </div>
                        </div>


                    </div>
                </div>
            </div>

        <?php } ?>
    </div>
</div>