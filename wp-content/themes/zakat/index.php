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

				<?php if ( have_posts() ) : ?>

					<?php /* Start the Loop */ ?>
					<?php while ( have_posts() ) : the_post(); ?>

						<?php
							/* Include the Post-Format-specific template for the content.
							 * If you want to override this in a child theme, then include a file
							 * called content-___.php (where ___ is the Post Format name) and that will be used instead.
							 */
							get_template_part( 'post-format/content', get_post_format() );
						?>

					<?php endwhile; ?>
					<?php
					// Previous/next page navigation.
						the_posts_pagination( array(
							'prev_text'          => __( 'Previous page', 'twentyfifteen' ),
							'next_text'          => __( 'Next page', 'twentyfifteen' ),
							'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( '', 'twentyfifteen' ) . ' </span>',
						) );
					?>
					
					

				<?php else : ?>

					<?php get_template_part( 'content', 'none' ); ?>

				<?php endif; ?>	
			</div>
			
			<?php if ( get_theme_mod('pagelayout') == 'pageright' || get_theme_mod('pagelayout') == '' ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
				
		</main><!-- #main -->
	</div><!-- #primary -->

	<?php get_footer(); ?>