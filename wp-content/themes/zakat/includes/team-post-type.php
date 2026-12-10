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

/** Team pages/post function start **/
add_action('init', 'teams_custom_init');  

function teams_custom_init() {

  $labels = array(
	'name' => __('Team', ''),
	'singular_name' => __('Team', ''),
	'add_new' => __('Add New', ''),
	'add_new_item' => __('Add New Team', ''),
	'edit_item' => __('Edit Team',''),
	'new_item' => __('New Team',''),
	'view_item' => __('View Team',''),
	'search_items' => __('Search Teams',''),
	'not_found' =>  __('No Teams found',''),
	'not_found_in_trash' => __('No Teams found in Trash',''),
	'parent_item_colon' => '',
	'menu_name' => 'Team'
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
	'supports' => array('title','thumbnail')
  );
  
  // The following is the main step where we register the post.
	register_post_type('teams',$args);
  
 
  
} 

/** Custom Messages - temas_updated_messages **/
add_filter('post_updated_messages', 'teams_updated_messages');

function teams_updated_messages( $messages ) {
  global $post, $post_ID;

  $messages['teams'] = array(
	0 => '', // Unused. Messages start at index 1.
	1 => sprintf( __('Teams updated. <a href="%s">View Teams</a>',''), esc_url( get_permalink($post_ID) ) ),
	2 => __('Custom field updated.',''),
	3 => __('Custom field deleted.',''),
	4 => __('Teams updated.',''),
	/* translators: %s: date and time of the revision */
	5 => isset($_GET['revision']) ? sprintf( __('Teams restored to revision from %s',''), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
	6 => sprintf( __('Teams published. <a href="%s">View Teams</a>',''), esc_url( get_permalink($post_ID) ) ),
	7 => __('Teams saved.',''),
	8 => sprintf( __('Teams submitted. <a target="_blank" href="%s">Preview Teams</a>'), esc_url( add_query_arg( 'preview', 'true', get_permalink($post_ID) ) ) ),
	9 => sprintf( __('Teams scheduled for: <strong>%1$s</strong>. <a target="_blank" href="%2$s">Preview Teams</a>'),
	  // translators: Publish box date format, see http://php.net/date
	  date_i18n( __( 'M j, Y @ G:i','' ), strtotime( $post->post_date ) ), esc_url( get_permalink($post_ID) ) ),
	10 => sprintf( __('Teams draft updated. <a target="_blank" href="%s">Preview Teams</a>'), esc_url( add_query_arg( 'preview', 'true', get_permalink($post_ID) ) ) ),
  );

  return $messages;
} 