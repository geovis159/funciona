<?php

/**
 *
 * @package widgets 
 * @author ricarso
 * @version  0.0.1
 */
class SubTitulo_Widget extends WP_Widget
{
    function __construct()
    {

        parent::__construct(false, __('Sub-titulo Widget', 'textdomain'));
    }

    function widget($args, $instance)
    {
        extract($args);
        $variables =   array(
            'titulo' => isset($instance['titulo']) ? $instance['titulo'] : 'Pon tu título aquí'
        );

        echo $before_widget;
        // // Código HTML para mostrar el contenido del widget
?>
        <section id="subtitulo">
            <div class="container py-4">
                <div class="row mb-4">
                    <div id="divider">
                        <hr>
                        <div>
                            <h4><?php echo $variables['titulo'] ?></h4>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php



        echo $after_widget;
    }

    // Método para mostrar el formulario de configuración del widget en el admin
    function form($instance)
    {

        $titulo = isset($instance['titulo']) ? $instance['titulo'] : 'Pon tu título aquí';

    ?>
        <p>
            <label for="<?php echo $this->get_field_id('titulo'); ?>"><?php _e('Título:'); ?></label>
            <input id="<?php echo $this->get_field_id('titulo'); ?>" name="<?php echo $this->get_field_name('titulo'); ?>" type="text" value="<?php echo esc_attr($titulo); ?>" />
        </p>


<?php
        return '';
    }
    // Método para guardar la configuración del widget
    function update($new_instance, $old_instance)
    {

        return $new_instance;
    }
}
