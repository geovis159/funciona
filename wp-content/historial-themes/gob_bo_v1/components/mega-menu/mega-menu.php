<?php
/*
 **  Seccion: Mega -menu
 **  Descricpción: Componente de mega menu
 */

// $json_file = get_template_directory() . '/menu.json';

// if (!file_exists($json_file)) {
//   return;
// }

// if (file_exists($json_file)) {
//   $json_content = file_get_contents($json_file);
//   $order_array = json_decode($json_content, true);
// }

?>


<!-- <div class="container">
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"></a>
      <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
        aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar-collapse collapse" id="navbarScroll">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 navbar-nav-scroll"
          style="--bs-scroll-height: 100px; padding-left: 0.15rem ">
          <li class="nav-item dropdown position-static">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Institucional
            </a>
            <div class="dropdown-menu py-0">
              <div class="row p-2 p-sm-4 g-4">
                <div class="col-md-12 col-xl-3">
                  <ul class="list-unstyled">
                    <li class="dropdown-header h6 mb-2">Ejemplo 1</li>
                    <li class="dropdown-item">Ejemplo 2</li>
                  </ul>
                </div>
                <div class="col-md-12 col-xl-3 mb-3 mb-md-0">
                  <span class="dropdown-header h6 mb-2">Company</span>


                  <div class="dropdown-item d-flex bg-light-hover position-relative text-wrap py-3">
                    <div class="ms-2">
                      <a class="stretched-link heading-color fw-bold mb-0" href="#">About us</a>
                      <p class="mb-0 text-body small">Learn about our story, our mission statement and roadmap.</p>
                    </div>
                    <div class="icon-md border bg-body rounded flex-shrink-0"><i
                        class="bi bi-boxes heading-color fs-6"></i></div>
                  </div>



                </div>
              </div>
            </div>

          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Link</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</div> -->




<!-- 
<div class="container">
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"></a>
      <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
        aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar-collapse collapse" id="navbarScroll">

        <ul class="navbar-nav me-auto mb-2 mb-lg-0 navbar-nav-scroll"
          style="--bs-scroll-height: 100px; padding-left: 0.15rem">
          
          <?php foreach ($order_array as $key => $value): ?>
            <li class="nav-item dropdown position-static">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                <?= $value['titulo'] ?>
              </a>
              <ul class="dropdown-menu  w-100 mt-0" aria-labelledby="navbarDropdown"
                style="border-top-left-radius: 0; border-top-right-radius: 0;">
                <div class="container">
                  <div class="row my-4">
                    <div class="pl-3">
                      <h5 class="pl-4 mb-3 text-uppercase">
                        <?= $value['titulo'] ?>
                      </h5>
                    </div>

                    <?php if ($value['columna']): ?>
                      <?php foreach ($value['columna'] as $key => $column): ?>
                        <div class="col-md-12 col-xl-3 mb-3 mb-md-0">

                          <?php if (count($column['submenu'])): ?>
                            <?php foreach ($column['submenu'] as $key => $val): ?>
                              <div class="list-group list-group-flush">
                                <p class="mb-0 list-group-item text-uppercase font-weight-bold d-flex justify-content-between">
                                  <?= $val['titulo'] ?>
                                  <i class="<?= $val['icono'] ?>"></i>
                                </p>

                                <?php if (count($val['submenu'])): ?>
                                  <?php foreach ($val['submenu'] as $key => $valor): ?>
                                    <a href="" class="nav-link d-flex justify-content-between">
                                      <?= $valor['titulo'] ?>
                                      <i class="<?= $valor['icono'] ?>"></i>
                                    </a>
                                  <?php endforeach; ?>
                                <?php endif; ?>

                              </div>
                            <?php endforeach; ?>
                          <?php endif; ?>

                        </div>
                      <?php endforeach; ?>
                    <?php endif; ?>

                  </div>
                </div>
              </ul>
            </li>
          <?php endforeach; ?>
        </ul>

      </div>
    </div>
  </nav>
</div> -->




<!-- <div class="container">
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"></a>
      <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
        aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar-collapse collapse" id="navbarScroll">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 navbar-nav-scroll"
          style="--bs-scroll-height: 100px; padding-left: 0.15rem">
          <li id="menu-item-69"
            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home current-menu-ancestor current-menu-parent menu-item-has-children dropdown nav-item nav-item-69">
            <a href="http://localhost:8090/" class="nav-link active dropdown-toggle" data-bs-toggle="dropdown"
              aria-haspopup="true" aria-expanded="false">Inicio
            </a>
            <ul class="dropdown-menu depth_0">
              <li id="menu-item-70"
                class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-18 current_page_item nav-item nav-item-70">
                <a href="http://localhost:8090/?page_id=18" class="dropdown-item active">Comunicación</a>
              </li>
              <li id="menu-item-70"
                class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-18 current_page_item nav-item nav-item-70">
                <a href="http://localhost:8090/?page_id=18" class="dropdown-item active">Comunicación</a>
              </li>
              <li id="menu-item-71"
                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children dropdown nav-item nav-item-71 dropdown-menu dropdown-menu-end">
                <a href="http://localhost:8090/?page_id=8" class="dropdown-item dropdown-toggle"
                  data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Misión, visión y valores</a>
              </li>
            </ul>
          </li>
          <li id="menu-item-73"
            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children dropdown nav-item nav-item-73">
            <a href="http://localhost:8090/?page_id=2" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
              aria-haspopup="true" aria-expanded="false">Página de ejemplo</a>
            <ul class="dropdown-menu depth_0">
              <li id="menu-item-75"
                class="menu-item menu-item-type-post_type menu-item-object-page nav-item nav-item-75"><a
                  href="http://localhost:8090/?page_id=17" class="dropdown-item ">Programas y proyectos de inversión</a>
              </li>
              <li id="menu-item-74"
                class="menu-item menu-item-type-post_type menu-item-object-page nav-item nav-item-74"><a
                  href="http://localhost:8090/?page_id=52" class="dropdown-item ">Pagina de prueba</a></li>
            </ul>
          </li>
          <li id="menu-item-77"
            class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-18 current_page_item current-menu-ancestor current-menu-parent current_page_parent current_page_ancestor menu-item-has-children dropdown nav-item nav-item-77">
            <a href="http://localhost:8090/?page_id=18" class="nav-link active dropdown-toggle"
              data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Comunicación</a>
            <ul class="dropdown-menu depth_0">
              <li id="menu-item-78"
                class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-18 current_page_item nav-item nav-item-78">
                <a href="http://localhost:8090/?page_id=18" class="dropdown-item active">Comunicación</a>
              </li>
              <li id="menu-item-79"
                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children dropdown nav-item nav-item-79 dropdown-menu dropdown-menu-end">
                <a href="http://localhost:8090/?page_id=8" class="dropdown-item dropdown-toggle"
                  data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Misión, visiónn y valores</a>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</div> -->




<!-- Template: Muestra la sección del mega menú -->
<!-- <div class="container">
  <nav class="navbar navbar-expand-md navbar-light bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu"
        aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="main-menu">
 -->

<div class="container">
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"></a>
      <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu"
        aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar-collapse collapse" id="main-menu">

        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'main-menu',
            'container' => false,
            'menu_class' => '',
            'fallback_cb' => '__return_false',
            'items_wrap' => '<ul id="%1$s" class="navbar-nav me-auto mb-2 mb-md-0 %2$s" style="--bs-scroll-height: 100px; padding-left: 0.15rem">%3$s</ul>',
            'depth' => 3,
            'walker' => new bootstrap_5_wp_nav_menu_walker()
          )
        );
        ?>
      </div>
    </div>
  </nav>
</div>

          