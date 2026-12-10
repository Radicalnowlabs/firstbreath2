<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * e.g., it puts together the home page when no home.php file exists.
 *
 * Learn more: {@link https://codex.wordpress.org/Template_Hierarchy}
 *
 * @package WordPress
 * @subpackage ninezakat
 * @since ninezakat 1.0
 */

get_header(); 
get_template_part('page_header');
?>

		<!-- start sibgle.php -->
		<div id="primary" class="content-area container">
			<main id="main" class="site-main row" role="main">
			
		
			<?php if ( get_theme_mod('pagelayout') == 'pageright') : ?>
			<div class="col-lg-9 col-md-7 col-sm-12 index float-right posts">
			<?php elseif ( get_theme_mod('pagelayout') == 'pageleft') : ?>
			<?php get_sidebar(); ?>
			<div class="col-lg-9 col-md-7 col-sm-12 index float-left posts">
			<?php else : ?>
			<div class="col-xs-12 full-width-index v">
			<?php endif; ?>
			
				<?php if ( have_posts() ) : ?>

					<?php
					// Start the Loop.
					while ( have_posts() ) : the_post();

						/*
						 * Include the Post-Format-specific template for the content.
						 * If you want to override this in a child theme, then include a file
						 * called content-___.php (where ___ is the Post Format name) and that will be used instead.
						 */
						get_template_part( 'post-format/content', get_post_format() );

					// End the loop.
					endwhile;

					// Previous/next page navigation.
					the_posts_pagination( array(
						'prev_text'          => __( 'Previous page', 'ninezakat' ),
						'next_text'          => __( 'Next page', 'ninezakat' ),
						'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'ninezakat' ) . ' </span>',
					) );

				// If no content, include the "No posts found" template.
				else :
					get_template_part( 'content', 'none' );

				endif;
				?>

			</div>
			
			<?php wp_link_pages(); ?>
			<?php if ( get_theme_mod('pagelayout') == 'pageright') : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
			
		</main><!-- #main -->
	</div><!-- #primary -->

	<?php get_footer(); ?>
