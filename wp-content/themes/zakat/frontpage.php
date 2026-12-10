<?php get_header(); 
get_template_part('menu_section');

?>

<?php
/*
Template name: Frontpage Template
*/

global $current_page_id;
$current_page_id = get_option('page_on_front');

if ( ( $locations = get_nav_menu_locations() ) && $locations['main-menu'] ) {
    $menu = wp_get_nav_menu_object( $locations['main-menu'] );
    $menu_items = wp_get_nav_menu_items($menu->term_id);
    $test_include = array();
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

	<?php if (get_post_meta($post_id, "rnr_assign_type", true) == "section-1") { ?>
        <!-- TOP -->
        <section id="<?php echo esc_attr($post_name); ?>" data-stellar-background-ratio="0.5" class="top">
            <div class="entry">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                        	<?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <a id="showHere"></a>
        </section>
        
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "section-11") {  ?> 
		<?php the_content(); ?>
		
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "12") {  ?> 
		<div id="<?php echo esc_attr($post_name); ?>" class="container">
			<div class="row">
				<?php the_content(); ?>
			</div>
		</div>
		
		
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "section-2") {  ?> 
        <!-- ABOUT US -->
        <section id="<?php echo esc_attr($post_name); ?>" class="about">
        	<div class="container">
                <div class="row">
					<?php if((get_post_meta( $post_id, 'rnr_disable_title', true )!= true) ){ ?>
                    <div class="col-lg-12">
                        <h2 class="uppercase"><?php if(get_post_meta( get_the_ID(), 'rnr_alt_title', true )){ echo get_post_meta( get_the_ID(), 'rnr_alt_title', true ); } else { the_title(); } ?></h2>
						<?php if(get_post_meta( get_the_ID(), 'rnr_subtitle', true )){ echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_subtitle', true ).'</p> '; } ?>
                      
                    </div>
                      <?php } ?> 
					
					<?php the_content(); ?>
              
                </div>
            </div>
        </section>
        
         <?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "section-3") {  ?> 
        <!-- PROGRAM -->
        <section id="<?php echo esc_attr($post_name); ?>"  class="programSection">
        	<div class="container">
            	<div class="row">
                	
                   <?php if((get_post_meta( $post_id, 'rnr_disable_title', true )!= true) ){ ?>
                    <div class="col-lg-12">
                        <h2 class="uppercase"><?php if(get_post_meta( get_the_ID(), 'rnr_alt_title', true )){ echo get_post_meta( get_the_ID(), 'rnr_alt_title', true ); } else { the_title(); } ?></h2>
						<?php if(get_post_meta( get_the_ID(), 'rnr_subtitle', true )){ echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_subtitle', true ).'</p> '; } ?>
                      
                    </div>
                      <?php } ?> 
                    
					<?php the_content(); ?>
                        
                </div>
            </div>
        </section>
        
         <?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "section-4") {  ?> 
        <!-- MILESTONE -->
        <div id="<?php echo esc_attr($post_name); ?>" >
        	
                        
                           <?php the_content(); ?>
                      
        </div>
        
         <?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "section-5") {  ?> 
        <!-- STORIES -->
        <div id="<?php echo esc_attr($post_name); ?>" >
        	
                
                    <?php the_content(); ?>
					
                </div>
          
        
         <?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "section-6") {  ?> 
        <!-- GALLERY -->
        <div id="<?php echo esc_attr($post_name); ?>"  class="gallery-off">
        
        	<?php the_content(); ?>
        	
        </div>
        
        <?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "section-7") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
  
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "section-8") {  ?>
		
        <!-- NEWS -->
        <section id="<?php echo esc_attr($post_name); ?>" class="newsSection">
		
			<?php if((get_post_meta( $post_id, 'rnr_disable_title', true )!= true) ){ ?>
				<div class="container">
					<div class="row">
						
							<div class="col-lg-12">
								<h2 class="uppercase"><?php if(get_post_meta( get_the_ID(), 'rnr_alt_title', true )){ echo get_post_meta( get_the_ID(), 'rnr_alt_title', true ); } else { the_title(); } ?></h2>
								<?php if(get_post_meta( get_the_ID(), 'rnr_subtitle', true )){ echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_subtitle', true ).'</p> '; } ?>
							</div>
						
					</div>
				</div>
            <?php } ?> 
			
            <div class="news">
               <?php $the_query = new WP_Query( 'showposts=4' ); ?>
				<?php while ($the_query -> have_posts()) : $the_query -> the_post(); ?>
					<figure class="news-effect">
						<?php the_post_thumbnail( array(650,400) );?>
						
							<figcaption>
								<h3><?php $s = substr(the_title('','',FALSE),0,25); ?> <?php echo $s; if (strlen($s) >24){ echo '...'; } ?></h3>
								<p><?php echo substr(get_the_excerpt(), 0,80); ?>...</p>
								<i class="fa fa-2x fa-external-link"></i>
								<a href="<?php the_permalink() ?>"><?php _e( 'View more', 'ninezakat' ); ?></a>
								<span class="date"><i class="fa fa-lg fa-clock-o"></i> <?php the_time('F j, Y'); ?></span>
							</figcaption>			
					</figure>
				<?php endwhile;?>
            </div>
        </section>
        
        <?php } else if (get_post_meta($post_id, "rnr_assign_type", true) == "section-9") {  ?> 
		<section id="<?php echo esc_attr($post_name); ?>" class="normal-section">
			<div class="container">
			<div class="row">
				
					<!-- CONTENT LEFT --> 
				<div class="col-lg-6 col-md-6">
					<?php if((get_post_meta( $post_id, 'rnr_disable_title', true )!= true) ){ ?>
						<!-- Title -->
						<h2 class="uppercase"><?php if(get_post_meta( get_the_ID(), 'rnr_alt_title', true )){ echo get_post_meta( get_the_ID(), 'rnr_alt_title', true ); } else { the_title(); } ?></h2>		
						<!-- Subtiitle-->
						<?php if(get_post_meta( get_the_ID(), 'rnr_subtitle', true )){ echo '<p>'.get_post_meta( get_the_ID(), 'rnr_subtitle', true ).'</p> '; } ?>
					<?php } ?>	
					
				</div>
				<!-- CONTENT RIGHT --> 
				<div class="col-lg-6 col-md-6">
					<!-- Featured image -->
					<?php the_content(); ?>
				</div>
					
			</div> <!-- End row div -->    
			</div> 
		</section>
		<!-- END FOURTH SECTION  -->
		
		
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "13") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "14") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "15") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "16") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "17") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "18") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "19") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="project"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "20") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "21") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "22") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "23") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "24") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>
		<?php } else 	 if (get_post_meta($post_id, "rnr_assign_type", true) == "25") {  ?> 
        <div id="<?php echo esc_attr($post_name); ?>"  class="events"> <?php the_content(); ?> </div>

		 <?php } else if (get_post_meta($post_id, "rnr_assign_type", true) == "section-10") {  ?> 
		<section id="<?php echo esc_attr($post_name); ?>" class="fullwidthSection">
		
					<?php if((get_post_meta( $post_id, 'rnr_disable_title', true )!= true) ){ ?>
						<!-- Title -->
						<h2 class="uppercase"><?php if(get_post_meta( get_the_ID(), 'rnr_alt_title', true )){ echo get_post_meta( get_the_ID(), 'rnr_alt_title', true ); } else { the_title(); } ?></h2>		
						<!-- Subtiitle-->
						<?php if(get_post_meta( get_the_ID(), 'rnr_subtitle', true )){ echo '<p>'.get_post_meta( get_the_ID(), 'rnr_subtitle', true ).'</p> '; } ?>
					<?php } ?>	
			
					<!-- Featured image -->
					<?php the_content(); ?>
			
		</section>
		<!-- END FOURTH SECTION  -->
		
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