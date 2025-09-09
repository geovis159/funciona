<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://www.agetic.gob.bo
 * @since      1.0.0
 *
 * @package    Staffer
 * @subpackage Staffer/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Staffer
 * @subpackage Staffer/admin
 * @author     Armando Alvarez <falvarez@agetic.gob.bo>
 */
class Staffer_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Adds the staff profile meta box
	 *
	 * @since    1.0.0
	 */
	public function add_meta_boxes() {

		add_meta_box('staffer_meta',
			__('Detalles del Perfil', 'staffer'),
			array( $this, 'staffer_meta_callback' ),
			'staff',
			'normal',
			'high'
		);

	}

	/**
	 * Callback to generate meta box markup
	 *
	 * @since    1.0.0
	 */

	public function staffer_meta_callback( $post ) {

		$staffer = new Staffer();
		$options = $staffer->get_options();

		wp_nonce_field( 'staffer_meta', 'staffer_meta_nonce' );

		$keys = array(
			'staffer_staff_title',
      'staffer_staff_head',
      'staffer_staff_inactive',
			'staffer_staff_fb',
			'staffer_staff_gplus',
			'staffer_staff_twitter',
			'staffer_staff_linkedin',
			'staffer_staff_youtube',
			'staffer_staff_instagram',
			'staffer_staff_github',
			'staffer_staff_website',
			'staffer_staff_email',
			'staffer_staff_phone',
		);

		$field_values = array();

		foreach( $keys as $k ) {
			$v = get_post_meta( $post->ID, $k, true );
			$field_values[$k] = $v;
		}

		$main_page_id = $options['main_page_id'];

		echo '<p><label for="staffer_id">
						<strong>' . __('Perfil ID', 'staffer' ) . '</strong>
						<input style="cursor: not-allowed;" type="text" id="staffer_id" name="staffer_id" class="widefat" value="' . $post->ID . '" disabled>
					</label></p>';

		if( $main_page_id ) {
			$main_page = get_post( $main_page_id );
			if( $main_page ) {

			$url = get_permalink($main_page_id) . '?' . ($options['referer'] === 'staffer_id' ?  $post->ID : $post->post_name);

			echo '<p><label for="staffer_slug">
							<strong>' . __('Perfil URL', 'staffer' ) . '</strong><br>
							<a href="' . $url . '" target="_blank">' . $url . '</a>
						</label></p>';
			}
		}

		echo '<p><label for="staffer_slug">
						<strong>' . __('Perfil Permalink Slug</strong> (<em>auto-generated if left blank</em>)', 'staffer' ) . '</strong>
						<input type="text" id="staffer_slug" name="staffer_slug" class="widefat" value="' . $post->post_name . '">
					</label></p>';

		echo '<p><label for="staffer_staff_title">
						<strong>' . __('Cargo', 'staffer' ) . '</strong>
						<input type="text" id="staffer_staff_title" name="staffer_staff_title" class="widefat" value="' . $field_values['staffer_staff_title'] . '">
					</label></p>';

    echo '<p><label for="staffer_staff_head">
            <strong>' . __('Responsable', 'staffer' ) . '</strong>
            <input type="checkbox" id="staffer_staff_head" name="staffer_staff_head" class="widefat" value="1" '.($field_values['staffer_staff_head'] == 1 ? 'checked' : '' ).'>
          </label></p>';
    echo '<p><label for="staffer_staff_status">
            <strong>' . __('Inactivo', 'staffer' ) . '</strong>
            <input type="checkbox" id="staffer_staff_inactive" name="staffer_staff_inactive" class="widefat" value="1" '.($field_values['staffer_staff_inactive'] == 1 ? 'checked' : '' ).'>
          </label></p>';
    echo '<p><label for="staffer_staff_email">
            <strong>' . __('Email', 'staffer' ) . '</strong>
            <input type="email" id="staffer_staff_email" name="staffer_staff_email" class="widefat" value="' . $field_values['staffer_staff_email'] . '">
          </label></p>';

    echo '<p><label for="staffer_staff_phone">
            <strong>' . __('Número de Teléfono', 'staffer' ) . '</strong>
            <input type="tel" id="staffer_staff_phone" name="staffer_staff_phone" class="widefat" value="' . $field_values['staffer_staff_phone'] . '">
          </label></p>';

		echo '<p><label for="staffer_staff_fb">
						<strong>' . __('Facebook', 'staffer' ) . '</strong>
						<input type="url" id="staffer_staff_fb" name="staffer_staff_fb" class="widefat" value="' . $field_values['staffer_staff_fb'] . '">
					</label></p>';

		echo '<p><label for="staffer_staff_gplus">
						<strong>' . __('Google+', 'staffer' ) . '</strong>
						<input type="url" id="staffer_staff_gplus" name="staffer_staff_gplus" class="widefat" value="' . $field_values['staffer_staff_gplus'] . '">
					</label></p>';

		echo '<p><label for="staffer_staff_twitter">
						<strong>' . __('Twitter', 'staffer' ) . '</strong>
						<input type="url" id="staffer_staff_twitter" name="staffer_staff_twitter" class="widefat" value="' . $field_values['staffer_staff_twitter'] . '">
					</label></p>';

		echo '<p><label for="staffer_staff_linkedin">
						<strong>' . __('LinkedIn', 'staffer' ) . '</strong>
						<input type="url" id="staffer_staff_linkedin" name="staffer_staff_linkedin" class="widefat" value="' . $field_values['staffer_staff_linkedin'] . '">
					</label></p>';

		echo '<p><label for="staffer_staff_instagram">
						<strong>' . __('Instagram', 'staffer' ) . '</strong>
						<input type="url" id="staffer_staff_instagram" name="staffer_staff_instagram" class="widefat" value="' . $field_values['staffer_staff_instagram'] . '">
					</label></p>';

		echo '<p><label for="staffer_staff_youtube">
						<strong>' . __('YouTube', 'staffer' ) . '</strong>
						<input type="url" id="staffer_staff_youtube" name="staffer_staff_youtube" class="widefat" value="' . $field_values['staffer_staff_youtube'] . '">
					</label></p>';

		echo '<p><label for="staffer_staff_github">
						<strong>' . __('Github', 'staffer' ) . '</strong>
						<input type="url" id="staffer_staff_github" name="staffer_staff_github" class="widefat" value="' . $field_values['staffer_staff_github'] . '">
					</label></p>';

		echo '<p><label for="staffer_staff_website">
						<strong>' . __('Website', 'staffer' ) . '</strong>
						<input type="url" id="staffer_staff_website" name="staffer_staff_website" class="widefat" value="' . $field_values['staffer_staff_website'] . '">
					</label></p>';

	}

	/**
	 * Saves the staff profile meta
	 *
	 * @since    1.0.0
	 */

	public function save_staffer_meta( $post_id ) {

		if ( ! isset( $_POST['staffer_meta_nonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( $_POST['staffer_meta_nonce'], 'staffer_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( isset( $_POST['post_type'] ) && 'staff' == $_POST['post_type'] ) {
			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				return;
			}
		}

		$data = array(
			'staffer_staff_title' => esc_attr( $_POST['staffer_staff_title'] ),
      'staffer_staff_head'=> esc_attr( $_POST['staffer_staff_head'] ),
      'staffer_staff_inactive'=> esc_attr( $_POST['staffer_staff_inactive'] ),
      'staffer_staff_inactive_date'=>esc_attr( $_POST['staffer_staff_inactive'] ) == '1' ?  date('d/m/Y') : '',
			'staffer_staff_fb' => esc_url( $_POST['staffer_staff_fb'] ),
			'staffer_staff_gplus' => esc_url( $_POST['staffer_staff_gplus'] ),
			'staffer_staff_twitter' => esc_url( $_POST['staffer_staff_twitter'] ),
			'staffer_staff_linkedin' => esc_url( $_POST['staffer_staff_linkedin'] ),
			'staffer_staff_website' => esc_url( $_POST['staffer_staff_website'] ),
			'staffer_staff_instagram' => esc_url( $_POST['staffer_staff_instagram'] ),
			'staffer_staff_youtube' => esc_url( $_POST['staffer_staff_youtube'] ),
			'staffer_staff_github' => esc_url( $_POST['staffer_staff_github'] ),
			'staffer_staff_email' => esc_attr( $_POST['staffer_staff_email'] ),
			'staffer_staff_phone' => esc_attr( $_POST['staffer_staff_phone'] ),
		);

		foreach( $data as $k => $v ) {
			update_post_meta( $post_id, $k, $v );
		}


		/**
		 * @since  2.1.0 Saves staff slug, removes action to avoid infinite loop
		 */

		$slug = sanitize_title_with_dashes( $_POST['staffer_slug'] );

		$r = array(
			'ID' => $post_id,
			'post_name' => $slug,
		);

		// Temporarily remove the action to avoid an infinite loop
		remove_action('save_post_staff', array($this, 'save_staffer_meta' ) );
		wp_update_post( $r );
		add_action('save_post_staff', array($this, 'save_staffer_meta' ) );

	}

	/**
	 * Adds an admin menu link to the main staff page
	 *
	 * @since    1.0.0
	 */

	public function staffer_admin_menu() {

		$staffer = new Staffer();
		$options = $staffer->get_options();

		if( !$options['manual_mode'] ) {
			global $submenu;
			$permalink = get_the_permalink( $options['main_page_id'] );
			$submenu['edit.php?post_type=staff'][] = array(
				__('Ver Página', 'staffer'),
				'edit_posts',
				$permalink
			);
		}

	}

	/**
	 * Registers the setting
	 *
	 * @since    1.0.0
	 */

	public function register_settings() {
		register_setting( 'staffer_options', 'staffer', array( $this, 'staffer_validate_options' ) );
	}

	/**
	 * Adds the options page
	 *
	 * @since    1.0.0
	 */

	public function staffer_options_page() {
		add_options_page('Personal', 'Personal', 'manage_options', 'staffer', array( $this, 'staffer_output_options' ) );
	}

	/**
	 * Outputs the options content
	 *
	 * @since    1.0.0
	 */

	public function staffer_output_options() {
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/scripts.js', array( 'wp-color-picker' ), $this->version, true );
		$staffer = new Staffer();
		$options = $staffer->get_options();
			?>
			<div class="wrap">
				<h2><?php _e ('Personal - Configuración', 'staffer'); ?></h2>
				<form method="post" action="options.php">
					<?php settings_fields('staffer_options'); ?>
					<?php //$stafferoptions = get_option('staffer'); ?>
					<table class="form-table">

						<tr valign="top"><th scope="row"><?php _e('Page ID', 'staffer'); ?></th>
						<td>
              <input name="staffer[main_page_id]" type="text" value="<?php echo $options['main_page_id']; ?>" readonly/>
						</td>
						</tr>
            <tr valign="top"><th scope="row"><?php _e('Fondo', 'staffer'); ?></th>
            <td>
              <input class="cpa-color-picker" name="staffer[bgcolor]" type="text" value="<?php echo $options['bgcolor']; ?>"/>
            </td>
            </tr>
            <tr valign="top"><th scope="row"><?php _e('Fondo Activo', 'staffer'); ?></th>
            <td>
              <input class="cpa-color-picker" name="staffer[bgcolor_active]" type="text" value="<?php echo $options['bgcolor_active']; ?>"/>
            </td>
            </tr>
            <tr valign="top"><th scope="row"><?php _e('Color Texto', 'staffer'); ?></th>
            <td>
              <input class="cpa-color-picker" name="staffer[textcolor]" type="text" value="<?php echo $options['textcolor']; ?>"/>
            </td>
            </tr>
						<tr valign="top">
							<th scope="row">
								<?php _e ('Layout', 'staffer'); ?>
							</th>
							<td>
								<?php
									$select_opts = array('Grilla' => 'grid', 'Lista' => 'list' );
									echo '<select id="" name="staffer[gridlayout]">';
									foreach( $select_opts as $k => $v ) {
										$selected = $options['layout'] == $v ? 'selected' : '';
										echo '<option value="' . $v . '"' . $selected . '>' . $k . '</option>';
									}
									echo '</select>';
								?>
							</td>
						</tr>
            <tr valign="top">
              <th scope="row">
                <?php _e ('Referencia', 'staffer'); ?>
              </th>
              <td>
                <?php
                  $select_opts_referer = array('Perfil ID' => 'staffer_id', 'Slug' => 'slug' );
                  echo '<select id="" name="staffer[referer]">';
                  foreach( $select_opts_referer as $k => $v ) {
                    $selected = $options['referer'] == $v ? 'selected' : '';
                    echo '<option value="' . $v . '"' . $selected . '>' . $k . '</option>';
                  }
                  echo '</select>';
                ?>
              </td>
            </tr>
            <tr valign="top"><th scope="row"><?php _e('Texto Inactivación', 'staffer'); ?></th>
            <td>
              <textarea name="staffer[inactive_text]" style="width: 100%;"><?php echo $options['inactive_text']; ?></textarea>
            </td>
            </tr>
					<?php
            /**
						<tr valign="top"><th scope="row"><?php _e ('Manual Mode', 'staffer'); ?></th>
						<td><input name="staffer[manual_mode]" type="checkbox" value="1" <?php checked(true, $options['manual_mode']); ?> />
							<p class="description"><?php _e('Check to disable the main Staffer archive page. Useful if you want to solely use shortcodes to display lists of staff members. For more information on shortcodes, please read the <a href="https://wordpress.org/plugins/staffer/">Staffer documentation</a>.', 'staffer'); ?></p>
						</td>
						</tr>
						**/ ?>
					</table>
					<p class="submit">
					<input type="submit" class="button-primary" value="<?php _e('Guardar Configuración', 'staffer') ?>" />
					</p>
				</form>
			</div>
		<?php
	}

	/**
	 * Validates the Staffer options data
	 *
	 * @since    1.0.0
	 */

	public function staffer_validate_options( $input ) {

		$staffer = new Staffer();
		$options = $staffer->get_options();

		// Preserve this deprecated value for now
		if( '' != $options['custom_css'] ) {
			$input['customcss'] = $options['custom_css'];
		}

		if( $input['gridlayout'] == 'list' ) {
			$input['gridlayout'] = '';
		} else {
			$input['gridlayout'] = true;
		}

		if( !isset( $input['manual_mode'] ) ) {
			$input['manual_mode'] = '';
		}

		return $input;

	}

}
