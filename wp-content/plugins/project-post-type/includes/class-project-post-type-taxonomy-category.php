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
 * Project category taxonomy.
 *
 * @package Project_Post_Type
 * @author  Devin Price
 * @author  Gary Jones
 */
class Project_Post_Type_Taxonomy_Category extends Gamajoproject_Taxonomy {
	/**
	 * Taxonomy ID.
	 *
	 * @since 1.0.0
	 *
	 * @type string
	 */
	protected $taxonomy = 'project_category';

	/**
	 * Return taxonomy default arguments.
	 *
	 * @since 1.0.0
	 *
	 * @return array Taxonomy default arguments.
	 */
	protected function default_args() {
		$labels = array(
			'name'                       => __( 'Project Categories', 'project-post-type' ),
			'singular_name'              => __( 'Project Category', 'project-post-type' ),
			'menu_name'                  => __( 'Project Categories', 'project-post-type' ),
			'edit_item'                  => __( 'Edit Project Category', 'project-post-type' ),
			'update_item'                => __( 'Update Project Category', 'project-post-type' ),
			'add_new_item'               => __( 'Add New Project Category', 'project-post-type' ),
			'new_item_name'              => __( 'New Project Category Name', 'project-post-type' ),
			'parent_item'                => __( 'Parent Project Category', 'project-post-type' ),
			'parent_item_colon'          => __( 'Parent Project Category:', 'project-post-type' ),
			'all_items'                  => __( 'All Project Categories', 'project-post-type' ),
			'search_items'               => __( 'Search Project Categories', 'project-post-type' ),
			'popular_items'              => __( 'Popular Project Categories', 'project-post-type' ),
			'separate_items_with_commas' => __( 'Separate project categories with commas', 'project-post-type' ),
			'add_or_remove_items'        => __( 'Add or remove project categories', 'project-post-type' ),
			'choose_from_most_used'      => __( 'Choose from the most used project categories', 'project-post-type' ),
			'not_found'                  => __( 'No project categories found.', 'project-post-type' ),
		);

		$args = array(
			'labels'            => $labels,
			'public'            => true,
			'show_in_nav_menus' => true,
			'show_ui'           => true,
			'show_tagcloud'     => true,
			'hierarchical'      => true,
			'rewrite'           => array( 'slug' => 'project_category' ),
			'show_admin_column' => true,
			'query_var'         => true,
		);

		return apply_filters( 'projectposttype_category_args', $args );
	}
}