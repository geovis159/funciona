<?php

/**
 *
 * @package widgets 
 * @author ricarso
 * @version  0.0.1
 */
class NotasPrensa_Widget extends WP_Widget
{
    function __construct()
    {
        // parent::__construct(
        //     'notas_de_prensa_widget_id', // ID del widget
        //     'Notas de prensa Widget', // Nombre del widget
        //     array('description' => 'Un widget personalizado') // Argumentos
        // );
        parent::__construct(false, __('Notas de prensa Widget', 'textdomain'));
    }

    function widget($args, $instance)
    {
        extract($args);
        $variables = array(
            'titulo' => isset($instance['titulo']) ? $instance['titulo'] : 'Notas de prensa',
            'mensaje_boton' => isset($instance['mensaje_boton']) ? $instance['mensaje_boton'] : 'Ver todas las notas',
            'page_id' => !empty($instance['page_id']) ? $instance['page_id'] : 0,
            'cantidad' => isset($instance['cantidad']) ? $instance['cantidad'] : 6,
            'etiqueta' => !empty($instance['etiqueta']) ? $instance['etiqueta'] : '-1'

        );

        echo $before_widget;
        // // Código HTML para mostrar el contenido del widget
?>
        <section
            id="nota-prensa"><?php
                                get_template_part('template/bloque_notas-prensa', null, $variables);
                                ?>
        </section>
    <?php
        echo $after_widget;
    }

    // Método para mostrar el formulario de configuración del widget en el admin
    function form($instance)
    {
        $titulo = isset($instance['titulo']) ? $instance['titulo'] : 'Notas de prensa';
        $cantidad = isset($instance['cantidad']) ? $instance['cantidad'] : 6;
        $mensaje_boton = isset($instance['mensaje_boton']) ? $instance['mensaje_boton'] : 'Ver todas las notas';
        $page_id = !empty($instance['page_id']) ? $instance['page_id'] : 0;
        $etiqueta = !empty($instance['etiqueta']) ? $instance['etiqueta'] : '-1';
    ?>
        <p>
            <label for="<?php echo $this->get_field_id('titulo'); ?>"><?php _e('Título:'); ?></label>
            <input id="<?php echo $this->get_field_id('titulo'); ?>" name="<?php echo $this->get_field_name('titulo'); ?>" type="text" value="<?php echo esc_attr($titulo); ?>" />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('mensaje_boton'); ?>"><?php _e('Mensaje boton:'); ?></label>
            <input id="<?php echo $this->get_field_id('mensaje_boton'); ?>" name="<?php echo $this->get_field_name('mensaje_boton'); ?>" type="text" value="<?php echo esc_attr($mensaje_boton); ?>" />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('link_url'); ?>">
                <?php _e('URL del enlace:', 'text_domain'); ?>
            </label>
            <?php
            wp_dropdown_pages(array(
                'id'               => $this->get_field_id('page_id'),
                'name'             => $this->get_field_name('page_id'),
                'selected'         => $page_id,
                'show_option_none' => __('Ninguna página', 'text_domain'),
                'class'            => 'widefat',
            ));
            ?>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('cantidad'); ?>"><?php _e('Cantidad:'); ?></label>
            <input id="<?php echo $this->get_field_id('cantidad'); ?>" name="<?php echo $this->get_field_name('cantidad'); ?>" type="number" value="<?php echo esc_attr($cantidad); ?>" />
        </p>


        <!-- Selector de términos (categorías o etiquetas) -->
        <p>
            <label for="<?php echo $this->get_field_id('etiqueta'); ?>">Selecciona término:</label>
            <select class="widefat" id="<?php echo $this->get_field_id('etiqueta'); ?>" name="<?php echo $this->get_field_name('etiqueta'); ?>">
                <option value='-1'> Todos </option>
                <?php
                $terms = get_terms(array(
                    'taxonomy' => 'tipo_nota',
                    'hide_empty' => false,
                ));
                foreach ($terms as $term_option) {
                    echo '<option value="' . esc_attr($term_option->term_id) . '" ' . selected($etiqueta, $term_option->term_id, false) . '>' . esc_html($term_option->name) . '</option>';
                }
                ?>
            </select>
        </p>
<?php
        return '';
    }
    // Método para guardar la configuración del widget
    function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['titulo'] = sanitize_text_field($new_instance['titulo']);
        $instance['mensaje_boton'] = sanitize_text_field($new_instance['mensaje_boton']);
        $instance['page_id'] = (!empty($new_instance['page_id'])) ? intval($new_instance['page_id']) : 0;
        $instance['cantidad'] = sanitize_text_field($new_instance['cantidad']);
        $instance['etiqueta'] = (!empty($new_instance['etiqueta'])) ? sanitize_text_field($new_instance['etiqueta']) : '';

        return $instance;
    }
}
