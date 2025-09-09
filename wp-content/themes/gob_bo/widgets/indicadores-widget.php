<?php

/**
 *
 * @package widgets 
 * @author ricarso
 * @version  0.0.1
 */
class Indicadores_Widget extends WP_Widget
{
    function __construct()
    {
        // parent::__construct(
        //     'comunicados_widget_id', // ID del widget
        //     'Comunicados Widget', // Nombre del widget
        //     array('description' => 'Un widget personalizado') // Argumentos
        // );
        parent::__construct(false, __('Indicadores Widget', 'textdomain'));
    }

    function widget($args, $instance)
    {
        extract($args);
        $variables =   array(
            'titulo' => isset($instance['titulo']) ? $instance['titulo'] : 'Indicadores',
            'etiqueta' => !empty($instance['etiqueta']) ? $instance['etiqueta'] : '-1',
            'mensaje_boton' => isset($instance['mensaje_boton']) ? $instance['mensaje_boton'] : 'Ver todas los indicadores',

        );
        echo $before_widget;
        // // Código HTML para mostrar el contenido del widget
?>
        <section id="indicadores">

            <?php get_template_part('template/bloque_indicadores', null, $variables); ?>

        </section>
    <?php
        echo $after_widget;
    }

    // Método para mostrar el formulario de configuración del widget en el admin
    function form($instance)
    {

        $titulo = isset($instance['titulo']) ? $instance['titulo'] : 'Indicadores';
        $etiqueta = !empty($instance['etiqueta']) ? $instance['etiqueta'] : '-1';
        $mensaje_boton = isset($instance['mensaje_boton']) ? $instance['mensaje_boton'] : 'Ver todas los indicadores';

    ?>
        <p>
            <label for="<?php echo $this->get_field_id('titulo'); ?>"><?php _e('Título:'); ?></label>
            <input id="<?php echo $this->get_field_id('titulo'); ?>" name="<?php echo $this->get_field_name('titulo'); ?>" type="text" value="<?php echo esc_attr($titulo); ?>" />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('mensaje_boton'); ?>"><?php _e('Mensaje boton:'); ?></label>
            <input id="<?php echo $this->get_field_id('mensaje_boton'); ?>" name="<?php echo $this->get_field_name('mensaje_boton'); ?>" type="text" value="<?php echo esc_attr($mensaje_boton); ?>" />
        </p>

        <!-- Selector de términos (categorías o etiquetas) -->
        <p>
            <label for="<?php echo $this->get_field_id('etiqueta'); ?>">Selecciona término:</label>
            <select class="widefat" id="<?php echo $this->get_field_id('etiqueta'); ?>" name="<?php echo $this->get_field_name('etiqueta'); ?>">
                <option value='-1'> Todos </option>
                <?php
                $terms = get_terms(array(
                    'taxonomy' => 'tipo_indicador',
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
        $instance['etiqueta'] = (!empty($new_instance['etiqueta'])) ? sanitize_text_field($new_instance['etiqueta']) : '';
        $instance['mensaje_boton'] = sanitize_text_field($new_instance['mensaje_boton']);

        return $instance;
    }
}
