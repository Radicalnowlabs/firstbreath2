<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package WordPress
 * @subpackage ninezakat
 * @since ninezakat 1.0
 */

get_header(); 
get_template_part('page_header');?>

		
		<!-- start sibgle.php -->
		<div id="primary" class="content-area container">
			<main id="main" class="site-main row" role="main">
		
			<?php if ( get_theme_mod('pagelayout') == 'pageright') : ?>
				<div class="col-lg-9 col-md-7 col-sm-12 index float-right posts">
			<?php elseif ( get_theme_mod('pagelayout') == 'pageleft') : ?>
			<?php get_sidebar(); ?>
				<div class="col-lg-9 col-md-7 col-sm-12 index float-left posts">
			<?php else : ?>
			<div class="col-lg-12 full-width-index posts">
			<?php endif; ?>
					
				<h3><?php _e( 'Oops! That page can&rsquo;t be found.', 'ninezakat' ); ?></h3>

				<p><?php _e( 'It looks like nothing was found at this location. Maybe try a search?', 'ninezakat' ); ?></p>

				<?php get_search_form(); ?>

			</div>
			
			<?php if ( get_theme_mod('pagelayout') == 'pageright') : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
			
		</main><!-- #main -->
	</div><!-- #primary -->

	<?php get_footer(); ?>