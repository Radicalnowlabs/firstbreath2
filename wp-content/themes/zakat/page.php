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
			
		
			<?php if ( get_theme_mod('pagelayout') == 'pageright' || get_theme_mod('pagelayout') == '' ) : ?>
			<div class="col-lg-9 col-md-9 col-sm-7 index float-right posts">
			<?php elseif ( get_theme_mod('pagelayout') == 'pageleft') : ?>
			<?php get_sidebar(); ?>
			<div class="col-lg-9 col-md-9 col-sm-7 index float-left posts">
			<?php else : ?>
			<div class="col-xs-12 full-width-index posts">
			<?php endif; ?>
		

				 <?php
						
					while ( have_posts() ) : the_post();

						// Include the page content template.
						get_template_part( 'content', 'page' );

						// If comments are open or we have at least one comment, load up the comment template.
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;

					// End the loop.
					endwhile;
				?>
				</div>
				
			<?php if ( get_theme_mod('pagelayout') == 'pageright' || get_theme_mod('pagelayout') == '' ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		
	
		</main><!-- #main -->

	</div><!-- #primary -->
	<!-- end page.php -->
<?php get_footer(); ?>