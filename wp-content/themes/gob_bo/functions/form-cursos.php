<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_cursos_65c629a1f21f68',
        'title' => 'Cursos',
        'fields' => array(
            array(
                'key' => 'field_cursos_ 65c629a27beb11',
                'label' => 'Título',
                'name' => 'titulo',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_cursos_ 65c629a27dur01',
                'label' => 'Tiempo de duración',
                'name' => 'duracion',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_cursos_65c629a27mod014',
                'label' => 'Modalidad',
                'name' => 'modalidad',
                'type' => 'select',
                'instructions' => 'Selecciona una opción',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    'virtual' => 'Virtual',
                    'presencial' => 'Presencial
                    ',
                ),
                'default_value' => '',
            ),
            array(
                'key' => 'field_cursos_65c629da7beb33',
                'label' => 'Fecha de inicio',
                'name' => 'fecha_inicio',
                'aria-label' => '',
                'type' => 'date_picker',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ),
                'display_format' => 'd/m/Y',
                'return_format' => 'd/m/Y',
                'first_day' => 1,
            ),
            array(
                'key' => 'field_cursos_65c629cc7beb28',
                'label' => 'Contenido de curso',
                'name' => 'descripcion',
                'aria-label' => '',
                'type' => 'wysiwyg',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_cursos_65c629a27beb56',
                'label' => 'Lugar',
                'name' => 'lugar',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            array(
                'key' => 'field_cursos_65c629e77beb497',
                'label' => 'Imagen',
                'name' => 'imagen',
                'aria-label' => '',
                'type' => 'file',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'array',
                'library' => 'all',
                'min_size' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_cursos_65c629a27beb13',
                'label' => 'Descripción nota de prensa pie de la curso',
                'name' => 'infImagen',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),

        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'cursos',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));
});



add_action('init', function () {
    //Buscando el rol activo
    $roles = wp_get_current_user()->roles;
    $key = array_search('administrator', $roles);
    $capabilities = array(
        // Capacidades plural
        'edit_posts' => 'edit_cursos',
        'edit_others_posts' => 'edit_others_cursos',
        'delete_posts' => 'delete_cursos',
        'publish_posts' => 'publish_cursos',
        'read_private_posts' => 'read_private_cursos',

        // Capacidades singular
        'edit_post' => 'edit_curso',
        'delete_post' => 'delete_curso',
        'read_post' => 'read_curso',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_cursos',
        'delete_published_posts' => 'delete_published_cursos',
        'delete_others_posts' => 'delete_others_cursos',
        'edit_private_posts' => 'edit_private_cursos',
        'edit_published_posts' => 'edit_published_cursos'
    );

    register_post_type('cursos', array(
        'labels' => array(
            'name' => 'Cursos',
            'singular_name' => 'curso',
            'menu_name' => 'Cursos',
            'all_items' => 'Todas los cursos',
            'edit_item' => 'Editar curso',
            'view_item' => 'Ver curso',
            'view_items' => 'Ver cursos',
            'add_new_item' => 'Añadir nuevo curso',
            'add_new' => 'Añadir nuevo curso',
            'new_item' => 'Nueva curso',
            'parent_item_colon' => 'curso superior:',
            'search_items' => 'Buscar cursos',
            'not_found' => 'No se han encontrado cursos',
            'not_found_in_trash' => 'No hay cursos en la papelera',
            'archives' => 'Archivo de curso',
            'attributes' => 'Atributos de curso',
            'insert_into_item' => 'Insertar en curso',
            'uploaded_to_this_item' => 'Subido a este curso',
            'filter_items_list' => 'Filtrar lista de cursos',
            'filter_by_date' => 'Filtrar cursos por fecha',
            'items_list_navigation' => 'Navegación por lista de cursos',
            'items_list' => 'Lista de cursos',
            'item_published' => 'curso publicado.',
            'item_published_privately' => 'curso publicado de forma privada.',
            'item_reverted_to_draft' => 'curso devuelto a borrador.',
            'item_scheduled' => 'cursos programadas.',
            'item_updated' => 'curso actualizada.',
            'item_link' => 'Enlace a curso',
            'item_link_description' => 'Un enlace a un curso.',
        ),
        'public' => true,
        'publicly_queryable'  => true,
        'show_in_rest' => true,
        'supports' => array(
            0 => 'title',
            2 => 'thumbnail',
        ),
        'menu_icon' => 'dashicons-info',
        'delete_with_user' => false,

        'show_ui'               => true,
        'show_in_menu'          => $key === false ? true : false,
        // 'map_meta_cap' => true,
        // 'capability_type' => 'curso',
        // 'capabilities' => $capabilities,
    ));
});

function mi_tema_asignar_capacidades_cursos()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');
    // Capacidades plural
    $role->add_cap('edit_cursos');
    $role->add_cap('edit_others_cursos');
    $role->add_cap('delete_cursos');
    $role->add_cap('publish_cursos');
    $role->add_cap('read_private_cursos');

    // Capacidades singular
    $role->add_cap('edit_curso');
    $role->add_cap('delete_curso');
    $role->add_cap('read_curso');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_cursos');
    $role->add_cap('delete_published_cursos');
    $role->add_cap('delete_others_cursos');
    $role->add_cap('edit_private_cursos');
    $role->add_cap('edit_published_cursos');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_cursos');



function agregar_metabox_curso()
{
    add_meta_box(
        'curso_programados', // ID del metabox
        'Programar Cursos', // Título
        'mostrar_metabox_curso', // Función de callback
        'cursos', // Tipo de contenido personalizado
        'normal', // Contexto
        'high' // Prioridad
    );
}
add_action('add_meta_boxes', 'agregar_metabox_curso');

function mostrar_metabox_curso($post)
{
    $programados = get_post_meta($post->ID, '_curso_programados', true);

?>
    <div id="curso-contenedor">
        <?php if ($programados): ?>
            <?php foreach ($programados as $curso): ?>
                <div class="curso-item">
                        <input  type="text" name="curso_programados[<?php echo esc_attr($curso['id']); ?>][codigo]" placeholder="Código de curso..." value="<?php echo $curso['codigo']; ?>">
                        <input type="date" name="curso_programados[<?php echo esc_attr($curso['id']); ?>][fecha]" value="<?php echo $curso['fecha']; ?>">
                        <button class="borrar-curso button">&times;</button>
                  
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <style>
            #curso-contenedor {
                /* display: flex; */
                /* flex-wrap: wrap; */
                gap: 10px;

            }
            #curso-contenedor .curso-item{
                /* display: flex; */
                /* flex-wrap: wrap; */
                padding: 5px;
                gap: 10px;

            }
        </style>
    </div>
    <button id="agregar-curso" class="button" style="margin-top: 10px;">Añadir programación de curso</button>
    <script>
        jQuery(document).ready(function($) {
            $('#agregar-curso').on('click', function(e) {
                e.preventDefault();

                var id = parseInt(Math.random() * 1000000)
                var html = '<div  class="curso-item">' +
                    '<input type="text" name="curso_programados[' + id + '][codigo]"  placeholder="Código de curso..." >' +
                    '<input  type="date" name="curso_programados[' + id + '][fecha]" placeholder="Fecha de inicio...">' +
                    '<button class="borrar-curso button">&times;</button>' +
                    '</div>';
                $('#curso-contenedor').append(html);

            });
            $(document).on('click', '.borrar-curso', function(e) {
                e.preventDefault();
                $(this).parent('.curso-item').remove();
            });
        });
    </script>
<?php
}

function guardar_curso_programados($post_id)
{

    if (array_key_exists('curso_programados', $_POST)) {
        $cursos = [];
        foreach ($_POST['curso_programados'] as $id => $curso) {
            $cursos[] = [
                'id' => $id,
                'codigo' => sanitize_text_field($curso['codigo']),
                'fecha' => sanitize_text_field($curso['fecha']),
            ];
        }
        // var_dump('+++++++++++++++++++++++++++++++', $curso);
        update_post_meta($post_id, '_curso_programados', $cursos);
    } else {
        delete_post_meta($post_id, '_curso_programados');
    }
}
add_action('save_post', 'guardar_curso_programados');
