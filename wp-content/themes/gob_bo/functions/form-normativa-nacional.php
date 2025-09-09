<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_6737613cc2ef4',
		'title' => 'Normativa Nacional',
		'fields' => array(

			array(
				'key' => 'field_67376162a18aa',
				'label' => 'Tipo documento',
				'name' => 'tipo_documento',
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
				'key' => 'field_67376178a18ab',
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
				'key' => 'field_6737618da18ac',
				'label' => 'Cite o Referencia',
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
				'key' => 'field_6737620ea18ad',
				'label' => 'Fecha de publicación',
				'name' => 'fecha_de_publicacion',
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
					'value' => 'normativa',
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
	register_post_type('normativa', array(
		'labels' => array(
			'name' => 'Normativa Nacional',
			'singular_name' => 'Normativa nacional',
			'menu_name' => 'Normativas',
			'all_items' => 'Todas las Normativas Nacional',
			'edit_item' => 'Editar Normativa nacional',
			'view_item' => 'Ver Normativa nacional',
			'view_items' => 'Ver Normativas',
			'add_new_item' => 'Añadir Normativa nacional',
			'add_new' => 'Añadir Normativa nacional',
			'new_item' => 'Nuevo Normativa nacional',
			'parent_item_colon' => 'Normativa superior:',
			'search_items' => 'Buscar Normativas',
			'not_found' => 'No se han encontrado normativas',
			'not_found_in_trash' => 'No hay normativas en la papelera',
			'archives' => 'Archivo de Normativa nacional',
			'attributes' => 'Atributos de Normativa nacional',
			'insert_into_item' => 'Insertar en normativa',
			'uploaded_to_this_item' => 'Subido a este normativa',
			'filter_items_list' => 'Filtrar lista de normativas',
			'filter_by_date' => 'Filtrar normativas por fecha',
			'items_list_navigation' => 'Navegación por la lista de Normativas',
			'items_list' => 'Lista de Normativas',
			'item_published' => 'Normativa publicado.',
			'item_published_privately' => 'Normativa publicado de forma privada.',
			'item_reverted_to_draft' => 'Normativa devuelto a borrador.',
			'item_scheduled' => 'Normativa programados.',
			'item_updated' => 'Normativa actualizado.',
			'item_link' => 'Enlace a Normativa nacional',
			'item_link_description' => 'Un enlace a un normativa.',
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

	register_taxonomy('tipo_de_normativa_externa', 'normativa', [
		'label'        => 'Tipo de Normativa Externa',
		'public'       => true,
		'hierarchical' => true, // True si quieres que se comporte como categorías
		'rewrite'      => ['slug' => 'tipo']
	]);
});





function agregar_metabox_normativa_externa()
{
	add_meta_box(
		'grupo_normativa_externa', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_normativa_externa', // Función de callback
		'normativa', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_normativa_externa');

function mostrar_metabox_normativa_externa($post)
{
	$normativa_externa_documentos = get_post_meta($post->ID, '_documentos_normativa_externa', true);

?>

	<ul id="form-documentos">
		<?php if ($normativa_externa_documentos): ?>
			<?php foreach ($normativa_externa_documentos as $documento): ?>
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

						<input type="text" name="documentos_normativa_externa[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_normativa_externa[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_normativa_externa[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_normativa_externa[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_normativa_externa[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_normativa_externa[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_normativa_externa[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_normativa_externa[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_normativa_externa($post_id)
{
	if (array_key_exists('documentos_normativa_externa', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_normativa_externa'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_normativa_externa', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_normativa_externa');
	}
}
add_action('save_post', 'guardar_documentos_normativa_externa');
