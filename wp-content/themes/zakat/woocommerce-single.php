
<?php
get_header();
get_template_part('page_header'); ?>

<div class="container">
	<div class="row">
	
		<div id="primary" class="shopsingleproduct">
			
			<?php if ( get_theme_mod('woosingle') == 'singleright') : ?>
			<div class="col-lg-9 col-md-9 col-sm-7 index float-right posts">
			<?php elseif ( get_theme_mod('woosingle') == 'singleleft') : ?>
				<div class="col-sm-3"> 
					<?php if (!function_exists('dynamic_sidebar') || !dynamic_sidebar('Shop Sidebar')): endif; ?>
				</div> <!-- inner -->  
			<div class="col-lg-9 col-md-9 col-sm-7 index float-left posts">
			<?php else : ?>
			<div class="col-xs-12 full-width-index posts">
			<?php endif; ?>

			
			<?php woocommerce_content(); ?>
			
			 </div> <!-- inner -->  
			 
			<div class="col-sm-3"> 
				<?php if ( get_theme_mod('woosingle') == 'singleright') : ?>
				<?php if (!function_exists('dynamic_sidebar') || !dynamic_sidebar('Shop Sidebar')): endif; ?>
				<?php endif; ?>
			 </div> <!-- inner -->  
          
		</div> <!-- primary -->  
	</div>      <!-- row -->        
</div>  <!-- container -->          
<?php get_footer(); ?>