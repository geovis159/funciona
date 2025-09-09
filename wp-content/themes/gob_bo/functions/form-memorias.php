<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group(array(
        'key' => 'grupo_memorias',
        'title' => 'Memorias Institucionales',
        'fields' => array(

            array(
                'key' => 'field_1_m',
                'label' => 'Gestión',
                'name' => 'anio',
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
                'display_format' => 'Y',
                'return_format' => 'Y',
                'first_day' => 1,
            ),

            array(
                'key' => 'field_3_m',
                'label' => 'Descripción',
                'name' => 'descripcion',
                'aria-label' => '',
                'type' => 'textarea',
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
                    'value' => 'memoria',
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
        'edit_posts' => 'edit_memorias',
        'edit_others_posts' => 'edit_others_memorias',
        'delete_posts' => 'delete_memorias',
        'publish_posts' => 'publish_memorias',
        'read_private_posts' => 'read_private_memorias',

        // Capacidades singular
        'edit_post' => 'edit_memoria',
        'delete_post' => 'delete_memoria',
        'read_post' => 'read_memoria',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_memorias',
        'delete_published_posts' => 'delete_published_memorias',
        'delete_others_posts' => 'delete_others_memorias',
        'edit_private_posts' => 'edit_private_memorias',
        'edit_published_posts' => 'edit_published_memorias'
    );
    register_post_type('memoria', array(
        'labels' => array(
            'name' => 'Memorias',
            'singular_name' => 'memoria',
            'menu_name' => 'Memorias institucionales',
            'all_items' => 'Todas los memorias',
            'edit_item' => 'Editar memoria',
            'view_item' => 'Ver memoria',
            'view_items' => 'Ver memorias',
            'add_new_item' => 'Añadir nueva memoria',
            'add_new' => 'Añadir nueva memoria',
            'new_item' => 'Nueva memoria',
            'parent_item_colon' => 'Tramite superior:',
            'search_items' => 'Buscar memoria',
            'not_found' => 'No se han encontrado memorias',
            'not_found_in_trash' => 'No hay memorias en la papelera',
            'archives' => 'Archivo de memorias',
            'attributes' => 'Atributos de memoria',
            'insert_into_item' => 'Insertar en memoria',
            'uploaded_to_this_item' => 'Subido a esta memoria',
            'filter_items_list' => 'Filtrar lista de memorias',
            'filter_by_date' => 'Filtrar por fecha',
            'items_list_navigation' => 'Navegación por la lista de memorias',
            'items_list' => 'Lista de memorias',
            'item_published' => 'Memoria publicada.',
            'item_published_privately' => 'Memoria publicada de forma privada.',
            'item_reverted_to_draft' => 'Memoria devuelta a borrador.',
            'item_scheduled' => 'Memoria programada',
            'item_updated' => 'Memoria actualizada',
            'item_link' => 'Enlace a memoria',
            'item_link_description' => 'Un enlace a una memoria.',
        ),
        'public' => true,
        'show_in_rest' => true,
        'supports' => array(
            0 => 'title',
            2 => 'thumbnail',
        ),
        'menu_icon' => 'dashicons-building',
        'delete_with_user' => false,
        'show_ui'               => true,
        'show_in_menu'          => $key === false ? true : false,
        'map_meta_cap' => true,
        'capability_type' => 'memoria',
        'capabilities' => $capabilities,
    ));
});



function mi_tema_asignar_capacidades_memorias()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');


    // Capacidades plural
    $role->add_cap('edit_memorias');
    $role->add_cap('edit_others_memorias');
    $role->add_cap('delete_memorias');
    $role->add_cap('publish_memorias');
    $role->add_cap('read_private_memorias');

    // Capacidades singular
    $role->add_cap('edit_memoria');
    $role->add_cap('delete_memoria');
    $role->add_cap('read_memoria');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_memorias');
    $role->add_cap('delete_published_memorias');
    $role->add_cap('delete_others_memorias');
    $role->add_cap('edit_private_memorias');
    $role->add_cap('edit_published_memorias');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_memorias');

function agregar_metabox_memorias()
{
    add_meta_box(
        'grupo_memorias', // ID del metabox
        'Agregar documentos', // Título
        'mostrar_metabox_memorias', // Función de callback
        'memoria', // Tipo de contenido personalizado
        'normal', // Contexto
        'low' // Prioridad
    );
}
add_action('add_meta_boxes', 'agregar_metabox_memorias');

function mostrar_metabox_memorias($post)
{
    $memorias_documentos = get_post_meta($post->ID, '_documentos_memorias', true);

?>

    <ul id="form-documentos">
        <?php if ($memorias_documentos): ?>
            <?php foreach ($memorias_documentos as $documento): ?>
                <?php // var_dump($documento) 
                ?>

                <li class="documento-item">
                    <a target="_blank" href="<?php echo esc_url($documento['url']); ?>" style="display: flex; justify-content: flex-start; align-items: center; ">
                        <span class="dashicons dashicons-media-document" style="padding: 20px;"></span>
                        <div style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 1;-webkit-box-orient: vertical;">
                            <h5> <?php echo $documento['nombre']; ?></h5>
                        </div>
                    </a>
                    <div class="documento documento-item-content">

                        <input type="text" name="documentos_memorias[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
                        <button class="btn-eliminar button">&times;</button>
                        <input type="hidden" name="documentos_memorias[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
                        <input type="hidden" name="documentos_memorias[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
                        <input type="hidden" name="documentos_memorias[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
                    </div>
                </li>

            <?php endforeach; ?>
        <?php endif; ?>
        <style>
            .documento-item {
                display: flex;
                flex-direction: column;
            }

            .documento-item h5 {
                margin: 0;
                font-size: 12px;
            }

            .documento-item-content {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .documento-item input {
                /* flex-grow: 1; */
                margin-left: 10px;
                width: 95%;
                /* padding: 5px; */
            }

            .btn-eliminar {
                background-color: red;
                color: white;
                border: none;
                padding: 5px;
                cursor: pointer;
            }


            #form-documentos {
                width: 95%;
                border: 1px solid #ccc;
                padding: 10px;
                border-radius: 5px;
                background-color: #f9f9f9;

            }
        </style>
    </ul>
    <button id="agregar-documentos" class="button" style="margin-top: 10px;">Añadir documentos</button>
    <script>
        jQuery(document).ready(function($) {
            var frame;
            $('#agregar-documentos').on('click', function(e) {
                e.preventDefault();
                if (frame) {
                    frame.open();
                    return;
                }
                frame = wp.media({
                    title: 'Seleccionar documentos',
                    library: {
                        type: 'application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                    },
                    button: {
                        text: 'Usar estos documentos'
                    },
                    multiple: true
                });
                frame.on('select', function() {
                    var documentos = frame.state().get('selection').toJSON();
                    documentos.forEach(function(documento) {
                        var html =
                            '<li class="documento-item">' +
                            '<a target="_blank" href="' + documento.url + '" style="display: flex; justify-content: flex-start; align-items: center; ">' +
                            '<span class="dashicons dashicons-media-document" style="font-size: 30px;padding: 20px;"></span>' +
                            '<div style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 1;-webkit-box-orient: vertical;">' +
                            '<h5> ' + documento.name + '</h5>' +
                            '</div>' +
                            '</a>' +
                            '<div class="documento documento-item-content">' +
                            '<input  type="text" name="documentos_memorias[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
                            '<button class="btn-eliminar button">&times;</button>' +
                            '<input type="hidden" name="documentos_memorias[' + documento.id + '][nombre]" value="' + documento.name + '">' +
                            '<input type="hidden" name="documentos_memorias[' + documento.id + '][url]" value="' + documento.url + '">' +
                            '<input type="hidden" name="documentos_memorias[' + documento.id + '][tipo]" value="pdf">' +
                            '</div>' +
                            '</li>'

                        $('#form-documentos').append(html);
                    });
                });
                frame.open();
            });
            $(document).on('click', '.btn-eliminar', function(e) {
                e.preventDefault();
                $(this).parent().parent('.documento-item').remove();
            });
        });
    </script>
<?php
}

function guardar_documentos_memorias($post_id)
{
    if (array_key_exists('documentos_memorias', $_POST)) {
        $documento = [];
        foreach ($_POST['documentos_memorias'] as $id => $imagen) {
            $documento[] = [
                'id'          => $id,
                'nombre'         => sanitize_text_field($imagen['nombre']),
                'url'         => sanitize_text_field($imagen['url']),
                'descripcion' => sanitize_text_field($imagen['descripcion']),
                'tipo'           => sanitize_text_field($imagen['tipo']),
            ];
        }
        update_post_meta($post_id, '_documentos_memorias', $documento);
    } else {
        delete_post_meta($post_id, '_documentos_memorias');
    }
}
add_action('save_post', 'guardar_documentos_memorias');
