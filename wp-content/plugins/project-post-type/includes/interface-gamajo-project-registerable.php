<?php
/**
 * Gamajoproject Registerable Interface
 *
 * @package   Gamajoproject_Registerable
 * @author    Gary Jones
 * @link      http://gamajoproject.com/registerable
 * @copyright 2013 Gary Jones
 * @license   GPL-2.0+
 * @version   1.0.0
 */

/**
 * Handle registration for something like a post type or taxonomy.
 *
 * @package Gamajoproject_Registerable
 * @author  Gary Jones
 */
interface Gamajoproject_Registerable {
	public function register();
	public function unregister();
	public function set_args( $args = null );
	public function get_args();
}
