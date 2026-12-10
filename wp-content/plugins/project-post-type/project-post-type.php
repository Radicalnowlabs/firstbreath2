<?php
/**
 * Project Post Type
 *
 * @package   Project_Post_Type
 * @author    Devin Price
 * @license   GPL-2.0+
 * @link      http://wptheming.com/project-post-type/
 * @copyright 2011 Devin Price, Gary Jones
 *
 * @wordpress-plugin
 * Plugin Name: Project Post Type
 * Plugin URI:  http://wptheming.com/project-post-type/
 * Description: Enables a project post type and taxonomies.
 * Version:     0.9.1
 * Author:      Devin Price
 * Author URI:  http://www.wptheming.com/
 * Text Domain: projectposttype
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Required files for registering the post type and taxonomies.
require plugin_dir_path( __FILE__ ) . 'includes/class-project-post-type.php';
require plugin_dir_path( __FILE__ ) . 'includes/interface-gamajo-project-registerable.php';
require plugin_dir_path( __FILE__ ) . 'includes/class-gamajo-project-post-type.php';
require plugin_dir_path( __FILE__ ) . 'includes/class-gamajo-project-taxonomy.php';
require plugin_dir_path( __FILE__ ) . 'includes/class-project-post-type-post-type.php';
require plugin_dir_path( __FILE__ ) . 'includes/class-project-post-type-taxonomy-category.php';
require plugin_dir_path( __FILE__ ) . 'includes/class-project-post-type-taxonomy-tag.php';
require plugin_dir_path( __FILE__ ) . 'includes/class-project-post-type-registrations.php';

// Instantiate registration class, so we can add it as a dependency to main plugin class.
$project_post_type_registrations = new Project_Post_Type_Registrations;

// Instantiate main plugin file, so activation callback does not need to be static.
$project_post_type = new Project_Post_Type( $project_post_type_registrations );

// Register callback that is fired when the plugin is activated.
register_activation_hook( __FILE__, array( $project_post_type, 'activate' ) );

// Initialise registrations for post-activation requests.
$project_post_type_registrations->init();

add_action( 'init', 'project_post_type_init', 100 );
/**
 * Adds styling to the dashboard for the post type and adds project posts
 * to the "At a Glance" metabox.
 *
 * Adds custom taxonomy body classes to project posts on the front end.
 *
 * @since 0.8.3
 */
function project_post_type_init() {
	if ( is_admin() ) {
		global $project_post_type_admin, $project_post_type_registrations;
		// Loads for users viewing the WordPress dashboard
		if ( ! class_exists( 'Gamajoproject_Dashboard_Glancer' ) ) {
			require plugin_dir_path( __FILE__ ) . 'includes/class-gamajo-project-dashboard-glancer.php';  // WP 3.8
		}
		require plugin_dir_path( __FILE__ ) . 'includes/class-project-post-type-admin.php';
		$project_post_type_admin = new Project_Post_Type_Admin( $project_post_type_registrations );
		$project_post_type_admin->init();
	} else {
		// Loads for users viewing the front end
		if ( apply_filters( 'projectposttype_add_taxonomy_terms_classes', true ) ) {
			if ( ! class_exists( 'Gamajoproject_Single_Entry_Term_Body_Classes' ) ) {
				require plugin_dir_path( __FILE__ ) . 'includes/class-gamajo-project-single-entry-term-body-classes.php';
			}
			$project_post_type_body_classes = new Gamajoproject_Single_Entry_Term_Body_Classes;
			$project_post_type_body_classes->init( 'project' );
		}
	}
}
