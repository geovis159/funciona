<?php
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_poa_672cd9d4138f3',
		'title' => 'Plan operativo anual',
		'fields' => array(

			array(
				'key' => 'field_poa_672ce0445e0c1',
				'label' => 'Descripción',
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
				'key' => 'field_poa_672ce03b5e0c0',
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

			// array(
			// 	'key' => 'field_poa_672ce03b5e111',
			// 	'label' => 'Unidad Organizacional',
			// 	'name' => 'unidad',
			// 	'aria-label' => '',
			// 	'type' => 'text',
			// 	'instructions' => 'Solo para Poa de tipo Unidad Organizacional',
			// 	'required' => 0,
			// 	'conditional_logic' => 0,
			// 	'wrapper' => array(
			// 		'width' => '',
			// 		'class' => '',
			// 		'id' => '',
			// 	),
			// 	'default_value' => '',
			// 	'maxlength' => '',
			// 	'allow_in_bindings' => 0,
			// 	'placeholder' => '',
			// 	'prepend' => '',
			// 	'append' => '',
			// ),



		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'poa',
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
	register_post_type('poa', array(
		'labels' => array(
			'name' => 'Plan operativo Anual',
			'singular_name' => 'Plan operativo Anual',
			'menu_name' => 'Poas individuales',
			'all_items' => 'Todas Poas individuales',
			'edit_item' => 'Editar Plan operativo Anual',
			'view_item' => 'Ver Plan operativo Anual',
			'view_items' => 'Ver Poas individuales',
			'add_new_item' => 'Añadir nuevo Plan operativo Anual',
			'add_new' => 'Añadir nuevo Plan operativo Anual',
			'new_item' => 'Nuevo Plan operativo Anual',
			'parent_item_colon' => 'Plan operativo Anual superior:',
			'search_items' => 'Buscar Poas individuales',
			'not_found' => 'No se han encontrado Poas individuales',
			'not_found_in_trash' => 'No hay Poas individuales en la papelera',
			'archives' => 'Archivo de Plan operativo Anual',
			'attributes' => 'Atributos de Plan operativo Anual',
			'insert_into_item' => 'Insertar en Plan operativo Anual',
			'uploaded_to_this_item' => 'Subido a este Plan operativo Anual',
			'filter_items_list' => 'Filtrar lista de Poas individuales',
			'filter_by_date' => 'Filtrar Poas individuales por fecha',
			'items_list_navigation' => 'Navegación por la lista de Poas individuales',
			'items_list' => 'Lista de Poas individuales',
			'item_published' => 'Plan operativo Anual publicado.',
			'item_published_privately' => 'Plan operativo Anual publicado de forma privada.',
			'item_reverted_to_draft' => 'Plan operativo Anual devuelto a borrador.',
			'item_scheduled' => 'Plan operativo Anual programados.',
			'item_updated' => 'Plan operativo Anual actualizado.',
			'item_link' => 'Enlace a Plan operativo Anual',
			'item_link_description' => 'Un enlace a un Plan operativo Anual.',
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


// function poas_taxonomia_personalizada()
// {
// 	$labels = array(
// 		'name'              => _x('POAs', 'taxonomy general name'),
// 		'singular_name'     => _x('POA', 'taxonomy singular name'),
// 		'search_items'      => __('Buscar tipos de POAs'),
// 		'all_items'         => __('Tipos de POAs'),
// 		'parent_item'       => __('POA tipo Padre'),
// 		'parent_item_colon' => __('POA tipo Padre:'),
// 		'edit_item'         => __('Editar tipo de POA'),
// 		'update_item'       => __('Actualizar POA'),
// 		'add_new_item'      => __('Añadir Nuevo tipo de POA'),
// 		'new_item_name'     => __('Nuevo Nombre de tipo de POA'),
// 		'menu_name'         => __('POAs'),
// 	);

// 	$args = array(
// 		'hierarchical'      => true,
// 		'labels'            => $labels,
// 		'show_ui'           => true,
// 		'show_admin_column' => true,
// 		'query_var'         => true,
// 		'rewrite'           => array('slug' => 'tipo_poa'),
// 	);

// 	register_taxonomy('tipo_poa', array('poa'), $args);
// }
// add_action('init', 'poas_taxonomia_personalizada');




function agregar_metabox_poa()
{
	add_meta_box(
		'grupo_poa', // ID del metabox
		'Agregar documentos', // Título
		'mostrar_metabox_poa', // Función de callback
		'poa', // Tipo de contenido personalizado
		'normal', // Contexto
		'low' // Prioridad
	);
}
add_action('add_meta_boxes', 'agregar_metabox_poa');

function mostrar_metabox_poa($post)
{
	$poa_documentos = get_post_meta($post->ID, '_documentos_poa', true);

?>

	<ul id="form-documentos">
		<?php if ($poa_documentos): ?>
			<?php foreach ($poa_documentos as $documento): ?>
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

						<input type="text" name="documentos_poa[<?php echo esc_attr($documento['id']); ?>][descripcion]" value="<?php echo $documento['descripcion']; ?>">
						<button class="btn-eliminar button">&times;</button>
						<input type="hidden" name="documentos_poa[<?php echo esc_attr($documento['id']); ?>][nombre]" value="<?php echo esc_url($documento['nombre']); ?>">
						<input type="hidden" name="documentos_poa[<?php echo esc_attr($documento['id']); ?>][url]" value="<?php echo esc_url($documento['url']); ?>">
						<input type="hidden" name="documentos_poa[<?php echo esc_attr($documento['id']); ?>][tipo]" value="<?php echo esc_url($documento['tipo']); ?>">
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
							'<input  type="text" name="documentos_poa[' + documento.id + '][descripcion]" placeholder="Descripción...">' +
							'<button class="btn-eliminar button">&times;</button>' +
							'<input type="hidden" name="documentos_poa[' + documento.id + '][nombre]" value="' + documento.name + '">' +
							'<input type="hidden" name="documentos_poa[' + documento.id + '][url]" value="' + documento.url + '">' +
							'<input type="hidden" name="documentos_poa[' + documento.id + '][tipo]" value="pdf">' +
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

function guardar_documentos_poa($post_id)
{
	if (array_key_exists('documentos_poa', $_POST)) {
		$documento = [];
		foreach ($_POST['documentos_poa'] as $id => $imagen) {
			$documento[] = [
				'id'          => $id,
				'nombre'         => sanitize_text_field($imagen['nombre']),
				'url'         => sanitize_text_field($imagen['url']),
				'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo'           => sanitize_text_field($imagen['tipo']),
			];
		}
		update_post_meta($post_id, '_documentos_poa', $documento);
	} else {
		delete_post_meta($post_id, '_documentos_poa');
	}
}
add_action('save_post', 'guardar_documentos_poa');
