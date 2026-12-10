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
 * Project post type.
 *
 * @package Project_Post_Type
 * @author  Devin Price
 * @author  Gary Jones
 */
class Project_Post_Type_Post_Type extends Gamajoproject_Post_Type {
	/**
	 * Post type ID.
	 *
	 * @since 1.0.0
	 *
	 * @type string
	 */
	protected $post_type = 'project';

	/**
	 * Return post type default arguments.
	 *
	 * @since 1.0.0
	 *
	 * @return array Post type default arguments.
	 */
	protected function default_args() {
		$labels = array(
			'name'               => __( 'Project', 'project-post-type' ),
			'singular_name'      => __( 'Project Item', 'project-post-type' ),
			'menu_name'          => _x( 'Project', 'admin menu', 'project-post-type' ),
			'name_admin_bar'     => _x( 'Project Item', 'add new on admin bar', 'project-post-type' ),
			'add_new'            => __( 'Add New Item', 'project-post-type' ),
			'add_new_item'       => __( 'Add New Project Item', 'project-post-type' ),
			'new_item'           => __( 'Add New Project Item', 'project-post-type' ),
			'edit_item'          => __( 'Edit Project Item', 'project-post-type' ),
			'view_item'          => __( 'View Item', 'project-post-type' ),
			'all_items'          => __( 'All Project Items', 'project-post-type' ),
			'search_items'       => __( 'Search Project', 'project-post-type' ),
			'parent_item_colon'  => __( 'Parent Project Item:', 'project-post-type' ),
			'not_found'          => __( 'No project items found', 'project-post-type' ),
			'not_found_in_trash' => __( 'No project items found in trash', 'project-post-type' ),
		);

		$supports = array(
			'title',
			'editor',
			'excerpt',
			'thumbnail',
			'comments',
			'author',
			'custom-fields',
			'revisions',
			'post-formats',
		);

		$args = array(
			'labels'          => $labels,
			'supports'        => $supports,
			'public'          => true,
			'capability_type' => 'post',
			'rewrite'         => array( 'slug' => 'project', ), // Permalinks format
			'menu_position'   => 5,
			'menu_icon'       => ( version_compare( $GLOBALS['wp_version'], '3.8', '>=' ) ) ? 'dashicons-format-gallery' : false ,
			'has_archive'     => true,
		);

		return apply_filters( 'projectposttype_args', $args );
	}

	/**
	 * Return post type updated messages.
	 *
	 * @since 1.0.0
	 *
	 * @return array Post type updated messages.
	 */
	public function messages() {
		$post             = get_post();
		$post_type        = get_post_type( $post );
		$post_type_object = get_post_type_object( $post_type );

		$messages = array(
			0  => '', // Unused. Messages start at index 1.
			1  => __( 'Project item updated.', 'project-post-type' ),
			2  => __( 'Custom field updated.', 'project-post-type' ),
			3  => __( 'Custom field deleted.', 'project-post-type' ),
			4  => __( 'Project item updated.', 'project-post-type' ),
			/* translators: %s: date and time of the revision */
			5  => isset( $_GET['revision'] ) ? sprintf( __( 'Project item restored to revision from %s', 'project-post-type' ), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
			6  => __( 'Project item published.', 'project-post-type' ),
			7  => __( 'Project item saved.', 'project-post-type' ),
			8  => __( 'Project item submitted.', 'project-post-type' ),
			9  => sprintf(
				__( 'Project item scheduled for: <strong>%1$s</strong>.', 'project-post-type' ),
				/* translators: Publish box date format, see http://php.net/date */
				date_i18n( __( 'M j, Y @ G:i', 'project-post-type' ), strtotime( $post->post_date ) )
			),
			10 => __( 'Project item draft updated.', 'project-post-type' ),
		);

		if ( $post_type_object->publicly_queryable ) {
			$permalink         = get_permalink( $post->ID );
			$preview_permalink = add_query_arg( 'preview', 'true', $permalink );

			$view_link    = sprintf( ' <a href="%s">%s</a>', esc_url( $permalink ), __( 'View project item', 'project-post-type' ) );
			$preview_link = sprintf( ' <a target="_blank" href="%s">%s</a>', esc_url( $preview_permalink ), __( 'Preview project item', 'project-post-type' ) );

			$messages[1]  .= $view_link;
			$messages[6]  .= $view_link;
			$messages[9]  .= $view_link;
			$messages[8]  .= $preview_link;
			$messages[10] .= $preview_link;
		}

		return $messages;
	}
}
