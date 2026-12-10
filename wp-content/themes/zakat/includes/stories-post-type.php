<?php
/**
 * Custom functions that act independently of the theme templates
 *
 * Eventually, some of the functionality here could be replaced by core features
 *
 * @package humbleshop
 */

/**
 * Get our wp_nav_menu() fallback, wp_page_menu(), to show a home link.
 *
 * @param array $args Configuration arguments.
 * @return array
 */

/** story pages/post function start **/
add_action('init', 'stories_custom_init');  

function stories_custom_init() {

  $labels = array(
	'name' => __('Stories', ''),
	'singular_name' => __('Stories', ''),
	'add_new' => __('Add New', ''),
	'add_new_item' => __('Add New Stories', ''),
	'edit_item' => __('Edit Stories',''),
	'new_item' => __('New Stories',''),
	'view_item' => __('View Stories',''),
	'search_items' => __('Search Stories',''),
	'not_found' =>  __('No Stories found',''),
	'not_found_in_trash' => __('No Stories found in Trash',''),
	'parent_item_colon' => '',
	'menu_name' => 'Stories'
  );
  
 $args = array(
	'labels' => $labels,
	'public' => true,
	'publicly_queryable' => true,
	'show_ui' => true,
	'show_in_menu' => true,
	'query_var' => true,
	'rewrite' => true,
	'capability_type' => 'post',
	'has_archive' => true,
	'hierarchical' => false,
	'menu_position' => null,
	'supports' => array('title','editor','author','thumbnail','excerpt','comments', 'post-formats')
  );
  
  // The following is the main step where we register the post.
	register_post_type('stories',$args);
  
  // Initialize New Taxonomy Labels
  $labels = array(
	'name' => __( 'Tags', 'taxonomy general name' ),
	'singular_name' => __( 'Tag', 'taxonomy singular name' ),
	'search_items' =>  __( 'Search Types','' ),
	'all_items' => __( 'All Tags','' ),
	'parent_item' => __( 'Parent Tag','' ),
	'parent_item_colon' => __( 'Parent Tag:','' ),
	'edit_item' => __( 'Edit Tags','' ),
	'update_item' => __( 'Update Tag','' ),
	'add_new_item' => __( 'Add New Tag','' ),
	'new_item_name' => __( 'New Tag Name','' ),
  );
	// Custom taxonomy for stories Tags
	register_taxonomy('tagstories',array('stories'), array(
	'hierarchical' => true,
	'labels' => $labels,
	'show_ui' => true,
	'query_var' => true,
	'rewrite' => array( 'slug' => 'tag-stories' ),
  ));
  
} 

/** Custom Messages - stories_updated_messages **/
add_filter('post_updated_messages', 'stories_updated_messages');

function stories_updated_messages( $messages ) {
  global $post, $post_ID;

  $messages['stories'] = array(
	0 => '', // Unused. Messages start at index 1.
	1 => sprintf( __('stories updated. <a href="%s">View stories</a>',''), esc_url( get_permalink($post_ID) ) ),
	2 => __('Custom field updated.',''),
	3 => __('Custom field deleted.',''),
	4 => __('stories updated.',''),
	/* translators: %s: date and time of the revision */
	5 => isset($_GET['revision']) ? sprintf( __('Stories restored to revision from %s',''), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
	6 => sprintf( __('Stories published. <a href="%s">View stories</a>',''), esc_url( get_permalink($post_ID) ) ),
	7 => __('stories saved.',''),
	8 => sprintf( __('Stories submitted. <a target="_blank" href="%s">Preview stories</a>'), esc_url( add_query_arg( 'preview', 'true', get_permalink($post_ID) ) ) ),
	9 => sprintf( __('Stories scheduled for: <strong>%1$s</strong>. <a target="_blank" href="%2$s">Preview Stories</a>'),
	  // translators: Publish box date format, see http://php.net/date
	  date_i18n( __( 'M j, Y @ G:i','' ), strtotime( $post->post_date ) ), esc_url( get_permalink($post_ID) ) ),
	10 => sprintf( __('Stories draft updated. <a target="_blank" href="%s">Preview Stories</a>'), esc_url( add_query_arg( 'preview', 'true', get_permalink($post_ID) ) ) ),
  );

  return $messages;
} 