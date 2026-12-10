<?php get_header(); 
get_template_part('menu_section');

?>

<?php
/*
Template name: Frontpage Visual Template
*/

global $current_page_id;
$current_page_id = get_option('page_on_front');

if ( ( $locations 	= get_nav_menu_locations() ) && $locations['main-menu'] ) {
    $menu 			= wp_get_nav_menu_object( $locations['main-menu'] );
    $menu_items 	= wp_get_nav_menu_items($menu->term_id);
    $test_include 	= array();
    foreach($menu_items as $item) {
        if($item->object == 'page')
            $test_include[] = $item->object_id;
    }
	
	$args = array( 'post_type' => 'page', 'post__in' => $test_include, 'posts_per_page' => count($test_include), 'orderby' => 'post__in',  'suppress_filters'=> true );
	
	if( function_exists('CPTOrderPosts') )
    	remove_filter('posts_orderby', 'CPTOrderPosts', 99, 2);
    
	$main_query = new WP_Query($args);
	

}
else{
    $args=array(
    'post_type' => 'page',
    'order' => 'ASC',
    'orderby' => 'menu_order',
    'posts_per_page' => '-1',
	'suppress_filters'=> true
  );
    $main_query = new WP_Query($args); 
}


$menu = 1;
if( have_posts() ) : 
    while ($main_query->have_posts()) : $main_query->the_post();

    global $post;

    $post_name = $post->post_name;
    
    $post_id = get_the_ID();
    
    $separate_page = get_post_meta($post_id, "rnr_separate_page", true); 
    if (($separate_page!= true )&& ($post_id != $current_page_id ))
    {
		
?>

	<?php if (get_post_meta($post_id, "rnr_assign_type", true) == "12") { ?>
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
     <?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "13") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container-off"> <?php the_content(); ?> </div>   
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "14") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container-off"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "15") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container-off"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "16") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container-off"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "17") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "18") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container-off"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "19") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "20") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "21") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "22") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "23") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "24") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
	<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "25") {  ?> 
	<div id="<?php echo esc_attr($post_name); ?>" class="container"> <?php the_content(); ?> </div>
		
	
		
        <?php } ?>
   
   <?php }
   
    endwhile;
	
    endif; 
	
	wp_reset_query();
	
	if( function_exists('CPTOrderPosts') )
	
	add_filter('posts_orderby', 'CPTOrderPosts', 99, 2);

	function arnem_custom_scripts() {
	
	global $smof_data; 
	
	?>
 
	<?php } ?>

	<?php get_footer(); ?>