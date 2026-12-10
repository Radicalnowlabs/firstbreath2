<?php
/**
 * Project Post Type
 *
 * @package   Project_Post_Type
 * @author    Devin Price
 * @author    Gary Jones
 * @license   GPL-2.0+
 * @link      http://wptheming.com/project-post-type/
 * @copyright 2011 Devin Price, Gary Jones
 */

/**
 * Register post types and taxonomies.
 *
 * @package Project_Post_Type
 * @author  Devin Price
 * @author  Gary Jones
 */
class Project_Post_Type_Registrations {

	public $post_type;

	public $taxonomies;

	public function init() {
		// Add the project post type and taxonomies
		add_action( 'init', array( $this, 'register' ) );
	}

	/**
	 * Initiate registrations of post type and taxonomies.
	 */
	public function register() {
		global $project_post_type_post_type, $project_post_type_taxonomy_category, $project_post_type_taxonomy_tag;

		$project_post_type_post_type = new Project_Post_Type_Post_Type;
		$project_post_type_post_type->register();
		$this->post_type = $project_post_type_post_type->get_post_type();

		$project_post_type_taxonomy_category = new Project_Post_Type_Taxonomy_Category;
		$project_post_type_taxonomy_category->register();
		$this->taxonomies[] = $project_post_type_taxonomy_category->get_taxonomy();
		register_taxonomy_for_object_type(
			$project_post_type_taxonomy_category->get_taxonomy(),
			$project_post_type_post_type->get_post_type()
		);

		$project_post_type_taxonomy_tag = new Project_Post_Type_Taxonomy_Tag;
		$project_post_type_taxonomy_tag->register();
		$this->taxonomies[] = $project_post_type_taxonomy_tag->get_taxonomy();
		register_taxonomy_for_object_type(
			$project_post_type_taxonomy_tag->get_taxonomy(),
			$project_post_type_post_type->get_post_type()
		);
	}

	/**
	 * Unregister post type and taxonomies registrations.
	 */
	public function unregister() {
		global $project_post_type_post_type, $project_post_type_taxonomy_category, $project_post_type_taxonomy_tag;
		$project_post_type_post_type->unregister();
		$this->post_type = null;

		$project_post_type_taxonomy_category->unregister();
		unset( $this->taxonomies[ $project_post_type_taxonomy_category->get_taxonomy() ] );

		$project_post_type_taxonomy_tag->unregister();
		unset( $this->taxonomies[ $project_post_type_taxonomy_tag->get_taxonomy() ] );
	}
}
