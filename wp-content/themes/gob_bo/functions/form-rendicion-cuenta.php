<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_rendicionc_672cd9d4138f3',
		'title' => 'Rendición pública de cuentas',
		'fields' => array(

			array(
				'key' => 'field_rend_cuen_672ce03b5e0c0',
				'label' => 'Año',
				'name' => 'anio',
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
				'key' => 'field_rend_cuen_672ce05c5e0c2',
				'label' => 'Tipo',
				'name' => 'tipo',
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
					'Inicial' => 'Inicial',
					'Final' => 'Final
                    ',
				),
				'default_value' => '',
			),
			array(
				'key' => 'field_rend_cuen_672ce0445e0c1',
				'label' => 'Descripción',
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


		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'rendicion_cuenta',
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
	register_post_type('rendicion_cuenta', array(
		'labels' => array(
			'name' => 'Rendición pública de cuentas',
			'singular_name' => 'Rendición pública',
			'menu_name' => 'Rendición pública de cuentas',
			'all_items' => 'Todos Rendición pública de cuentas',
			'edit_item' => 'Editar Rendición pública',
			'view_item' => 'Ver Rendición pública',
			'view_items' => 'Ver Rendición pública de cuentas',
			'add_new_item' => 'Añadir nuevo Rendición pública',
			'add_new' => 'Añadir nuevo Rendición pública',
			'new_item' => 'Nuevo Rendición pública',
			'parent_item_colon' => 'Rendición pública superior:',
			'search_items' => 'Buscar Rendición pública de cuentas',
			'not_found' => 'No se han encontrado audotorias',
			'not_found_in_trash' => 'No hay audotorias en la papelera',
			'archives' => 'Archivo de Rendición pública',
			'attributes' => 'Atributos de Rendición pública',
			'insert_into_item' => 'Insertar en rendicion_cuenta',
			'uploaded_to_this_item' => 'Subido a este rendicion_cuenta',
			'filter_items_list' => 'Filtrar lista de audotorias',
			'filter_by_date' => 'Filtrar audotorias por fecha',
			'items_list_navigation' => 'Navegación por la lista de Rendición pública de cuentas',
			'items_list' => 'Lista de Rendición pública de cuentas',
			'item_published' => 'Rendición pública publicado.',
			'item_published_privately' => 'Rendición pública publicado de forma privada.',
			'item_reverted_to_draft' => 'Rendición pública devuelto a borrador.',
			'item_scheduled' => 'Rendición pública programados.',
			'item_updated' => 'Rendición pública actualizado.',
			'item_link' => 'Enlace a Rendición pública',
			'item_link_description' => 'Un enlace a un rendicion_cuenta.',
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

function agregar_metabox_rendicion_cuenta()
{
	add_meta_box(
		'grupo_rendicion_cuenta', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_rendicion_cuenta', // Función de callback
		'rendicion_cuenta', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_rendicion_cuenta');

function mostrar_metabox_rendicion_cuenta($post)
{
	$rendicion_cuenta_documentos = get_post_meta($post->ID, '_documentos_rendicion_cuenta', true);

?>

	<ul id="form-documentos">
		<?php if ($rendicion_cuenta_documentos): ?>
			<?php foreach ($rendicion_cuenta_documentos as $documento): ?>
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

						<input type="text" name="documentos_rendicion_cuenta[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_rendicion_cuenta[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_rendicion_cuenta[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_rendicion_cuenta[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_rendicion_cuenta[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_rendicion_cuenta[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_rendicion_cuenta[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_rendicion_cuenta[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_rendicion_cuenta($post_id)
{
	if (array_key_exists('documentos_rendicion_cuenta', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_rendicion_cuenta'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_rendicion_cuenta', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_rendicion_cuenta');
	}
}
add_action('save_post', 'guardar_documentos_rendicion_cuenta');
