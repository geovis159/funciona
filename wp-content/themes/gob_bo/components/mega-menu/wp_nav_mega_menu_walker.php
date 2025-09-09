<?php

/**
 * Archivo para la clase personalizada del walker de navegación de menús de WordPress para Bootstrap  5.
 *
 * @package Mega menu
 * @author s.guerrero
 * @version  0.0.1
 */

class bootstrap_5_wp_nav_menu_walker extends Walker_Nav_menu
{
    private $contador = 1;

    private $cantidad_items_level_0 = 1;
    private $current_item;
    private $menu_item_children = [];
    private $dropdown_menu_alignment_values = [
        'dropdown-menu-start',
        'dropdown-menu-end',
        'dropdown-menu-sm-start',
        'dropdown-menu-sm-end',
        'dropdown-menu-md-start',
        'dropdown-menu-md-end',
        'dropdown-menu-lg-start',
        'dropdown-menu-lg-end',
        'dropdown-menu-xl-start',
        'dropdown-menu-xl-end',
        'dropdown-menu-xxl-start',
        'dropdown-menu-xxl-end'
    ];

    function start_lvl(&$output, $depth = 0, $args = null)
    {
        $dropdown_menu_class[] = '';
        foreach ($this->current_item->classes as $class) {
            if (in_array($class, $this->dropdown_menu_alignment_values)) {
                $dropdown_menu_class[] = $class;
            }
        }

        $indent = str_repeat("\t", $depth);
        $submenu = ($depth > 0) ? ' sub-menu' : '';
        if ($depth === 2) {
            $submenu = ($depth === 2) ? ' w-100 mt-0' : '';
        }

        if ($depth === 1) {
            $output .= "\n$indent<ul class=\"collapse-menu show texto-nivel-1 ms-0 ps-0 collapse\"  id=\"collapseMenu" . $args->walker->current_item->ID . "\"" . ">\n";
        }
        if ($depth < 1) {
            // <ul class="fondo-menu menu-nivel-0 dropdown-menu {{attributes['nro'] >=4 ? 'dropdown-menu-end' :''}} container " style=" width: {{items|length ==1? 300: items|length == 2 ? 600 : 900}}px; transform: translate(-{{ attributes['nro'] ==3 ? 100 *attributes['nro'] : 0}}px, 0px);" >
            $cantidadHijos = $this->get_child_count($this->current_item->ID);
            // var_dump($this->menu_item_children);
            $posicion_menu = $this->contador >= 4 ? 'dropdown-menu-end' : '';
            // var_dump($cantidadHijos);
            $transform = "transform:translate(" . (($this->contador == 3 ? -1 : ($this->contador > 3 ?  1 : 0)) * 30 * ($this->cantidad_items_level_0 - $this->contador)) . "px,0px);";
            $style = "width:" . ($cantidadHijos == 1 ? '280px' : ($cantidadHijos == 2 ? '560px' : '840px')) . ";" . $transform;
            // var_dump($style);

            // var_dump($this->contador);

            $output .= "\n$indent<ul style=$style class=\" dropdown-menu $submenu fondo-menu  $posicion_menu "  . esc_attr(implode(" ", $dropdown_menu_class)) . "  depth_$depth\">\n";

            $this->contador++;
        }

        if ($depth === 0) {
            $output .= '<div class="container pt-0 px-2">';
            $output .= '<div class="row g-2 my-0 pt-1 px-2">';
            // $output .= '<div class="col-md-12 col-xl-3 mb-3 mb-md-0">';
            // $output .= '<div>';
        }
        // $varible_prueba = html_entity_decode($output);
        // $texto_recuprao = str_replace(['<', '>'], ['&lt;', '&gt;'], $varible_prueba);
        // echo "🌲 Resultato de armado" . $texto_recuprao;
    }


    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        if (isset($args->item_spacing) && 'discard' === $args->item_spacing) {
            $t = '';
            $n = '';
        } else {
            $t = "\t";
            $n = "\n";
        }
        $indent = str_repeat($t, $depth);
        if ($depth === 0) {
            $output .= '</div>';
            $output .= '</div>';
        }
        $output .= "$indent</ul>{$n}";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $this->current_item = $item;

        $item_output = '';

        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $li_attributes = '';
        $class_names = $value = '';

        $dataType = ($depth === 0) ? 'seccion' : ($depth === 1 ? 'categoria' : 'enlaces');
        $dataAttributes = ' data-type="' . $dataType . '"';

        $classes = empty($item->classes) ? array() : (array) $item->classes;

        $classes[] = ($args->walker->has_children) ? 'dropdown' : '';
        $classes[] = 'nav-item';
        $classes[] = 'nav-item-' . $item->ID;

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));

        $class_names = ' class="' . ($depth === 1 ? 'collapsed-menu ' : '') . esc_attr($class_names) . ($depth === 1 ? ' justify-content-between' : ' ') . ($args->walker->has_children ? '' : ' px-2') . '"';

        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
        $id = strlen($id) ? ' id="' . esc_attr($id) . '"' : '';

        $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';

        $attributes .= !empty($item->url) ? ' href="' . ($depth > 0  || !($args->walker->has_children) ? esc_attr($item->url) : '#') . '"' : '#';



        if ($depth === 2) {
            $active_class = ($item->current || $item->current_item_ancestor || in_array("current_page_parent", $item->classes, true) || in_array("current-post-ancestor", $item->classes, true)) ?  ' activo ' : '';

            $output .= '<div class="list-group list-group-flush">';
            $output .= '<a ' . $attributes  . ' class="texto-nivel-2 nav-link  d-flex justify-content-between align-items-center' .  $active_class .  '">';
            $output .= $item->title;

            $output .= ((!empty($item->target)) ? '<i class="bi bi-box-arrow-up-right"></i>
                            </a>' : '<i class="ps-1 bi bi-arrow-right-short"></i>
                            </a>');
        }

        if ($depth < 2) {
            if ($depth === 0) {
                $output .= '<div class="">';
            }

            if ($depth === 1) {
                // var_dump($item->menu_item_parent);
                // var_dump($this->get_child_count($this->current_item->ID));
                $cantidadHijos = $this->get_child_count($item->menu_item_parent);

                $output .= '<div class="col-12 col-md-12 col-lg-' . ($cantidadHijos == 1 ? '12' : ($cantidadHijos == 2 ? '6' : '4')) . ' mb-2 mb-md-0">';
            }

            $output .= $indent . '<li '  . $id . $value . $class_names . $li_attributes . $dataAttributes . '>';

            $active_class = ($item->current || $item->current_item_ancestor || in_array("current_page_parent", $item->classes, true) || in_array("current-post-ancestor", $item->classes, true)) ?  ' activo ' : '';
            $nav_link_class = 'nav-link ';
            // $attributes .= ($args->walker->has_children) ? ' class="' . $nav_link_class . $active_class .
            //     ($depth === 1 ? ' d-flex   justify-content-between ' : '') .
            //     ($depth < 1 ? ' dropdown-toggle ' : '') .
            //     '" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"' :
            //     ' class="' . $nav_link_class . $active_class . ' justify-content-between"';

            $attributes .= ($args->walker->has_children) ? ' class="' . $nav_link_class . $active_class .
                ($depth === 1 ? 'texto-nivel-1 pt-0 pb-0 d-flex justify-content-between collapsed" data-bs-target="#collapseMenu' . $args->walker->current_item->ID . '" data-bs-toggle="collapse"  role="button" aria-expanded="false" aria-controls="collapseMenu' . $args->walker->current_item->ID . '"' : '') .
                ($depth === 0 ? 'texto-nivel-0  dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside" aria-expanded="false"' : '') :
                ' class="texto-nivel-2 '  . $active_class . ' justify-content-between"';

            $item_output = $args->before;
            $item_output .= '<a' . $attributes . '>';
            $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
            if ($depth === 1 && $args->walker->has_children) {
                $item_output .= '<i class="ps-1 bi bi-chevron-down"></i>';
                // <i class="bi bi-chevron-down"></i>
            }
            $item_output .= '</a>';
            $item_output .= $args->after;
        }



        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);

        // $varible_prueba = html_entity_decode($output);
        // $texto_recuprao = str_replace(['<', '>'], ['&lt;', '&gt;'], $varible_prueba);
        // echo "🌲 2do Result: " . $texto_recuprao;
    }

    public function end_el(&$output, $data_object, $depth = 0, $args = null)
    {
        if (isset($args->item_spacing) && 'discard' === $args->item_spacing) {
            $t = '';
            $n = '';
        } else {
            $t = "\t";
            $n = "\n";
        }
        if ($depth < 2) {
            $output .= "</li>{$n}";
            if ($depth === 1) {
                $output .= '</div>';
            }
        }
        if ($depth === 2) {
            $output .= '</div>';
        }
        if ($depth === 0) {
            $output .= '</div>';
            // $output .= '</div>';
        }
    }


    protected function build_atts($atts = array())
    {
        $attribute_string = '';
        foreach ($atts as $attr => $value) {
            if (false !== $value && '' !== $value && is_scalar($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attribute_string .= ' ' . $attr . '="' . $value . '"';
            }
        }
        return $attribute_string;
    }

    function setTopLevel($cantidad)
    {
        $this->cantidad_items_level_0 = $cantidad;
    }
    private function get_child_count($item_id)
    {
        return isset($this->menu_item_children[$item_id]) ? $this->menu_item_children[$item_id] : 0;
    }


    function preprocess_menu_items($items)
    {
        foreach ($items as $item) {
            if ($item->menu_item_parent) {
                if (!isset($this->menu_item_children[$item->menu_item_parent])) {
                    $this->menu_item_children[$item->menu_item_parent] = 0;
                }
                $this->menu_item_children[$item->menu_item_parent]++;
            }
        }
    }
}
