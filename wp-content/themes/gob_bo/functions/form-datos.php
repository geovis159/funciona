<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_672cba9dbe321',
		'title' => 'Datos y Estadísitcas',
		'fields' => array(

			array(
				'key' => 'field_672cbaca4eb00',
				'label' => 'año/periodo',
				'name' => 'anio',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 1,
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
				'key' => 'field_672cbae54eb01',
				'label' => 'Descripcion',
				'name' => 'descripcion',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 1,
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
				'key' => 'field_672cbae54eb22',
				'label' => 'Enlace interno/externo',
				'name' => 'enlace',
				'aria-label' => '',
				'type' => 'link',
				'instructions' => 'Este enlace irá en la misma columna que documentos',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
			),

		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'datos',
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
	register_post_type('datos', array(
		'labels' => array(
			'name' => 'Datos y Estadisticas',
			'singular_name' => 'Datos',
			'menu_name' => 'Datos y Estadisticas',
			'all_items' => 'Todos Datos y Estadisticas',
			'edit_item' => 'Editar Datos',
			'view_item' => 'Ver Datos',
			'view_items' => 'Ver Datos y Estadisticas',
			'add_new_item' => 'Añadir nuevo Datos',
			'add_new' => 'Añadir nuevo Datos',
			'new_item' => 'Nuevo Datos',
			'parent_item_colon' => 'Datos superior:',
			'search_items' => 'Buscar Datos y Estadisticas',
			'not_found' => 'No se han encontrado datos y estadisticas',
			'not_found_in_trash' => 'No hay datos y estadisticas en la papelera',
			'archives' => 'Archivo de Datos',
			'attributes' => 'Atributos de Datos',
			'insert_into_item' => 'Insertar en datos',
			'uploaded_to_this_item' => 'Subido a este datos',
			'filter_items_list' => 'Filtrar lista de datos y estadisticas',
			'filter_by_date' => 'Filtrar datos y estadisticas por fecha',
			'items_list_navigation' => 'Navegación por la lista de Datos y Estadisticas',
			'items_list' => 'Lista de Datos y Estadisticas',
			'item_published' => 'Datos publicado.',
			'item_published_privately' => 'Datos publicado de forma privada.',
			'item_reverted_to_draft' => 'Datos devuelto a borrador.',
			'item_scheduled' => 'Datos programados.',
			'item_updated' => 'Datos actualizado.',
			'item_link' => 'Enlace a Datos',
			'item_link_description' => 'Un enlace a un datos.',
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

function agregar_metabox_datos_estadisticas()
{
	add_meta_box(
		'grupo_datos_estadisticas', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_datos_estadisticas', // Función de callback
		'datos', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_datos_estadisticas');

function mostrar_metabox_datos_estadisticas($post)
{
	$datos_estadisticas_documentos = get_post_meta($post->ID, '_documentos_datos_estadisticas', true);

?>

	<ul id="form-documentos">
		<?php if ($datos_estadisticas_documentos): ?>
			<?php foreach ($datos_estadisticas_documentos as $documento): ?>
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

						<input type="text" name="documentos_datos_estadisticas[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_datos_estadisticas[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_datos_estadisticas[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_datos_estadisticas[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_datos_estadisticas[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_datos_estadisticas[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_datos_estadisticas[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_datos_estadisticas[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_datos_estadisticas($post_id)
{
	if (array_key_exists('documentos_datos_estadisticas', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_datos_estadisticas'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_datos_estadisticas', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_datos_estadisticas');
	}
}
add_action('save_post', 'guardar_documentos_datos_estadisticas');
