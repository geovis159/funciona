<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_viajes_672cd9d4138f3',
		'title' => 'Informe de Viaje al Exterior',
		'fields' => array(

			array(
				'key' => 'field_viajes_672ce0445e0c1',
				'label' => 'CITE',
				'name' => 'cite',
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
				'key' => 'field_viajes_672ce0445e2c2',
				'label' => 'Referencia',
				'name' => 'referencia',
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
				'key' => 'field_viajes_672ce03b5e0c0',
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

		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'viaje',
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
	register_post_type('viaje', array(
		'labels' => array(
			'name' => 'Informe de viaje al exterior',
			'singular_name' => 'Informe de viaje al exterior',
			'menu_name' => 'Informe de viaje al exterior',
			'all_items' => 'Todas Informes de viajes',
			'edit_item' => 'Editar Informes de viajes',
			'view_item' => 'Ver Informe de viajes',
			'view_items' => 'Ver Informes de viajes',
			'add_new_item' => 'Añadir nuevo Informe de viajes',
			'add_new' => 'Añadir nuevo Informes de viajes',
			'new_item' => 'Nuevo Informe de viajes',
			'parent_item_colon' => 'Informes de viajes superior:',
			'search_items' => 'Buscar Informes de viajes',
			'not_found' => 'No se han encontrado Informes de viajes',
			'not_found_in_trash' => 'No hay Informes de viajes en la papelera',
			'archives' => 'Archivo de Informes de viajes',
			'attributes' => 'Atributos de Informes de viajes',
			'insert_into_item' => 'Insertar en Informes de viajes',
			'uploaded_to_this_item' => 'Subido a este Informes de viajes',
			'filter_items_list' => 'Filtrar lista de Informes de viajes',
			'filter_by_date' => 'Filtrar Informes de viajes por fecha',
			'items_list_navigation' => 'Navegación por la lista de Informes de viajes',
			'items_list' => 'Lista de Informes de viajes',
			'item_published' => 'Informes de viajes publicado.',
			'item_published_privately' => 'Informes de viajes publicado de forma privada.',
			'item_reverted_to_draft' => 'Informes de viajes devuelto a borrador.',
			'item_scheduled' => 'Informes de viajes programados.',
			'item_updated' => 'Informes de viajes actualizado.',
			'item_link' => 'Enlace a Informes de viajes',
			'item_link_description' => 'Un enlace a un Informes de viajes.',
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



function agregar_metabox_viajes()
{
	add_meta_box(
		'grupo_viajes', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_viajes', // Función de callback
		'viaje', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_viajes');

function mostrar_metabox_viajes($post)
{
	$viajes_documentos = get_post_meta($post->ID, '_documentos_viajes', true);

?>

	<ul id="form-documentos">
		<?php if ($viajes_documentos): ?>
			<?php foreach ($viajes_documentos as $documento): ?>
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

						<input type="text" name="documentos_viajes[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_viajes[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_viajes[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_viajes[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_viajes[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_viajes[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_viajes[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_viajes[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_viajes($post_id)
{
	if (array_key_exists('documentos_viajes', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_viajes'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_viajes', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_viajes');
	}
}
add_action('save_post', 'guardar_documentos_viajes');
