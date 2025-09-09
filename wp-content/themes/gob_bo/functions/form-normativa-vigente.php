<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_67379ae8b95ec',
		'title' => 'Reglamentos Vigentes',
		'fields' => array(

			array(
				'key' => 'field_67379b0b805fe',
				'label' => 'Tipo Documento',
				'name' => 'tipo',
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
				'key' => 'field_67379b1c805ff',
				'label' => 'Titulo',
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
				'key' => 'field_67379b3880600',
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
				'key' => 'field_67379b4780601',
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
					'value' => 'normativa-inter',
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
	register_post_type('normativa-inter', array(
		'labels' => array(
			'name' => 'Reglamentos Vigentes',
			'singular_name' => 'Reglamentos Vigentes',
			'menu_name' => 'Reglamento vigente',
			'all_items' => 'Todos Reglamento vigente',
			'edit_item' => 'Editar Reglamentos Vigentes',
			'view_item' => 'Ver Reglamentos Vigentes',
			'view_items' => 'Ver Reglamento vigente',
			'add_new_item' => 'Añadir nuevo Reglamento vigente',
			'add_new' => 'Añadir nuevo Reglamento vigente',
			'new_item' => 'Nuevo Reglamento vigente',
			'parent_item_colon' => 'Reglamento vigente superior:',
			'search_items' => 'Buscar Reglamento vigente',
			'not_found' => 'No se han encontrado Reglamento vigente',
			'not_found_in_trash' => 'No hay Reglamento vigente en la papelera',
			'archives' => 'Archivo de Reglamentos Vigentes',
			'attributes' => 'Atributos de Reglamentos Vigentes',
			'insert_into_item' => 'Insertar en Reglamentos Vigentes',
			'uploaded_to_this_item' => 'Subido a este Reglamentos Vigentes',
			'filter_items_list' => 'Filtrar lista de Reglamento vigente',
			'filter_by_date' => 'Filtrar Reglamento vigente por fecha',
			'items_list_navigation' => 'Navegación por la lista de Reglamento vigente',
			'items_list' => 'Lista de Reglamento vigente',
			'item_published' => 'Reglamentos Vigentes publicado.',
			'item_published_privately' => 'Reglamentos Vigentes publicado de forma privada.',
			'item_reverted_to_draft' => 'Reglamentos Vigentes devuelto a borrador.',
			'item_scheduled' => 'Reglamentos Vigentes programados.',
			'item_updated' => 'Reglamentos Vigentes actualizado.',
			'item_link' => 'Enlace a Reglamentos Vigentes',
			'item_link_description' => 'Un enlace a un Reglamentos Vigentes.',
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

	register_taxonomy('tipo_de_normativa_interna', 'normativa-inter', [
		'label'        => 'Tipo de Reglamentos Vigentes',
		'public'       => true,
		'hierarchical' => true, // True si quieres que se comporte como categorías
		'rewrite'      => ['slug' => 'normativa-interna']
	]);
});


function agregar_metabox_normativa_interna()
{
	add_meta_box(
		'grupo_normativa_interna', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_normativa_interna', // Función de callback
		'normativa-inter', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_normativa_interna');

function mostrar_metabox_normativa_interna($post)
{
	$normativa_interna_documentos = get_post_meta($post->ID, '_documentos_normativa_interna', true);

?>

	<ul id="form-documentos">
		<?php if ($normativa_interna_documentos): ?>
			<?php foreach ($normativa_interna_documentos as $documento): ?>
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

						<input type="text" name="documentos_normativa_interna[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_normativa_interna[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_normativa_interna[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_normativa_interna[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_normativa_interna[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_normativa_interna[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_normativa_interna[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_normativa_interna[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_normativa_interna($post_id)
{
	if (array_key_exists('documentos_normativa_interna', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_normativa_interna'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_normativa_interna', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_normativa_interna');
	}
}
add_action('save_post', 'guardar_documentos_normativa_interna');
