<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group(array(
        'key' => 'grupo_presupuesto_institucional',
        'title' => 'Presupuesto Institucional',
        'fields' => array(

            array(
                'key' => 'field_12_pi',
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
                'key' => 'field_13_pi',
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
                    'value' => 'presupuesto',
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
        'edit_posts' => 'edit_presupuestos',
        'edit_others_posts' => 'edit_others_presupuestos',
        'delete_posts' => 'delete_presupuestos',
        'publish_posts' => 'publish_presupuestos',
        'read_private_posts' => 'read_private_presupuestos',

        // Capacidades singular
        'edit_post' => 'edit_presupuesto',
        'delete_post' => 'delete_presupuesto',
        'read_post' => 'read_presupuesto',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_presupuestos',
        'delete_published_posts' => 'delete_published_presupuestos',
        'delete_others_posts' => 'delete_others_presupuestos',
        'edit_private_posts' => 'edit_private_presupuestos',
        'edit_published_posts' => 'edit_published_presupuestos'
    );
    register_post_type('presupuesto', array(
        'labels' => array(
            'name' => 'Presupuesto',
            'singular_name' => 'presupuesto',
            'menu_name' => 'Presupuesto institucional',
            'all_items' => 'Todas los presupuestos',
            'edit_item' => 'Editar presupuesto',
            'view_item' => 'Ver presupuesto',
            'view_items' => 'Ver presupuestos',
            'add_new_item' => 'Añadir nueva presupuesto',
            'add_new' => 'Añadir nueva presupuesto',
            'new_item' => 'Nueva presupuesto',
            'parent_item_colon' => 'Tramite superior:',
            'search_items' => 'Buscar presupuesto',
            'not_found' => 'No se han encontrado presupuestos',
            'not_found_in_trash' => 'No hay presupuestos en la papelera',
            'archives' => 'Archivo de presupuestos',
            'attributes' => 'Atributos de presupuesto',
            'insert_into_item' => 'Insertar en presupuesto',
            'uploaded_to_this_item' => 'Subido a esta presupuesto',
            'filter_items_list' => 'Filtrar lista de presupuestos',
            'filter_by_date' => 'Filtrar por fecha',
            'items_list_navigation' => 'Navegación por la lista de presupuestos',
            'items_list' => 'Lista de presupuestos',
            'item_published' => 'PI publicada.',
            'item_published_privately' => 'PI publicada de forma privada.',
            'item_reverted_to_draft' => 'PI devuelta a borrador.',
            'item_scheduled' => 'PI programada',
            'item_updated' => 'PI actualizada',
            'item_link' => 'Enlace a presupuesto',
            'item_link_description' => 'Un enlace a una presupuesto.',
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
        'capability_type' => 'presupuesto',
        'capabilities' => $capabilities,
    ));
});



function mi_tema_asignar_capacidades_presupuestos()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');


    // Capacidades plural
    $role->add_cap('edit_presupuestos');
    $role->add_cap('edit_others_presupuestos');
    $role->add_cap('delete_presupuestos');
    $role->add_cap('publish_presupuestos');
    $role->add_cap('read_private_presupuestos');

    // Capacidades singular
    $role->add_cap('edit_presupuesto');
    $role->add_cap('delete_presupuesto');
    $role->add_cap('read_presupuesto');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_presupuestos');
    $role->add_cap('delete_published_presupuestos');
    $role->add_cap('delete_others_presupuestos');
    $role->add_cap('edit_private_presupuestos');
    $role->add_cap('edit_published_presupuestos');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_presupuestos');

function agregar_metabox_presupuestos()
{
    add_meta_box(
        'grupo_presupuestos', // ID del metabox
        'Agregar documentos', // Título
        'mostrar_metabox_presupuestos', // Función de callback
        'presupuesto', // Tipo de contenido personalizado
        'normal', // Contexto
        'low' // Prioridad
    );
}
add_action('add_meta_boxes', 'agregar_metabox_presupuestos');

function mostrar_metabox_presupuestos($post)
{
    $presupuestos_documentos = get_post_meta($post->ID, '_documentos_presupuestos', true);

?>

    <ul id="form-documentos">
        <?php if ($presupuestos_documentos): ?>
            <?php foreach ($presupuestos_documentos as $documento): ?>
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

                        <input type="text" name="documentos_presupuestos[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
                        <button class="btn-eliminar button">&times;</button>
                        <input type="hidden" name="documentos_presupuestos[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
                        <input type="hidden" name="documentos_presupuestos[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
                        <input type="hidden" name="documentos_presupuestos[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
                            '<input  type="text" name="documentos_presupuestos[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
                            '<button class="btn-eliminar button">&times;</button>' +
                            '<input type="hidden" name="documentos_presupuestos[' + documento.id + '][nombre]" value="' + documento.name + '">' +
                            '<input type="hidden" name="documentos_presupuestos[' + documento.id + '][url]" value="' + documento.url + '">' +
                            '<input type="hidden" name="documentos_presupuestos[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_presupuestos($post_id)
{
    if (array_key_exists('documentos_presupuestos', $_POST)) {
        $documento = [];
        foreach ($_POST['documentos_presupuestos'] as $id => $imagen) {
            $documento[] = [
                'id'          => $id,
                'nombre'         => sanitize_text_field($imagen['nombre']),
                'url'         => sanitize_text_field($imagen['url']),
                'descripcion' => sanitize_text_field($imagen['descripcion']),
                'tipo'           => sanitize_text_field($imagen['tipo']),
            ];
        }
        update_post_meta($post_id, '_documentos_presupuestos', $documento);
    } else {
        delete_post_meta($post_id, '_documentos_presupuestos');
    }
}
add_action('save_post', 'guardar_documentos_presupuestos');
