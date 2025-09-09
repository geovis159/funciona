<?php
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group(array(
        'key' => 'grupo_pei',
        'title' => 'Plan Estaratégico Institucional',
        'fields' => array(

            array(
                'key' => 'field_pei_3',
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
                    'value' => 'pei',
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
        'edit_posts' => 'edit_peis',
        'edit_others_posts' => 'edit_others_peis',
        'delete_posts' => 'delete_peis',
        'publish_posts' => 'publish_peis',
        'read_private_posts' => 'read_private_peis',

        // Capacidades singular
        'edit_post' => 'edit_pei',
        'delete_post' => 'delete_pei',
        'read_post' => 'read_pei',
        // Otras capacidades

        'read' => 'read',
        'delete_private_posts' => 'delete_private_pei',
        'delete_published_posts' => 'delete_published_pei',
        'delete_others_posts' => 'delete_others_pei',
        'edit_private_posts' => 'edit_private_pei',
        'edit_published_posts' => 'edit_published_pei'
    );
    register_post_type('pei', array(
        'labels' => array(
            'name' => 'Plan estratégico institucional',
            'singular_name' => 'plan estratégico institucional',
            'menu_name' => 'Plan estratégico institucional',
            'all_items' => 'Todas los plan estratégico institucional',
            'edit_item' => 'Editar plan estratégico institucional',
            'view_item' => 'Ver plan estratégico institucional',
            'view_items' => 'Ver plan estratégico institucional',
            'add_new_item' => 'Añadir nueva plan estratégico institucional',
            'add_new' => 'Añadir nueva plan estratégico institucional',
            'new_item' => 'Nueva plan estratégico institucional',
            'parent_item_colon' => 'Tramite superior:',
            'search_items' => 'Buscar plan estratégico institucional',
            'not_found' => 'No se han encontrado plan estratégico institucional',
            'not_found_in_trash' => 'No hay plan estratégico institucional en la papelera',
            'archives' => 'Archivo de plan estratégico institucional',
            'attributes' => 'Atributos de plan estratégico institucional',
            'insert_into_item' => 'Insertar en plan estratégico institucional',
            'uploaded_to_this_item' => 'Subido a esta plan estratégico institucional',
            'filter_items_list' => 'Filtrar lista de plan estratégico institucional',
            'filter_by_date' => 'Filtrar por fecha',
            'items_list_navigation' => 'Navegación por la lista de plan estratégico institucional',
            'items_list' => 'Lista de plan estratégico institucional',
            'item_published' => 'PEI publicada.',
            'item_published_privately' => 'PEI publicada de forma privada.',
            'item_reverted_to_draft' => 'PEI devuelta a borrador.',
            'item_scheduled' => 'PEI programada',
            'item_updated' => 'PEI actualizada',
            'item_link' => 'Enlace a plan estratégico institucional',
            'item_link_description' => 'Un enlace a una plan estratégico institucional.',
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
        'capability_type' => 'pei',
        'capabilities' => $capabilities,
    ));
});



function mi_tema_asignar_capacidades_pei()
{
    // Obtiene el rol de administrador
    $role = get_role('administrator');


    // Capacidades plural
    $role->add_cap('edit_peis');
    $role->add_cap('edit_others_peis');
    $role->add_cap('delete_peis');
    $role->add_cap('publish_peis');
    $role->add_cap('read_private_peis');

    // Capacidades singular
    $role->add_cap('edit_pei');
    $role->add_cap('delete_pei');
    $role->add_cap('read_pei');
    // Otras capacidades

    $role->add_cap('read');
    $role->add_cap('delete_private_pei');
    $role->add_cap('delete_published_pei');
    $role->add_cap('delete_others_pei');
    $role->add_cap('edit_private_pei');
    $role->add_cap('edit_published_pei');
}
add_action('admin_init', 'mi_tema_asignar_capacidades_pei');

function agregar_metabox_pei()
{
    add_meta_box(
        'grupo_pei', // ID del metabox
        'Agregar documentos', // Título
        'mostrar_metabox_pei', // Función de callback
        'pei', // Tipo de contenido personalizado
        'normal', // Contexto
        'low' // Prioridad
    );
}
add_action('add_meta_boxes', 'agregar_metabox_pei');

function mostrar_metabox_pei($post)
{
    $pei_documentos = get_post_meta($post->ID, '_documentos_pei', true);

?>

    <ul id="form-documentos">
        <?php if ($pei_documentos): ?>
            <?php foreach ($pei_documentos as $documento): ?>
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

                        <input type="text" name="documentos_pei[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
                        <button class="btn-eliminar button">&times;</button>
                        <input type="hidden" name="documentos_pei[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
                        <input type="hidden" name="documentos_pei[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
                        <input type="hidden" name="documentos_pei[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
                            '<input  type="text" name="documentos_pei[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
                            '<button class="btn-eliminar button">&times;</button>' +
                            '<input type="hidden" name="documentos_pei[' + documento.id + '][nombre]" value="' + documento.name + '">' +
                            '<input type="hidden" name="documentos_pei[' + documento.id + '][url]" value="' + documento.url + '">' +
                            '<input type="hidden" name="documentos_pei[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_pei($post_id)
{
    if (array_key_exists('documentos_pei', $_POST)) {
        $documento = [];
        foreach ($_POST['documentos_pei'] as $id => $imagen) {
            $documento[] = [
                'id'          => $id,
                'nombre'         => sanitize_text_field($imagen['nombre']),
                'url'         => sanitize_text_field($imagen['url']),
                'descripcion' => sanitize_text_field($imagen['descripcion']),
                'tipo'           => sanitize_text_field($imagen['tipo']),
            ];
        }
        update_post_meta($post_id, '_documentos_pei', $documento);
    } else {
        delete_post_meta($post_id, '_documentos_pei');
    }
}
add_action('save_post', 'guardar_documentos_pei');
