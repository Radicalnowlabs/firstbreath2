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

/** Event pages/post function start **/
add_action('init', 'events_custom_init');  

function events_custom_init() {

  $labels = array(
	'name' => __('Event', ''),
	'singular_name' => __('Event', ''),
	'add_new' => __('Add New', ''),
	'add_new_item' => __('Add New Event', ''),
	'edit_item' => __('Edit Event',''),
	'new_item' => __('New Event',''),
	'view_item' => __('View Event',''),
	'search_items' => __('Search Events',''),
	'not_found' =>  __('No Events found',''),
	'not_found_in_trash' => __('No Events found in Trash',''),
	'parent_item_colon' => '',
	'menu_name' => 'Event'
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
	register_post_type('events',$args);
  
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
	// Custom taxonomy for events Tags
	register_taxonomy('tagportifolio',array('events'), array(
	'hierarchical' => true,
	'labels' => $labels,
	'show_ui' => true,
	'query_var' => true,
	'rewrite' => array( 'slug' => 'tag-portifolio' ),
  ));
  
} 

/** Custom Messages - events_updated_messages **/
add_filter('post_updated_messages', 'events_updated_messages');

function events_updated_messages( $messages ) {
  global $post, $post_ID;

  $messages['events'] = array(
	0 => '', // Unused. Messages start at index 1.
	1 => sprintf( __('Events updated. <a href="%s">View Events</a>',''), esc_url( get_permalink($post_ID) ) ),
	2 => __('Custom field updated.',''),
	3 => __('Custom field deleted.',''),
	4 => __('Events updated.',''),
	/* translators: %s: date and time of the revision */
	5 => isset($_GET['revision']) ? sprintf( __('Events restored to revision from %s',''), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
	6 => sprintf( __('Events published. <a href="%s">View Events</a>',''), esc_url( get_permalink($post_ID) ) ),
	7 => __('Events saved.',''),
	8 => sprintf( __('Events submitted. <a target="_blank" href="%s">Preview Events</a>'), esc_url( add_query_arg( 'preview', 'true', get_permalink($post_ID) ) ) ),
	9 => sprintf( __('Events scheduled for: <strong>%1$s</strong>. <a target="_blank" href="%2$s">Preview Events</a>'),
	  // translators: Publish box date format, see http://php.net/date
	  date_i18n( __( 'M j, Y @ G:i','' ), strtotime( $post->post_date ) ), esc_url( get_permalink($post_ID) ) ),
	10 => sprintf( __('Events draft updated. <a target="_blank" href="%s">Preview Events</a>'), esc_url( add_query_arg( 'preview', 'true', get_permalink($post_ID) ) ) ),
  );

  return $messages;
} 