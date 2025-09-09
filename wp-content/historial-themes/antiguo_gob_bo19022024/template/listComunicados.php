<?php
class ListComunicados {
    public $fecha;
    public $titulo;
    public $descripcion;

    public function __construct($titulo, $descripcion, $fecha) {
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->fecha = $fecha;
    }
}

// Lista de objetos
$listComunicados = array(
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050. This is another card with title and supporting text below. This card has some additional content to make it slightly taller overall.", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
    new ListComunicados("Cierre temporal de agencia Bermejo", "Para seguimiento de trámites en esta agencia, comuniquese con el número
    800-10-5050", "08/12/2023"),
);

// Número de elementos por página
$elementosPorPagina = 4;

// Número total de elementos
$totalElementos = count($listComunicados);

// Número total de páginas
$totalPaginas = ceil($totalElementos / $elementosPorPagina);

// Página actual (si no se proporciona en la URL, se establece en 1)
$paginaActual = isset($_GET['pagina']) ? $_GET['pagina'] : 1;

// Índice del primer elemento en la página actual
$indicePrimerElemento = ($paginaActual - 1) * $elementosPorPagina;

// Índice del último elemento en la página actual
$indiceUltimoElemento = min($indicePrimerElemento + $elementosPorPagina - 1, $totalElementos - 1);

?>


<div class="container p-4">
    <div class="row">
        <p class="h1">Comunicados</p>
    </div>

    <div class="row">
        <?php
        for ($i = $indicePrimerElemento; $i <= $indiceUltimoElemento; $i++) {
            $value = $listComunicados[$i];
        ?>
        <div class='col-sm-12'>
            <div class='card ' style='margin-bottom: 25px;'>
                <div class='card-body'>
                    <p class='card-text'><small class='text-muted'><?php echo $value->fecha; ?> | La Paz</small></p>
                    <h5 class='card-title'><?php echo $value->titulo; ?></h5>
                    <p class="card-text"><?php echo $value->descripcion; ?></p>
                </div>
                <div class='card-footer bg-transparent' style='border: none;'>

                    <!-- <button>sfdsf</button>
                    <a href="">
                        <p class='text-lg-end'>Leer nota <i class='bi bi-arrow-right'></i></p>
                    </a> -->

                </div>
                <div class='card-footer bg-transparent' style='border: none;'>
                    <div class="d-flex justify-content-end" >
                        <a href="#" class="btn" role="button" style='border: none;' >Descargar PDF <i class="bi bi-download"></i></a>

                        <a href="#" class="btn" role="button" style='border: none;'>
                            <p class='text-lg-end'>Leer nota <i class='bi bi-arrow-right'></i></p>
                        </a>
                    </div>
                </div>


            </div>
        </div>
        <?php } ?>
    </div>

    <div class="row">
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <?php if ($paginaActual > 1) : ?>
                <li class="page-item">
                    <a class="page-link" href="?pagina=<?php echo $paginaActual - 1; ?>">Anterior</a>
                </li>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPaginas; $i++) : ?>
                <li class="page-item <?php echo $i == $paginaActual ? 'active' : ''; ?>"><a class="page-link"
                        href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>
                <?php if ($paginaActual < $totalPaginas) : ?>
                <li class="page-item">
                    <a class="page-link" href="?pagina=<?php echo $paginaActual + 1; ?>">Siguiente</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>