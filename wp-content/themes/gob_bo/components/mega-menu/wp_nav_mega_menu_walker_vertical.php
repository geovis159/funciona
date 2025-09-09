<?php

/**
 * Archivo para la clase personalizada del walker de navegación de menús de WordPress para Bootstrap  5.
 *
 * @package Mega menu 
 * @author s.guerrero
 * @version  0.0.1
 */

class wp_nav_menu_walker_vertical extends Walker_Nav_menu
{
    private $current_item;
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
            $output .= "\n$indent<ul" . ">\n";
        }
        if ($depth < 1) {
            $output .= "\n$indent<ul class=\"dropdown-menu$submenu menu-tablero" . esc_attr(implode(" ", $dropdown_menu_class)) . " container  depth_$depth\">\n";
        }

        if ($depth === 0) {
            $output .= '<div class="container" >
                            <div class="p-2" data-type="titulo-lista-' . $depth . '">
                                <h5 class="pl-4 mb-0">' . $this->current_item->title . '</h5>
                            </div>
                        </div>';
            $output .= '<div class="container">';
            $output .= '<div class="row my-0">';
            // $output .= '<div class="col-md-12 col-xl-3 mb-3 mb-md-0">';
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

        $classes[] = ($args->walker->has_children) ? 'dropdown position-static' : '';
        $classes[] = 'nav-item';
        $classes[] = 'nav-item-' . $item->ID;
        // if ($depth && $args->walker->has_children) {
        //   $classes[] = 'dropdown-menu dropdown-menu-end';
        // }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));

        $class_names = ' class="' . esc_attr($class_names) . ($depth === 1 ? ' justify-content-between' : ' justify-content-between') . '"';

        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
        $id = strlen($id) ? ' id="' . esc_attr($id) . '"' : '';

        $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url) ? ' href="' . ($depth > 0 ? esc_attr($item->url) : '') . '"' : '';

        if ($depth === 2) {
            $output .= '<div class="list-group list-group-flush">';
            $output .= '<a ' . $attributes . ' class="nav-link d-flex justify-content-between">';
            $output .= $item->title;

            $output .= ((!empty($item->target)) ? '<i class="bi bi-box-arrow-up-right"></i>
                            </a>' : '<i class="bi bi-arrow-right"></i>
                            </a>');
        }

        if ($depth < 2) {
            if ($depth === 0) {
                $output .= '<div class="container">';
            }

            if ($depth === 1) {
                $output .= '<div class="col-md-3 col-xl-3 mb-3 mb-md-0">';
            }

            $output .= $indent . '<li ' . $id . $value . $class_names . $li_attributes . $dataAttributes . '>';

            $active_class = ($item->current || $item->current_item_ancestor || in_array("current_page_parent", $item->classes, true) || in_array("current-post-ancestor", $item->classes, true)) ? 'active' : '';
            // $nav_link_class = ( $depth > 0 ) ? 'dropdown-item ' : 'nav-link ';
            $nav_link_class = 'nav-link ';
            $attributes .= ($args->walker->has_children) ? ' class="' . $nav_link_class . $active_class .
                ($depth === 1 ? ' d-flex justify-content-between ' : '') .
                ($depth < 1 ? ' dropdown-toggle ' : '') .
                '" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"' :
                ' class="' . $nav_link_class . $active_class . ' justify-content-between"';

            $item_output = $args->before;
            $item_output .= '<a' . $attributes . '>';
            $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
            if ($depth === 1 && $args->walker->has_children) {
                $item_output .= '<i class="bi bi-chevron-up"></i>';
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
}
