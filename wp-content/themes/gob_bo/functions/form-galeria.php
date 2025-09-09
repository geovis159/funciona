<?php
add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_672cff4b58109',
	'title' => 'Configuración galeria',
	'fields' => array(
		array(
			'key' => 'field_672cff4b1b44c',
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
			'key' => 'field_672cff6f1b44d',
			'label' => 'Fecha',
			'name' => 'fecha',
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
			'default_value' => '',
			'maxlength' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
			'prepend' => '',
			'append' => '',
		),
		array(
			'key' => 'field_672cff7a1b44e',
			'label' => 'Lugar',
			'name' => 'lugar',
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
			'key' => 'field_672cff851b44f',
			'label' => 'Vista Previa',
			'name' => 'vista_previa',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'return_format' => 'array',
			'library' => 'all',
			'min_width' => '',
			'min_height' => '',
			'min_size' => '',
			'max_width' => '',
			'max_height' => '',
			'max_size' => '',
			'mime_types' => '',
			'allow_in_bindings' => 1,
			'preview_size' => 'medium',
		),
		array(
			'key' => 'field_67508e4cc197f',
			'label' => 'Imagenes',
			'name' => 'imagenes',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'return_format' => 'array',
			'library' => 'all',
			'min_width' => '',
			'min_height' => '',
			'min_size' => '',
			'max_width' => '',
			'max_height' => '',
			'max_size' => '',
			'mime_types' => '',
			'allow_in_bindings' => 0,
			'preview_size' => 'medium',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'galeria',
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
) );
} );

add_action( 'init', function() {
	$roles = wp_get_current_user()->roles;
    $key = array_search('administrator', $roles);
	register_post_type( 'galeria', array(
	'labels' => array(
		'name' => 'Galeria Multimedia',
		'singular_name' => 'Galeria',
		'menu_name' => 'Galeria Multimedia',
		'all_items' => 'Todos Galeria Multimedia',
		'edit_item' => 'Editar galeria',
		'view_item' => 'Ver galeria',
		'view_items' => 'Ver Galeria Multimedia',
		'add_new_item' => 'Añadir nuevo galeria',
		'add_new' => 'Añadir nuevo galeria',
		'new_item' => 'Nuevo galeria',
		'parent_item_colon' => 'galeria superior:',
		'search_items' => 'Buscar Galeria Multimedia',
		'not_found' => 'No se han encontrado galeria multimedia',
		'not_found_in_trash' => 'No hay galeria multimedia en la papelera',
		'archives' => 'Archivo de galeria',
		'attributes' => 'Atributos de galeria',
		'insert_into_item' => 'Insertar en galeria',
		'uploaded_to_this_item' => 'Subido a este galeria',
		'filter_items_list' => 'Filtrar lista de galeria multimedia',
		'filter_by_date' => 'Filtrar galeria multimedia por fecha',
		'items_list_navigation' => 'Navegación por la lista de Galeria Multimedia',
		'items_list' => 'Lista de Galeria Multimedia',
		'item_published' => 'galeria publicado.',
		'item_published_privately' => 'galeria publicado de forma privada.',
		'item_reverted_to_draft' => 'galeria devuelto a borrador.',
		'item_scheduled' => 'galeria programados.',
		'item_updated' => 'galeria actualizado.',
		'item_link' => 'Enlace a galeria',
		'item_link_description' => 'Un enlace a un galeria.',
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
) );
} );



function agregar_metabox_galeria() {
    add_meta_box(
        'galeria_imagenes', // ID del metabox
        'Galería de Imágenes', // Título
        'mostrar_metabox_galeria', // Función de callback
        'galeria', // Tipo de contenido personalizado
        'normal', // Contexto
        'high' // Prioridad
    );
}
add_action('add_meta_boxes', 'agregar_metabox_galeria');

function mostrar_metabox_galeria($post) {
    $multimedias = get_post_meta($post->ID, '_galeria_imagenes', true);
	
    ?>
    <div id="galeria-contenedor">
        <?php if ($multimedias): ?>
            <?php foreach ($multimedias as $media): ?>
				<?php // var_dump($media) ?>
				<?php if($media['tipo'] !== 'video'): ?>
                <div class="galeria-item">
						<div class="imagen">
							<img src="<?php echo esc_url($media['url']); ?>" style="width: 200px; height: 200px; object-fit: cover;">
							<input type="hidden" name="galeria_imagenes[<?php echo esc_attr($media['id']); ?>][url]" value="<?php echo esc_url($media['url']); ?>">
							<input type="hidden" name="galeria_imagenes[<?php echo esc_attr($media['id']); ?>][tipo]" value="<?php echo esc_url($media['tipo']); ?>">
							<button class="borrar-imagen button">&times;</button>
						</div>
						<input style="max-width: 200px;" type="text" name="galeria_imagenes[<?php echo esc_attr($media['id']); ?>][descripcion]" value="<?php echo $media['descripcion']; ?>">
                </div>
				<?php else: ?>
					<div class="galeria-item">
						<div class="imagen">
						<video controls src="<?php echo esc_url($media['url']); ?>" autoplay   style="width: 200px; height: 200px;">
						Tu navegador no admite el elemento <code>video</code>.
						</video>
							<input type="hidden" name="galeria_imagenes[<?php echo esc_attr($media['id']); ?>][url]" value="<?php echo esc_url($media['url']); ?>">
							<input type="hidden" name="galeria_imagenes[<?php echo esc_attr($media['id']); ?>][tipo]" value="<?php echo $media['tipo']; ?>">
							<button class="borrar-imagen button">&times;</button>
						</div>
						<input style="max-width: 200px;" type="text" name="galeria_imagenes[<?php echo esc_attr($media['id']); ?>][descripcion]" value="<?php echo $media['descripcion']; ?>">
                </div>
				<?php endif;?>
            <?php endforeach; ?>
        <?php endif; ?>
		<style>
			#galeria-contenedor {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;

			}
			.imagen {
				position: relative;
			}
			.imagen .borrar-imagen {
				position: absolute;
				z-index: 100;
				right: 2px;
				top: 2px

			}

		</style>
    </div>
    <button id="agregar-imagen" class="button" style="margin-top: 10px;">Añadir Imágenes</button>
    <script>
        jQuery(document).ready(function($) {
            var frame;
            $('#agregar-imagen').on('click', function(e) {
                e.preventDefault();
                if (frame) {
                    frame.open();
                    return;
                }
                frame = wp.media({
                    title: 'Seleccionar Imágenes',
                    button: { text: 'Usar estas imágenes' },
                    multiple: true
                });
                frame.on('select', function() {
                    var medias = frame.state().get('selection').toJSON();
					console.log('OSO medias:',medias);
                    medias.forEach(function(media) {
						var html = ''
						if(media.type == 'image'){
							html = '<div  class="galeria-item">' +
										'<div class="imagen">'+
										'<img src="' + media.url + '" style="max-width: 200px; mix-width: 200px; min-height: 200px; max-height: 200px; object-fit: cover;">' +
										'<input type="hidden" name="galeria_imagenes[' + media.id + '][url]" value="' + media.url + '">' +
										'<input type="hidden" name="galeria_imagenes[' + media.id + '][tipo]" value="imagen">' +
										'<button class="borrar-imagen button">&times;</button>' +
										'</div>'+
										'<input style="max-width: 200px;" type="text" name="galeria_imagenes[' + media.id + '][descripcion]" placeholder="Descripción...">' +
										'</div>';
						}else {
							html = '<div  class="galeria-item">' +
										'<div class="imagen">'+
										'<video controls style="width: 200px; height: 200px;"  src="' + media.url + '" autoplay poster="'+media.image.src+'"> ' +
										'  Tu navegador no admite el elemento <code>video</code>.'+
										'</video>'+
										'<input type="hidden" name="galeria_imagenes[' + media.id + '][url]" value="' + media.url + '">' +
										'<input type="hidden" name="galeria_imagenes[' + media.id + '][tipo]" value="video">' +
										'<button class="borrar-imagen button">&times;</button>' +
										'</div>'+
										'<input style="max-width: 200px;" type="text" name="galeria_imagenes[' + media.id + '][descripcion]" placeholder="Descripción...">' +
										'</div>';
						}
                        $('#galeria-contenedor').append(html);
                    });
                });
                frame.open();
            });
            $(document).on('click', '.borrar-imagen', function(e) {
                e.preventDefault();
                $(this).parent().parent('.galeria-item').remove();
            });
        });
    </script>
    <?php
}

function guardar_galeria_imagenes($post_id) {
    if (array_key_exists('galeria_imagenes', $_POST)) {
        $galeria = [];
        foreach ($_POST['galeria_imagenes'] as $id => $imagen) {
            $galeria[] = [
                'id'          => $id,
                'url'         => sanitize_text_field($imagen['url']),
                'descripcion' => sanitize_text_field($imagen['descripcion']),
				'tipo' 		  => sanitize_text_field($imagen['tipo']),	
            ];
        }
        update_post_meta($post_id, '_galeria_imagenes', $galeria);
    } else {
        delete_post_meta($post_id, '_galeria_imagenes');
    }
}
add_action('save_post', 'guardar_galeria_imagenes');