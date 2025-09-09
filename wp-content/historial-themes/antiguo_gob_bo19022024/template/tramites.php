<?php

class Tramites
{
    public $tramite;
    public $titulo;
    public $descripcion;

    public function __construct($tramite, $titulo, $descripcion)
    {
        $this->tramite = $tramite;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
    }
}

// Lista de objetos
$tramites = array(
    new Tramites("RPA", "Registro", "Registro profesional abogados, abogadas y profesionales"),
    new Tramites("RUANA", "Registro", "Registro Único abogados, abogadas y profesionales para la defensa Tècnica Gratuita y Especializada, de Niños, Niñas y Adolescentes Víctimas de Delitos de Violencia"),
    new Tramites("Trámite 1", "Registro", "Trámite de Registro"),
    new Tramites("Trámite 1", "Registro", "Trámite de Registro"),
    new Tramites("Trámite 1", "Registro", "Trámite de Registro"),
    new Tramites("Trámite 1", "Registro", "Trámite de Registro"),
);

?>

<?php
  $post_type = 'tramite';
    $args = array(
      'post_type' => $post_type,
      'posts_per_page' => -1,
      'fields' => 'ids' 
    );

  $posts_query = new WP_Query($args);
 
?>
<div class="container p-4">
    <div class="row mb-4">
        <div class="col-lg-1" style="max-width: 50px;">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
        <div class="col-lg-1">
            <h4 class='card-title text-success'>Trámites</h4>
        </div>
        <div class="col-lg">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
    </div>
    <div class="row">
        <a href= "/lista-notas-prensa/" class='text-lg-end text-success mb-2'>Ver todos los trámites <i class='bi bi-arrow-right'></i></a>
    </div>
    <div class="row">

        <?php 
        if ($posts_query->have_posts()):
            while ($posts_query->have_posts()) :
                $posts_query->the_post();
                $post_id = get_the_ID();
                $codigo = get_field('codigo', $post_id);
                $descripcion = get_field('descripcion', $post_id);
                $tramite = get_field('tramite', $post_id);
                $enlace = get_field('enlace', $post_id);
            ?>
                    <div class='col-sm-6 col-sx-6 col-md-4 mb-4'>
                        <div class='card border-success h-100 bg-success text-white p-2' style='border-radius: 20px;'>
                            <div class='card-body'>
                                <p class='card-text'><b> <?php echo esc_html($codigo); ?></b></p>
                                <h4 class='card-title'><?php echo esc_html($tramite); ?></h4>
                                <p class='card-text'><?php echo esc_html($descripcion); ?></p>
                            </div>
                            <div class='card-footer bg-transparent text-end' style='border: none;'>
                            <a href='#' class='btn btn-light btn-sm'>Iniciar trámite</a>
                            </div>
                        </div>
                    </div>
            <?php
            endwhile;
        endif;
        ?>
    </div>
</div>

