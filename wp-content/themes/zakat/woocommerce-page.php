
<?php
get_header();
get_template_part('page_header'); ?>

<div class="container">
<div class="row">
	
		<div id="primary" class="shopsingle">

				
				<?php if ( get_theme_mod('wooshop') == 'wooshopright') : ?>
				<div class="col-lg-9 col-md-9 col-sm-9 index float-right posts">
				<?php elseif ( get_theme_mod('wooshop') == 'wooshopleft') : ?>
				<div class="col-sm-3"> 
					<?php dynamic_sidebar( 'shop-page-sidebar' ); ?>
				</div>
				<div class="col-lg-9 col-md-9 col-sm-9 index float-left posts">
				<?php else : ?>
				<div class="col-xs-12 full-width-index posts">
				<?php endif; ?>
              
				<?php woocommerce_content(); ?>
		   
           </div>
				<?php if ( get_theme_mod('wooshop') == 'wooshopright') : ?>
					<div class="col-sm-3"> 
						<?php dynamic_sidebar( 'shop-page-sidebar' ); ?>
					</div>
				<?php endif; ?>

      
</div>
</div>            
</div>            
<?php get_footer(); ?>