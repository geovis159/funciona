<?php
$post_type = 'image_carrousel';
$args = array(
  'post_type'      => $post_type,
  'posts_per_page' => -1,
  'fields'         => 'ids',
  'meta_key' => 'prioridad',
  'orderby' => 'meta_value_num',
  'order' => 'ASC',
  'meta_query' => array(
    array(
      'key' => 'prioridad',
    ),
  ),
);
$posts_query = new WP_Query($args);
$carrousel = get_theme_mod('mostrar_carrusel', false);
$hero = get_theme_mod('mostrar_hero', false);

if ($posts_query->have_posts() && ($carrousel || $hero)) :
  $total_posts = $carrousel ? $posts_query->found_posts : 1;
?>
  <div id="carousel-img" class="carousel carousel-dark slide" style="height: 384px;" data-bs-ride="carousel">
    <?php
    if ($carrousel) :
    ?>
      <div class="carousel-indicators">
        <?php for ($j = 0; $j < $total_posts; $j++) : ?>
          <button type="button" data-bs-target="#carousel-img" data-bs-slide-to="<?php echo $j; ?>" class="<?php echo $j === 0 ? 'active' : ''; ?>" aria-label="<?php echo 'Slide ' . ($j + 1); ?>" aria-current="<?php echo $j === 0 ? 'true' : ''; ?>"></button>
        <?php endfor; ?>
      </div>
    <?php
    endif;
    ?>
    <div class="carousel-inner h-100">
      <?php for ($i = 0; $i < $total_posts; $i++) :
        $posts_query->the_post();
        $post_id = get_the_ID();
        $titulo = get_field('titulo', $post_id);
        $descripcion = get_field('descripcion', $post_id);
        $enlace = get_field('enlace', $post_id);
        $imagen = get_field('fondo', $post_id);
        $duracion = get_field('duration', $post_id) ?: 2000;
        $color = get_field('color_picker', $post_id) ?: '#28850a';
        $tipoEnlace =  get_field('tipoenlace', $post_id);
      ?>
        <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?> h-100" data-bs-interval="<?php echo $duracion; ?>" style="transition: transform 0.5s ease-in-out;">
          <!-- <img src="<?php echo esc_url($imagen['url']); ?>" class="ocultar-en-movil  w-100"> -->
          <img style="object-fit: cover !important; height: 384px;  width: 100%;" src="<?php echo esc_url($imagen['url']); ?>" class="">
          <div class="carousel-caption  d-block" style="right: 10%;left: 10%;">
            <?php if (strlen($titulo) > 0) {  ?>
              <div class="card mx-auto  <?php echo wp_is_mobile() ?  'mt-4' : 'mb-4 ms-2' ?>" style="<?php echo wp_is_mobile() ?  'height: 330px;' : 'width: 60%;height: 260px;' ?> background-color: rgba(<?= implode(',', sscanf($color, '#%02x%02x%02x')) ?>, 0.40);">
                <div class="card-body text-start text-white">
                  <div class="text-start d-none d-sm-block ">
                    <h2 style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 2;-webkit-box-orient: vertical;" class="text-white"><?php echo esc_html($titulo); ?></h2>
                    <h6 style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 2;-webkit-box-orient: vertical;" class="text-white"><?php echo esc_html($descripcion); ?></h6>
                  </div>
                  <div class="text-start d-block d-sm-none text-white">
                    <h4 style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;" class="text-white"><?php echo esc_html($titulo); ?> </h4>
                    <h6 style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 4;-webkit-box-orient: vertical;" class="text-white"><?php echo esc_html($descripcion); ?></h6>
                  </div>
                  <?php if (is_array($enlace) && isset($enlace['url'])) : ?>
                    <div class="text-end  <?php echo 'd-none d-sm-block'; ?>">
                      <a href="<?= esc_url($enlace['url']); ?>" class=" <?= $tipoEnlace === 'a' ? 'link-light' : 'btn btn-dark' ?>" style="<?= $tipoEnlace === 'a' ? '' : 'background-color: ' . $color; ?>"> <?= esc_html($enlace['title']) ? esc_html($enlace['title']) : 'Más información'; ?> <i class='bi bi-arrow-right'></i></a>
                    </div>
                    <div class="text-eend <?php echo 'd-block d-sm-none'; ?>">
                      <a href="<?= esc_url($enlace['url']); ?>" class="<?= $tipoEnlace === 'a' ? 'link-light' : 'btn btn-sm btn-dark' ?>" style="<?= $tipoEnlace === 'a' ? '' : 'background-color: ' . $color; ?>"> <?= esc_html($enlace['title']) ? esc_html($enlace['title']) : 'Más información'; ?> <i class='bi bi-arrow-right'></i></a>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      <?php endfor; ?>
    </div>
    <?php
    if ($carrousel) :
    ?>
      <button class="carousel-control-prev" type="button" data-bs-target="#carousel-img" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carousel-img" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>
    <?php
    endif;
    ?>
  </div>
<?php
endif;
wp_reset_postdata();
?>