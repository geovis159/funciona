<?php

class Comunicados
{
    public $fecha;
    public $titulo;
    public $descripcion;

    public function __construct($titulo, $descripcion, $fecha)
    {
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->fecha = $fecha;
    }
}

// Lista de objetos
$comunicados = array(
    new Comunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050. This is another card with title and supporting text below. This card has some additional content to make it slightly taller overall.", "08/12/2023"),
    new Comunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new Comunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new Comunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new Comunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new Comunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
);

?>


<div class="container p-4">
    <div class="row mb-4">
        <div class="col-lg-1" style="max-width: 50px;">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
        <div class="col-lg-2">
            <h4 class='card-title text-success'>Comunicados</h4>
        </div>
        <div class="col-lg">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
    </div>
    <div class="row">
        <a href="">
            <p class='text-lg-end'>Ver todos los comunicados <i class='bi bi-arrow-right'></i></p>
        </a>
    </div>

    <div class="row">
        <?php

        foreach ($comunicados as $key => $value) { ?>
            <div class='col-sm-4'>
                <div class='card' style='margin-bottom: 25px;'>
                    <div class='card-body'>
                        <p class='card-text'><small class='text-muted'>
                                <?php echo $value->fecha ?> | Nacional
                            </small></p>
                        <h5 class='card-title'>
                            <?php echo $value->titulo ?>
                        </h5>
                        <p class='card-text'>
                            <?php echo $value->descripcion ?>
                        </p>
                        <a href="">
                            <p class='text-lg-end'>Ver comunicado <i class='bi bi-arrow-right'></i></p>
                        </a>
                    </div>
                    <div class='card-footer bg-transparent' style='border: none;'>

                    </div>
                </div>
            </div>
        <?php }
        ; ?>
    </div>
</div>