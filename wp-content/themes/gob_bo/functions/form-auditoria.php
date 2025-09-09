<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_672cd9d4138f3',
		'title' => 'Auditoria',
		'fields' => array(

			array(
				'key' => 'field_672ce03b5e0c0',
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
				'key' => 'field_672ce0445e0c1',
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
			array(
				'key' => 'field_672ce05c5e0c2',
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
					'interna' => 'Interna',
					'externa' => 'Externa
                    ',
				),
				'default_value' => '',
				'return_format' => 'array',

			),

		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'auditoria',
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
	register_post_type('auditoria', array(
		'labels' => array(
			'name' => 'Auditorias',
			'singular_name' => 'Auditoria',
			'menu_name' => 'Audotorias',
			'all_items' => 'Todos Audotorias',
			'edit_item' => 'Editar Auditoria',
			'view_item' => 'Ver Auditoria',
			'view_items' => 'Ver Audotorias',
			'add_new_item' => 'Añadir nuevo Auditoria',
			'add_new' => 'Añadir nuevo Auditoria',
			'new_item' => 'Nuevo Auditoria',
			'parent_item_colon' => 'Auditoria superior:',
			'search_items' => 'Buscar Audotorias',
			'not_found' => 'No se han encontrado audotorias',
			'not_found_in_trash' => 'No hay audotorias en la papelera',
			'archives' => 'Archivo de Auditoria',
			'attributes' => 'Atributos de Auditoria',
			'insert_into_item' => 'Insertar en auditoria',
			'uploaded_to_this_item' => 'Subido a este auditoria',
			'filter_items_list' => 'Filtrar lista de audotorias',
			'filter_by_date' => 'Filtrar audotorias por fecha',
			'items_list_navigation' => 'Navegación por la lista de Audotorias',
			'items_list' => 'Lista de Audotorias',
			'item_published' => 'Auditoria publicado.',
			'item_published_privately' => 'Auditoria publicado de forma privada.',
			'item_reverted_to_draft' => 'Auditoria devuelto a borrador.',
			'item_scheduled' => 'Auditoria programados.',
			'item_updated' => 'Auditoria actualizado.',
			'item_link' => 'Enlace a Auditoria',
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

function agregar_metabox_auditoria()
{
	add_meta_box(
		'grupo_auditoria', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_auditoria', // Función de callback
		'auditoria', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_auditoria');

function mostrar_metabox_auditoria($post)
{
	$auditoria_documentos = get_post_meta($post->ID, '_documentos_auditoria', true);

?>

	<ul id="form-documentos">
		<?php if ($auditoria_documentos): ?>
			<?php foreach ($auditoria_documentos as $documento): ?>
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

						<input type="text" name="documentos_auditoria[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_auditoria[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_auditoria[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_auditoria[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_auditoria[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_auditoria[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_auditoria[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_auditoria[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_auditoria($post_id)
{
	if (array_key_exists('documentos_auditoria', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_auditoria'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_auditoria', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_auditoria');
	}
}
add_action('save_post', 'guardar_documentos_auditoria');
