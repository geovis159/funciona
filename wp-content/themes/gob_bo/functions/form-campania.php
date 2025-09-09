<?php
add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_673ddac65032a',
	'title' => 'Campaña',
	'fields' => array(
		array(
			'key' => 'field_673ddac788f52',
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
			'allow_in_bindings' => 0,
			'placeholder' => '',
			'prepend' => '',
			'append' => '',
		),
		array(
			'key' => 'field_673ddd3288f53',
			'label' => 'Resumen',
			'name' => 'descripcion',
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
			'allow_in_bindings' => 0,
			'placeholder' => '',
			'prepend' => '',
			'append' => '',
		),
		array(
			'key' => 'field_673ddd4b88f54',
			'label' => 'Imagen',
			'name' => 'imagen',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'return_format' => 'array',
			'library' => 'all',
			'min_width' => '',
			'min_height' => '',
			'min_size' => '',
			'max_width' => '',
			'max_height' => '',
			'max_size' => '',
			'mime_types' => '',
			'allow_in_bindings' => 0,
			'preview_size' => 'medium',
		),
		array(
			'key' => 'field_673ddd6e88f55',
			'label' => 'Fecha de Inicio',
			'name' => 'fecha_inicio',
			'aria-label' => '',
			'type' => 'date_picker',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'display_format' => 'd/m/Y',
			'return_format' => 'd/m/Y',
			'first_day' => 1,
			'allow_in_bindings' => 0,
		),
		array(
			'key' => 'field_673ddda888f56',
			'label' => 'Fecha fin',
			'name' => 'fecha_fin',
			'aria-label' => '',
			'type' => 'date_picker',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'display_format' => 'd/m/Y',
			'return_format' => 'd/m/Y',
			'first_day' => 1,
			'allow_in_bindings' => 0,
		),

		array(
			'key' => 'field_673ddda888f57',
			'label' => 'Contenido de campaña',
			'name' => 'detalle',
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
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'post',
			),
		),
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'campania',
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
) );
} );

add_action( 'init', function() {
	$roles = wp_get_current_user()->roles;
    $key = array_search('administrator', $roles);
	register_post_type( 'campania', array(
	'labels' => array(
		'name' => 'Campañas',
		'singular_name' => 'Campaña',
		'menu_name' => 'Campañas',
		'all_items' => 'Todos Campañas',
		'edit_item' => 'Editar Campaña',
		'view_item' => 'Ver Campaña',
		'view_items' => 'Ver Campañas',
		'add_new_item' => 'Añadir nuevo Campaña',
		'add_new' => 'Añadir nuevo Campaña',
		'new_item' => 'Nuevo Campaña',
		'parent_item_colon' => 'Campaña superior:',
		'search_items' => 'Buscar Campañas',
		'not_found' => 'No se han encontrado campañas',
		'not_found_in_trash' => 'No hay campañas en la papelera',
		'archives' => 'Archivo de Campaña',
		'attributes' => 'Atributos de Campaña',
		'insert_into_item' => 'Insertar en campaña',
		'uploaded_to_this_item' => 'Subido a este campaña',
		'filter_items_list' => 'Filtrar lista de campañas',
		'filter_by_date' => 'Filtrar campañas por fecha',
		'items_list_navigation' => 'Navegación por la lista de Campañas',
		'items_list' => 'Lista de Campañas',
		'item_published' => 'Campaña publicado.',
		'item_published_privately' => 'Campaña publicado de forma privada.',
		'item_reverted_to_draft' => 'Campaña devuelto a borrador.',
		'item_scheduled' => 'Campaña programados.',
		'item_updated' => 'Campaña actualizado.',
		'item_link' => 'Enlace a Campaña',
		'item_link_description' => 'Un enlace a un campaña.',
	),
	'public' => true,
	'show_in_rest' => true,
	'supports' => array(
		0 => 'title',
	//	1 => 'editor',
		2 => 'thumbnail',
	//	3 => 'custom-fields',
	),
    'menu_icon' => 'dashicons-info',
	'delete_with_user' => false,
	'show_in_menu'          => $key === false ? true : false,
) );
} );
function agregar_metabox_campania() {
    add_meta_box(
        'campania_imagenes', // ID del metabox
        'Galería de Imágenes', // Título
        'mostrar_metabox_campania', // Función de callback
        'campania', // Tipo de contenido personalizado
        'normal', // Contexto
        'high' // Prioridad
    );
}
add_action('add_meta_boxes', 'agregar_metabox_campania');
function mostrar_metabox_campania($post) {
    $imagenes = get_post_meta($post->ID, '_campania_imagenes', true);
	
    ?>
    <div id="campania-contenedor">
        <?php if ($imagenes): ?>
            <?php foreach ($imagenes as $imagen): ?>
                <div class="campania-item">
						<div class="imagen">
							<img src="<?php echo esc_url($imagen['url']); ?>" style="max-width: 200px; min-height: 200px; object-fit: contain;">
							<input type="hidden" name="campania_imagenes[<?php echo esc_attr($imagen['id']); ?>][url]" value="<?php echo esc_url($imagen['url']); ?>">
							<button class="borrar-imagen button">&times;</button>
						</div>
						<input style="max-width: 200px;" type="text" name="campania_imagenes[<?php echo esc_attr($imagen['id']); ?>][descripcion]" value="<?php echo $imagen['descripcion']; ?>">
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
		<style>
			#campania-contenedor {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;
				height: 

			}
			.imagen {
				position: relative;
			}
			.imagen .borrar-imagen {
				position: absolute;
				z-index: 100;
				right: 2px;
				top: 2px

			}

		</style>
    </div>
    <button id="agregar-imagen" class="button" style="margin-top: 10px;">Añadir Imágenes</button>
    <script>
        jQuery(document).ready(function($) {
            var frame;
            $('#agregar-imagen').on('click', function(e) {
                e.preventDefault();
                if (frame) {
                    frame.open();
                    return;
                }
                frame = wp.media({
                    title: 'Seleccionar Imágenes',
                    button: { text: 'Usar estas imágenes' },
                    multiple: true
                });
                frame.on('select', function() {
                    var images = frame.state().get('selection').toJSON();
					console.log('OSO images:',images);
                    images.forEach(function(image) {
                        var html = '<div  class="campania-item">' +
									'<div class="imagen">'+
									'<img src="' + image.url + '" style="max-width: 200px; mix-width: 200px; min-height: 200px; max-height: 200px; object-fit: contain;">' +
									'<input type="hidden" name="campania_imagenes[' + image.id + '][url]" value="' + image.url + '">' +
									'<button class="borrar-imagen button">&times;</button>' +
									'</div>'+
									'<input style="max-width: 200px;" type="text" name="campania_imagenes[' + image.id + '][descripcion]" placeholder="Descripción...">' +
									'</div>';
                        $('#campania-contenedor').append(html);
                    });
                });
                frame.open();
            });
            $(document).on('click', '.borrar-imagen', function(e) {
                e.preventDefault();
                $(this).parent().parent('.campania-item').remove();
            });
        });
    </script>
    <?php
}

function guardar_campania_imagenes($post_id) {
    if (array_key_exists('campania_imagenes', $_POST)) {
        $campania = [];
        foreach ($_POST['campania_imagenes'] as $id => $imagen) {
            $campania[] = [
                'id'          => $id,
                'url'         => sanitize_text_field($imagen['url']),
                'descripcion' => sanitize_text_field($imagen['descripcion']),
            ];
        }
        update_post_meta($post_id, '_campania_imagenes', $campania);
    } else {
        delete_post_meta($post_id, '_campania_imagenes');
    }
}
add_action('save_post', 'guardar_campania_imagenes');