<?php

/**
 * Fired during plugin activation
 *
 * @link       https://www.agetic.gob.bo
 * @since      1.0.0
 *
 * @package    Staffer
 * @subpackage Staffer/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Staffer
 * @subpackage Staffer/includes
 * @author     Armando Alvarez <falvarez@agetic.gob.bo>
 */
class Staffer_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		flush_rewrite_rules();
		$staffer = new Staffer();

		$staffer->create_staff_page();
	}

}
