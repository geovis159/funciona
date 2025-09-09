<?php
/*
 **  Seccion: Mega - menu
 **  Descripción: Componente de mega menu
 */

?>


<div class="container">
  <nav class="navbar navbar-expand-lg bg-body-tertiary pt-0 pb-0">
    <div class="container-fluid">
      <div class="offcanvas offcanvas-start fondo-nivel-0" tabindex="-1" id="main-menu-canvas" aria-labelledby="offcanvasNavbarLabel">
        <!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel"> -->
        <div class="offcanvas-header ">
          <a href="<?php echo esc_url(home_url('/')); ?>" style="text-decoration: none;" id="theme-toggle" class="btn"><i class=" icono-color bi bi-house-door-fill"></i></a>

          <button class='btn' class="icono-color" data-bs-dismiss="offcanvas" aria-label="Close"><i class=" icono-color bi bi-x-lg"></i></button>
        </div>
        <div class="offcanvas-body d-flex flex-column" id="main-menu">
          <?php

          $walker = new Wp_menu_principal_walker();

          wp_nav_menu(array(
            'theme_location' => 'main-menu',
            'menu_class'     => 'navbar-nav',
            'container'      => false,
            'depth'          => 3,
            'walker'         => $walker,
          ));
          ?>
        </div>
      </div>
    </div>
  </nav>
</div>
<script>
  function aplicarEstilos(e) {
    var width = window.innerWidth
    let elementos = document.querySelectorAll(".menu-principal");
    elementos.forEach((el, i) => {
      if (e.matches) {

        if (width < 991) {
          el.style.display = "block";
        } else {
          el.style.display = "grid";
        }

      }
    });
  }

  // Pantalla lg
  let mediaQuery = window.matchMedia("(max-width: 991px)");
  let minQuery = window.matchMedia("(min-width: 991px)");

  aplicarEstilos(mediaQuery);
  mediaQuery.addListener(aplicarEstilos);
  minQuery.addListener(aplicarEstilos);
</script>