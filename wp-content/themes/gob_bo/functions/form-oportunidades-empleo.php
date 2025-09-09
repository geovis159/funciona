<?php


add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_empleo_672cd9d4138f3',
		'title' => 'Oportunidades de empleo',
		'fields' => array(

			array(
				'key' => 'field_empleo_672ce0445e0c1',
				'label' => 'Tipo de contratación',
				'name' => 'tipo_contratacion',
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
				'key' => 'field_empleo_672ce05c5e0c2',
				'label' => 'Puesto',
				'name' => 'puesto',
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
				'key' => 'field_empleo_672cd9d45e0001',
				'label' => 'Cantidad',
				'name' => 'cantidad',
				'aria-label' => '',
				'type' => 'number',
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
				'key' => 'field_empleo_672ce05c5e0002',
				'label' => 'Formación académica',
				'name' => 'formacion',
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
				'key' => 'field_empleo_672ce07650003',
				'label' => 'Fecha de cierre',
				'name' => 'fecha',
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
				'key' => 'field_empleo_672ce05c5e0004',
				'label' => 'Experiencia Laboral',
				'name' => 'experiencia',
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
				'key' => 'field_empleo_672ce05c5e0005',
				'label' => 'Actividades específicas',
				'name' => 'actividades',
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
				'key' => 'field_empleo_672ce05c5e0006',
				'label' => 'Enlace SICOES',
				'name' => 'enlace',
				'aria-label' => '',
				'type' => 'link',
				'instructions' => 'Este enlace irá en la misma columna que los documentos',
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
					'value' => 'empleo',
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
	register_post_type('empleo', array(
		'labels' => array(
			'name' => 'Oportunidades de empleo',
			'singular_name' => 'oportunidades empleo',
			'menu_name' => 'Oportunidades de empleo',
			'all_items' => 'Todos Oportunidades de empleo',
			'edit_item' => 'Editar oportunidades empleo',
			'view_item' => 'Ver oportunidades empleo',
			'view_items' => 'Ver Oportunidades de empleo',
			'add_new_item' => 'Añadir nuevo oportunidades empleo',
			'add_new' => 'Añadir nuevo oportunidades empleo',
			'new_item' => 'Nuevo oportunidades empleo',
			'parent_item_colon' => 'oportunidades empleo superior:',
			'search_items' => 'Buscar Oportunidades de empleo',
			'not_found' => 'No se han encontrado audotorias',
			'not_found_in_trash' => 'No hay audotorias en la papelera',
			'archives' => 'Archivo de oportunidades empleo',
			'attributes' => 'Atributos de oportunidades empleo',
			'insert_into_item' => 'Insertar en empleo',
			'uploaded_to_this_item' => 'Subido a este empleo',
			'filter_items_list' => 'Filtrar lista de audotorias',
			'filter_by_date' => 'Filtrar audotorias por fecha',
			'items_list_navigation' => 'Navegación por la lista de Oportunidades de empleo',
			'items_list' => 'Lista de Oportunidades de empleo',
			'item_published' => 'oportunidades empleo publicado.',
			'item_published_privately' => 'oportunidades empleo publicado de forma privada.',
			'item_reverted_to_draft' => 'oportunidades empleo devuelto a borrador.',
			'item_scheduled' => 'oportunidades empleo programados.',
			'item_updated' => 'oportunidades empleo actualizado.',
			'item_link' => 'Enlace a oportunidades empleo',
			'item_link_description' => 'Un enlace a un auditoria.',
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


function agregar_metabox_empleo()
{
	add_meta_box(
		'grupo_empleo', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_empleo', // Función de callback
		'empleo', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_empleo');

function mostrar_metabox_empleo($post)
{
	$empleo_documentos = get_post_meta($post->ID, '_documentos_empleo', true);

?>

	<ul id="form-documentos">
		<?php if ($empleo_documentos): ?>
			<?php foreach ($empleo_documentos as $documento): ?>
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

						<input type="text" name="documentos_empleo[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_empleo[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_empleo[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_empleo[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_empleo[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_empleo[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_empleo[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_empleo[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_empleo($post_id)
{
	if (array_key_exists('documentos_empleo', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_empleo'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_empleo', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_empleo');
	}
}
add_action('save_post', 'guardar_documentos_empleo');
