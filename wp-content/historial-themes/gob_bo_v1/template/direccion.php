<?
$nombreOficina = get_theme_mod('nombre_oficina');
$direccion = get_theme_mod('direccion');
$telefono = get_theme_mod('telefono');
?>
<div class="container p-1">
    <div class="row">
        <div class="col">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <p class="text-start h6 mb-3" style="font-weight: bold;">Nombre de oficina:
                                <? echo esc_html($nombreOficina) ?>
                            </p>
                            <p class="text-start h7 mb-3"><i class="bi bi-geo-alt small"></i>Dirección:
                                <? echo esc_html($direccion) ?>
                            </p>
                            <p class="text-start h7"><i class="bi bi-telephone small"></i>Teléfono:
                                <? echo esc_html($telefono) ?>
                            </p>
                        </div>
                        <div class="col-6">
                            <!-- <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3825.5280456992596!2d-68.12524232432882!3d-16.49941844071143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915f2068f229a7eb%3A0xc25d2f7d5b2c81ce!2sEstadio%20Ol%C3%ADmpico%20Hernando%20Siles!5e0!3m2!1ses!2sbo!4v1707401664740!5m2!1ses!2sbo"
                                width="100%" height="130px" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                            <iframe width="100%" height="130px"
                                src="https://www.openstreetmap.org/export/embed.html?bbox=-68.13705146312715%2C-16.516986952923602%2C-68.13366651535036%2C-16.514914289457646&amp;layer=mapnik&amp;marker=-16.51595062396966%2C-68.13535898923874"
                                style="border: 1px solid black"></iframe>
                            <br /><small><a
                                    href="https://www.openstreetmap.org/?mlat=-16.51595&amp;mlon=-68.13536#map=19/-16.51595/-68.13536">Ver
                                    el mapa más grande</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>