<?php

class Servicios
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
$servicios = array(
    new Servicios("Orientación Jurídica", "Información que proporcionan los abogados SIJPLU a la población", "/assets/images/iconos/balance.svg"),
    new Servicios("Patrocinio Legal", "Servicio que se brinda a los sectores vulnerables y de escasos recursos económicos", "/assets/images/iconos/attorney.svg"),
    new Servicios("Conciliación extrajudicial", "Medio alternativo de resolución de conflictos", "/assets/images/iconos/agreement.svg"),
    new Servicios("Psicoterapia", "Servicio especial de psicoterapia", "/assets/images/iconos/psychotherapy.svg"),
    new Servicios("Orientaciòn Psicológica", "Servicio de orientación psicológica", "/assets/images/iconos/psychology.svg"),
    new Servicios("Acompañamiento terapeútico", "Servicio de psicología", "/assets/images/iconos/patient.svg"),
);

?>
<?php
  $post_type = 'servicio';
    $args = array(
      'post_type' => $post_type,
      'posts_per_page' => -1,
      'fields' => 'ids' 
    );

  $posts_query = new WP_Query($args);
 
?>

<div class="container p-4">
    <div class="row mb-3">
        <div class="col-lg-1" style="max-width: 50px;">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
        <div class="col-lg-1">
            <h4 class='card-title text-success'>Servicios</h4>
        </div>
        <div class="col-lg">
            <hr class="hr text-success " style="border-width: 3px;">
            </hr>
        </div>
    </div>

    <div class="row">
    <?php 
        if ($posts_query->have_posts()):
            while ($posts_query->have_posts()) :
                $posts_query->the_post();
                $post_id = get_the_ID();
                $titulo = get_field('titulo', $post_id);
                $descripcion = get_field('descripcion', $post_id);
                $icono = get_field('icono', $post_id);
            ?>
                    <div class=' col-12 col-sm-6 col-md-4 mb-4'>
                        <div class='card border-success h-100 p-2' style='border-radius: 20px;'>
                            <div class='card-body'>
                                <div class='row text-success'>
                                    <div class='col-12'>
                                        <h5 class='card-title '><?php echo esc_html($titulo); ?></h5>
                                    </div>
                                    <div class='col-9 col-sm-8 col-md-9'>
                                        <p class='card-text'><?php echo esc_html($descripcion); ?></p>
                                    </div>
                                    <div class='col-3 col-sm-4 col-md-3'>
                                        <img src="<?php echo esc_url($icono['url']); ?>" class='text-success' width='50' height='50'>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
            endwhile;
        endif;
        ?>
    </div>
</div>