<?php
  $post_type = 'image_carrousel';
    $args = array(
      'post_type' => $post_type,
      'posts_per_page' => -1,
      'fields' => 'ids' 
    );

  $posts_query = new WP_Query($args);

  if ($posts_query->have_posts()):
  $total_posts = $posts_query->found_posts; 
?>
<div id="carousel-img" class="carousel carousel-dark slide" style="height: 350px;">
  <div class="carousel-indicators">
    <?php 
    for ($j = 0; $j < $total_posts; $j++) :
    ?>
    <button type="button" data-bs-target="#carousel-img" 
      data-bs-slide-to="<?php echo $j;?>"  class="<?php echo $j === 0 ? 'active' : ''; ?>" 
      aria-label="<?php echo 'Slide '.($j+1);?>"
      aria-current="<?php echo $j === 0 ? 'true' : ''; ?>">
    </button>
    <?php
    endfor;
    ?>
  </div>
  <div class="carousel-inner h-100">
  <?php 
  for ($i = 0; $i < $total_posts; $i++) :
    $posts_query->the_post();
    $post_id = get_the_ID();
    $titulo = get_field('titulo', $post_id);
    $descripcion = get_field('descripcion', $post_id);
    $enlace = get_field('enlace', $post_id);
    $imagen = get_field('fondo', $post_id);
    $duracion = get_field('duration', $post_id) ?: 2000;
    $color = get_field('color_picker', $post_id) ?: '#28850a';
  ?>
    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?> h-100" data-bs-interval="<?php echo $duration; ?>" style="transition: transform 0.5s ease-in-out;">
      <img src="<?php echo esc_url($imagen['url']); ?>" class="d-block w-100">
      <div class="carousel-caption d-block">
        <div class="card mb-3" style="background-color: <?php echo $color; ?>; background-color: rgba(<?=implode(',', sscanf($color, '#%02x%02x%02x'))?>, 0.80);">
          <div class="card-body text-start text-white">
            <div class="text-start d-none d-md-block">
              <h3>
                <?php echo esc_html($titulo); ?>
              </h3>
              <p>
                <?php echo esc_html($descripcion); ?>
              </p>
            </div>
            <div class="text-start d-sm-block d-md-none">
              <p class="m-0 p-0">
                <b><?php echo esc_html($titulo); ?> </b>
              </p>
              <small class="m-0 p-0">
                <?php echo esc_html($descripcion); ?>
              </small>
            </div>
            <?php
            if ($enlace):
            ?>
            <div class="text-end d-none d-md-block">
              <a href="<?= esc_url($enlace['url'])? esc_url($enlace['url']):'#'; ?>" class="btn btn-dark"
                      style="background-color: <?php echo $color; ?> "> <?= esc_html($enlace['title'])? esc_html($enlace['title']):'Más información'; ?></a>
            </div>
            <div class="text-end d-sm-block d-md-none">
              <a href="<?= esc_url($enlace['url'])? esc_url($enlace['url']):'#'; ?>" class="btn btn-sm btn-dark"
                      style="background-color: <?php echo $color; ?> "><?= esc_html($enlace['title'])? esc_html($enlace['title']):'Más información'; ?></a>
            </div>
            <?php
            endif; 
            ?>
          </div>
        </div>
      </div>
    </div>
  <?phphttp://localhost:8090/wp-content/uploads/2024/02/3448591-scaled.jpg
  endfor;
  ?>
  </div>
</div>
  <?php
endif
?>