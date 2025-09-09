<?php
class Wp_mapa_sitio_walker extends Walker_Nav_Menu
{
    private $menu_item_children = [];
    private $contador = 1;
    // Inicia el nivel del submenú
    function start_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);
        $classes_0 =  ' show  ms-2 ';
        $classes_1 =  ' show  ms-2  ';
        $classes_2 =  ' ';

        if ($depth == 0) {
            $this->contador++;

            $output .= "\n$indent<ul  class=\"$classes_0\">\n";
        } else if ($depth == 1) {
            $output .= "\n$indent<ul class=\"$classes_1\"" .  " id=\"collapseMenu" . $args->walker->current_item->ID . "\"" . ">\n";
        } else {
            $output .= "\n$indent<ul class=\"$classes_2\">\n";
        }
    }

    // Genera cada elemento del menú
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $this->current_item = $item;

        $indent = str_repeat("\t", $depth);
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        // Agregar clases específicas de Bootstrap
        if ($args->walker->has_children) {
            $classes[] = '';
        }
        if ($depth === 0) {
            $classes[] = '';
        }
        if ($depth == 1) {
            $classes[] = 'pb-1';
        }
        if ($depth == 2) {
            $classes[] = 'pt-1';
        }
        if (in_array('current-menu-item', $classes)) {
            $classes[] = 'active';
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class=" ' . esc_attr($class_names) . '"' : '';

        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names . '>';

        $atts = array();
        $atts['title'] = !empty($item->title) ? $item->title : '';
        $atts['target'] = !empty($item->target) ? $item->target : '';
        $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
        // $atts['href'] = !empty($item->url) ? $item->url : '';

        // Si el elemento tiene hijos, se agrega la clase de Bootstrap y el atributo data-toggle

        if ($args->walker->has_children) {
            if ($depth == 0) {
                $atts['class'] = 'nav-link texto-nivel-0';
                $atts['data-bs-toggle'] = '';
            }
            if ($depth == 1) {
                // var_dump($args->walker->current_item->ID);
                // echo '</br>';
                $atts['class'] = 'texto-nivel-1 justify-content-between d-flex align-items-center';

                $atts['role'] = 'button';
                $atts['aria-expanded'] = 'true';
            }
            $atts['data-bs-auto-close'] = 'outside';
        } else {
            if ($depth == 0) {
                $atts['class'] = 'nav-link texto-nivel-0';
            }
            if ($depth == 1) {
                $atts['class'] = 'texto-nivel-1  ';
            }
            if ($depth == 2) {

                $atts['class'] = 'texto-nivel-2 d-flex justify-content-between align-items-center';
            }
        }
        $active_class = ($item->current || $item->current_item_ancestor || in_array("current_page_parent", $item->classes, true) || in_array("current-post-ancestor", $item->classes, true)) ?  ' activo ' : '';
        $atts['class'] .= ' ' . $active_class;

        $atts['href'] = !empty($item->url) ? $item->url : '';

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args);
        $attributes = '';

        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $attributes .= ' ' . $attr . '="' . esc_attr($value) . '"';
            }
        };
        $item_output = $args->before;

        $item_output .= '<a' . $attributes . '>';


        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;


        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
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
        $output .= "</li>{$n}";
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
        $indent  = str_repeat($t, $depth);
        $output .= "$indent</ul>{$n}";
    }
}
