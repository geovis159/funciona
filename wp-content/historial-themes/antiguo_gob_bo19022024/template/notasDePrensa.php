<?php

class NotaDePrensa
{
    public $fecha;
    public $titulo;
    public $imagen;

    public function __construct($titulo, $fecha, $imagen)
    {
        $this->titulo = $titulo;
        $this->fecha = $fecha;
        $this->imagen = $imagen;
    }
}

// Lista de objetos
$notaDePrensa = array(
    new NotaDePrensa("Viceprecidencia del estado reconoce a Dirnoplu con un galardon por su
    innovación tecnologíca", "08/12/2023", "Jubi.png"),
    new NotaDePrensa("Viceprecidencia del estado reconoce a Dirnoplu con un galardon por su
    innovación tecnologíca", "08/12/2023", "rentadignidad.jpeg"),
    new NotaDePrensa("Viceprecidencia del estado reconoce a Dirnoplu con un galardon por su
    innovación tecnologíca", "08/12/2023", "Jubi.png"),
    new NotaDePrensa("Viceprecidencia del estado reconoce a Dirnoplu con un galardon por su
    innovación tecnologíca", "08/12/2023", "rentadignidad.jpeg"),
    new NotaDePrensa("Viceprecidencia del estado reconoce a Dirnoplu con un galardon por su
    innovación tecnologíca", "08/12/2023", "Jubi.png"),
    new NotaDePrensa("Viceprecidencia del estado reconoce a Dirnoplu con un galardon por su
    innovación tecnologíca", "08/12/2023", "rentadignidad.jpeg"),
);

?>

<div class="container p-4">
    <div class="row mb-1">
        <div class="col-3">
            <h4 class='card-title text-success'>Notas de prensa</h4>
        </div>
        <div class="col">
            <hr class="hr text-success ">
            </hr>
        </div>
    </div>
    <div class="row">
        <a href="">
            <p class='text-lg-end'>Ver todos las notas <i class='bi bi-arrow-right'></i></p>
        </a>
    </div>

    <div class="row">
        <?php

        foreach ($notaDePrensa as $key => $value) { ?>
            <div class='col-sm-4'>
                <div class='card ' style='margin-bottom: 25px;'>
                    <img src='<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/Imagenes-articulos/<?php echo $value->imagen; ?>'
                        class='card-img-top mx-auto' alt='imagen' width='50' height='270'>
                    <div class='card-body'>
                        <p class='card-text'><small class='text-muted'>
                                <?php echo $value->fecha; ?> | La Paz
                            </small></p>
                        <h5 class='card-title'>
                            <?php echo $value->titulo; ?>
                        </h5>

                    </div>
                    <div class='card-footer bg-transparent' style='border: none;'>
                        <a href="">
                            <p class='text-lg-end'>Leer nota <i class='bi bi-arrow-right'></i></p>
                        </a>
                    </div>
                </div>
            </div>

        <?php }
        ; ?>
    </div>
</div>