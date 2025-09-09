<?php
function construirArbolMenu($menuitems)
{
    // $page_id = get_queried_object_id();
    $page_id = 67;
    $ParentArray = array();
    $objetoPagina = array();
    $familiares = array();
    $i = 0;
    // echo '$page_id:' . $page_id . '<br>';
    foreach ($menuitems as $item) {
        if (!empty($item->menu_item_parent) && !in_array($item->menu_item_parent, $ParentArray)) {
            array_push($ParentArray, $item->menu_item_parent);
        }
        // echo 'item:::::';
        // print_r($item->object_id);
        // echo "<br>";
        if ($item->object_id === "$page_id") {
            $objetoPagina = $item;
        }
        $familiares[$item->ID]['padre'] = $item->menu_item_parent;
        $familiares[$item->ID]['objeto'] = $item;
        $familiares[$item->menu_item_parent]['hijos'][] = $item->ID;
        $i++;
    }

    return array($objetoPagina, $familiares);
}
function encontrarPadre($objeto, $mapa, $nivel)
{

    if ($objeto->menu_item_parent !== '0' && $nivel > 0) {
        $idpadre = "" . $mapa["$objeto->ID"]['objeto']->menu_item_parent;
        $padre = $mapa[$idpadre]["objeto"];
        return encontrarPadre($padre, $mapa, $nivel - 1);
    } else {
        return $objeto->ID;
    }
}
function mostrarSubElementos($nivel, $objeto, $mapa)
{
?>
    <li class="nav-item p-0 m-0">
        <?php
        if (isset($objeto["hijos"])) {
            if ($nivel === 3) {
                echo '<h6 class="pl-4 mb-3 p-0 m-0">' . $objeto["objeto"]->title . '</h6>';
            } else {
                if ($nivel === 2) {
                    echo '<h5 class="pl-4 mb-3 p-0 m-0">' . $objeto["objeto"]->title . '</h5>';
                }
            }
        } else {
            if ($objeto["objeto"]->url) {
        ?>
                <a class="nav-link d-flex link-success p-0 m-0 justify-content-between" href="<?= $objeto["objeto"]->url ?>">
                    <small class="p-0 m-0">
                        <p class="p-0 m-0"><?= $objeto["objeto"]->title ?></p>
                    </small>
                    <i class="bi bi-arrow-right"></i>
                </a>
        <?php
            }
        }

        if ($nivel > 0 && isset($objeto["hijos"])) {
            echo '<ul class="navbar-nav">';
            foreach ($objeto["hijos"] as $item) {
                mostrarSubElementos($nivel - 1, $mapa["$item"], $mapa);
            }
            echo "</ul>";
        }
        ?>
    </li>
<?php
}

$menu_name = 'mega-menu';
$locations = get_nav_menu_locations();
$menu_object = wp_get_nav_menu_object($menu_name);
$menuitems = wp_get_nav_menu_items(
    $menu_object->term_id,
    array(
        'order' => 'DESC',
    )
);

// print_r($menu_object);
list($objetoPagina, $mapa) = construirArbolMenu($menuitems);
// echo 'objetoPagina:::::';
// print_r($objetoPagina);
$id_padre = encontrarPadre($objetoPagina, $mapa, 3);
?>
<nav class="navbar px-3">
    <ul class="navbar-nav">
        <?php
        mostrarSubElementos(3, $mapa["$id_padre"], $mapa);
        ?>
    </ul>
</nav>