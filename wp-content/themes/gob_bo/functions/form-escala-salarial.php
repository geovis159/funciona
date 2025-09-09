<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_es_672cd9d4138f3',
		'title' => 'Escala salarial',
		'fields' => array(

			array(
				'key' => 'field_es_672ce0445e0c1',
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
				'key' => 'field_es_672ce03b5e0c0',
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
				'key' => 'field_es_672ce0445e0d1',
				'label' => 'Fecha de aprobación',
				'name' => 'fecha_aprobacion',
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
					'value' => 'escala_salarial',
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
	register_post_type('escala_salarial', array(
		'labels' => array(
			'name' => 'Escala salarial',
			'singular_name' => 'Escala salarial',
			'menu_name' => 'Escalas Salariales',
			'all_items' => 'Todas Escalas Salariales',
			'edit_item' => 'Editar Escala salarial',
			'view_item' => 'Ver Escala salarial',
			'view_items' => 'Ver Escalas Salariales',
			'add_new_item' => 'Añadir nuevo Escala salarial',
			'add_new' => 'Añadir nuevo Escala salarial',
			'new_item' => 'Nuevo Escala salarial',
			'parent_item_colon' => 'Escala salarial superior:',
			'search_items' => 'Buscar Escalas Salariales',
			'not_found' => 'No se han encontrado Escalas Salariales',
			'not_found_in_trash' => 'No hay Escalas Salariales en la papelera',
			'archives' => 'Archivo de Escala salarial',
			'attributes' => 'Atributos de Escala salarial',
			'insert_into_item' => 'Insertar en Escala salarial',
			'uploaded_to_this_item' => 'Subido a este Escala salarial',
			'filter_items_list' => 'Filtrar lista de Escalas Salariales',
			'filter_by_date' => 'Filtrar Escalas Salariales por fecha',
			'items_list_navigation' => 'Navegación por la lista de Escalas Salariales',
			'items_list' => 'Lista de Escalas Salariales',
			'item_published' => 'Escala salarial publicado.',
			'item_published_privately' => 'Escala salarial publicado de forma privada.',
			'item_reverted_to_draft' => 'Escala salarial devuelto a borrador.',
			'item_scheduled' => 'Escala salarial programados.',
			'item_updated' => 'Escala salarial actualizado.',
			'item_link' => 'Enlace a Escala salarial',
			'item_link_description' => 'Un enlace a un Escala salarial.',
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



function agregar_metabox_escala_salarial()
{
	add_meta_box(
		'grupo_escala_salarial', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_escala_salarial', // Función de callback
		'escala_salarial', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_escala_salarial');

function mostrar_metabox_escala_salarial($post)
{
	$escala_salarial_documentos = get_post_meta($post->ID, '_documentos_escala_salarial', true);

?>

	<ul id="form-documentos">
		<?php if ($escala_salarial_documentos): ?>
			<?php foreach ($escala_salarial_documentos as $documento): ?>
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

						<input type="text" name="documentos_escala_salarial[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_escala_salarial[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_escala_salarial[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_escala_salarial[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_escala_salarial[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_escala_salarial[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_escala_salarial[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_escala_salarial[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_escala_salarial($post_id)
{
	if (array_key_exists('documentos_escala_salarial', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_escala_salarial'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_escala_salarial', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_escala_salarial');
	}
}
add_action('save_post', 'guardar_documentos_escala_salarial');
