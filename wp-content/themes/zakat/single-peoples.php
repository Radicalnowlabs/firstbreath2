		<?php
		/**
		* The Template for displaying all single posts.
		*
		* @package ninezakat
		*/

		get_header(); 
		get_template_part('page_header');

		?>
		
		<!-- start sibgle.php -->
		<div id="primary" class="content-area container">
			<main id="main" class="site-main" role="main">
		
			<?php if ( get_theme_mod('peoplelayout') == 'peopleright') : ?>
				<div class="col-lg-9 col-md-9 col-sm-9 index float-right posts">
				<?php elseif ( get_theme_mod('peoplelayout') == 'peopleleft') : ?>
				<?php get_sidebar(); ?>
				<div class="col-lg-9 col-md-9 col-sm-9 index float-left posts">
				<?php else : ?>
				<div class="col-xs-12 full-width-index posts">
				<?php endif; ?>
			
			<?php while ( have_posts() ) : the_post(); ?>

				<?php get_template_part( 'post-format/peoples', get_post_format() ); ?>

				

				<?php endwhile; // end of the loop. ?>
				
			
			</div>
			<?php if ( get_theme_mod('peoplelayout') == 'peopleright') : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>

			</main><!-- #main -->
			
		</div><!-- #primary -->
		<!-- end single.php -->
	<?php get_footer(); ?>