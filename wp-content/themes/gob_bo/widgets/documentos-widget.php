<?php

/**
 *
 * @package widgets 
 * @author ricarso
 * @version  0.0.1
 */
class Documentos_Widget extends WP_Widget
{
    function __construct()
    {
        // parent::__construct(
        //     'custom_widget', // ID del widget
        //     'Servicios Widget', // Nombre del widget
        //     array('description' => 'Un widget personalizado') // Argumentos
        // );
        parent::__construct(false, __('Documentos Widget', 'textdomain'));
    }

    function widget($args, $instance)
    {
        extract($args);
        $variables = array(
            'titulo' => isset($instance['titulo']) ? $instance['titulo'] : 'Documentos',
            'mensaje_boton' => isset($instance['mensaje_boton']) ? $instance['mensaje_boton'] : 'Ver todos los documentos',
            'etiqueta' => !empty($instance['etiqueta']) ? $instance['etiqueta'] : '-1',
            'cantidad' => isset($instance['cantidad']) ? $instance['cantidad'] : 6

        );

        echo $before_widget;
        // // Código HTML para mostrar el contenido del widget
        ?>
        <section
            id="documentos"><?php get_template_part('template/bloque_documentos', null, $variables); ?>
        </section>
        <?php
        echo $after_widget;
    }

    // Método para mostrar el formulario de configuración del widget en el admin
    function form($instance)
    {

        $titulo = isset($instance['titulo']) ? $instance['titulo'] : 'Documentos';
        $etiqueta = !empty($instance['etiqueta']) ? $instance['etiqueta'] : '-1';
        $cantidad = isset($instance['cantidad']) ? $instance['cantidad'] : 6;

        ?>
        <p>
            <label for="<?php echo $this->get_field_id('titulo'); ?>"><?php _e('Título:'); ?></label>
            <input id="<?php echo $this->get_field_id('titulo'); ?>" name="<?php echo $this->get_field_name('titulo'); ?>" type="text" value="<?php echo esc_attr($titulo); ?>"/>
        </p>

         <!-- Selector de términos (categorías o etiquetas) -->
         <p>
            <label for="<?php echo $this->get_field_id('etiqueta'); ?>">Selecciona término:</label>
            <select class="widefat" id="<?php echo $this->get_field_id('etiqueta'); ?>" name="<?php echo $this->get_field_name('etiqueta'); ?>">
            <option value='-1'> Todos </option>
                <?php
                $terms = get_terms(array(
                    'taxonomy' => 'tipo_documento',
                    'hide_empty' => false,
                ));
                foreach ($terms as $term_option) {
                    echo '<option value="' . esc_attr($term_option->term_id) . '" ' . selected($etiqueta, $term_option->term_id, false) . '>' . esc_html($term_option->name) . '</option>';
                }
                ?>
            </select>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('cantidad'); ?>"><?php _e('Cantidad:'); ?></label>
            <input id="<?php echo $this->get_field_id('cantidad'); ?>" name="<?php echo $this->get_field_name('cantidad'); ?>" type="number" value="<?php echo esc_attr($cantidad); ?>"/>
        </p>
        <?php
        return '';
    }
    // Método para guardar la configuración del widget
    function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['titulo'] = sanitize_text_field($new_instance['titulo']);
        $instance['etiqueta'] = (!empty($new_instance['etiqueta'])) ? sanitize_text_field($new_instance['etiqueta']) : '';
        $instance['cantidad'] = sanitize_text_field($new_instance['cantidad']);

        return $instance;
    }
}
