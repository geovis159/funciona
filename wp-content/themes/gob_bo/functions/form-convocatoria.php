<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_672b7da133870',
		'title' => 'Convocatorias de Adquisición de Bienes y Servicios',
		'fields' => array(

			array(
				'key' => 'field_672b7ddae6501',
				'label' => 'Año',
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
				'default_value' => '',
				'maxlength' => '',
				'allow_in_bindings' => 0,
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_672b7de7e6502',
				'label' => 'Convocatoria',
				'name' => 'conv',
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
				'key' => 'field_672b7df9e6503',
				'label' => 'CUCE',
				'name' => 'cuce',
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
				'key' => 'field_672b7e04e6504',
				'label' => 'Fecha de cierre',
				'name' => 'fecha_de_cierre',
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

		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'convocatoria',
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
	$roles = wp_get_current_user()->roles;
	$key = array_search('administrator', $roles);
	register_post_type('convocatoria', array(
		'labels' => array(
			'name' => 'Convocatorias de Adquisición de Bienes y Servicios',
			'singular_name' => 'convocatoria de adquisición de bienes y servicios',
			'menu_name' => 'Convocatorias',
			'all_items' => 'Todos Convocatorias',
			'edit_item' => 'Editar convocatoria',
			'view_item' => 'Ver convocatoria',
			'view_items' => 'Ver Convocatorias',
			'add_new_item' => 'Añadir nuevo convocatoria',
			'add_new' => 'Añadir nuevo convocatoria',
			'new_item' => 'Nuevo convocatoria',
			'parent_item_colon' => 'convocatoria superior:',
			'search_items' => 'Buscar Convocatorias',
			'not_found' => 'No se han encontrado convocatorias',
			'not_found_in_trash' => 'No hay convocatorias en la papelera',
			'archives' => 'Archivo de convocatoria',
			'attributes' => 'Atributos de convocatoria',
			'insert_into_item' => 'Insertar en convocatoria',
			'uploaded_to_this_item' => 'Subido a este convocatoria',
			'filter_items_list' => 'Filtrar lista de convocatorias',
			'filter_by_date' => 'Filtrar convocatorias por fecha',
			'items_list_navigation' => 'Navegación por la lista de Convocatorias',
			'items_list' => 'Lista de Convocatorias',
			'item_published' => 'convocatoria publicado.',
			'item_published_privately' => 'convocatoria publicado de forma privada.',
			'item_reverted_to_draft' => 'convocatoria devuelto a borrador.',
			'item_scheduled' => 'convocatoria programados.',
			'item_updated' => 'convocatoria actualizado.',
			'item_link' => 'Enlace a convocatoria',
			'item_link_description' => 'Un enlace a un convocatoria.',
		),
		'public' => true,
		'show_in_rest' => true,
		'menu_icon' => 'dashicons-admin-post',
		'supports' => array(
			0 => 'title',
			2 => 'thumbnail',
			3 => 'custom-fields',
		),
		'delete_with_user' => false,
		'show_in_menu'          => $key === false ? true : false,
	));
});

function agregar_metabox_convocatorias()
{
	add_meta_box(
		'grupo_convocatorias', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_convocatorias', // Función de callback
		'convocatoria', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_convocatorias');

function mostrar_metabox_convocatorias($post)
{
	$convocatorias_documentos = get_post_meta($post->ID, '_documentos_convocatorias', true);

?>

	<ul id="form-documentos">
		<?php if ($convocatorias_documentos): ?>
			<?php foreach ($convocatorias_documentos as $documento): ?>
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

						<input type="text" name="documentos_convocatorias[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_convocatorias[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_convocatorias[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_convocatorias[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_convocatorias[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_convocatorias[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_convocatorias[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_convocatorias[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_convocatorias($post_id)
{
	if (array_key_exists('documentos_convocatorias', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_convocatorias'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_convocatorias', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_convocatorias');
	}
}
add_action('save_post', 'guardar_documentos_convocatorias');
