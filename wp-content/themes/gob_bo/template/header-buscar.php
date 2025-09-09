<div class="container px-4 pt-3">
    <div class="row justify-content-end">

        <div class="col-12 col-md-4">
            <div class="d-flex flex-row justify-content-end ">
                <button id="theme-toggle" class="btn"><i id="icono-tema" class="icono-color bi"></i></button>

                <div class='mostrar-en-movil'>
                    <button id="button-buscar" class="btn btn-search"><i id="icono-tema" class=" icono-color bi bi-search"></i></button>
                </div>
                <div class="mostrar-en-movil">
                    <form id="form-buscar" role="search" method="get" class="form-inline border border-0" action="<?php echo esc_url(home_url('/')); ?>">
                        <div style="border-radius: 7px;" class="input-group border border-1">
                            <input type="search" value="<?php echo get_search_query() ?>" name="s" class="fondo-default texto-default form-control border border-0" placeholder="Buscar...">
                            <div class="input-group-prepend">
                                <button class="btn btn-outline-white my-0 border border-0" type="submit">
                                    <i class="icono-color bi bi-search"></i>
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

                <div class="mostrar-en-movil">
                    <button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#main-menu-canvas" aria-controls="main-menu-canvas" aria-label="Toggle navigation">
                        <i class="icono-color bi bi-list"></i>
                    </button>
                </div>
                <div class=" ocultar-en-movil ms-3">
                    <form role="search" method="get" class="form-inline" action="<?php echo esc_url(home_url('/')); ?>">
                        <div style="border-radius: 5px;" class="input-group border border-1">
                            <input type="search" value="<?php echo get_search_query() ?>" name="s" class="fondo-default texto-default form-control border-0" placeholder="Buscar...">

                            <div class="input-group-prepend">
                                <button class="btn btn-outline-white my-0 border-0 " type="submit">
                                    <i class="icono-color bi bi-search"></i>
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>