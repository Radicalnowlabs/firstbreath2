<?php
/*
Template Name: Program
*/
?>

<?php
get_header();
get_template_part('page_header'); ?>

<div class="container">
	<section class="page">
		<div id="primary" class="eventsPage">
			<div id="content-portfolio">
				<main id="main" class="site-main row" role="main">
				<?php if ( get_theme_mod('pageprogram') == 'programright') : ?>
				<div class="col-lg-9 col-md-9 col-sm-7 index float-right posts">
				<?php elseif ( get_theme_mod('pageprogram') == 'programleft') : ?>
					<?php dynamic_sidebar( 'program-page-sidebar' ); ?>
				<div class="col-lg-9 col-md-9 col-sm-7 index float-left posts">
				<?php else : ?>
				<div class="col-xs-12 full-width-index posts">
				<?php endif; ?>
					  <div id="eventContainer">

						<?php 
							$loop = new WP_Query(array('post_type' => 'ministry', 'posts_per_page' => -1));
							$count =0;
						?>

						<?php if ( $loop ) : 
							while ( $loop->have_posts() ) : $loop->the_post(); ?>
							
								<div class="eventsItem">
									<?php get_template_part( 'post-format/content', get_post_format() ); ?>

								</div>
								
							<?php endwhile; ?>	
						<?php endif; ?>
					</div>
					</div>
					<?php if ( get_theme_mod('pageprogram') == 'programright') : ?>
							<?php dynamic_sidebar( 'program-page-sidebar' ); ?>
					<?php endif; ?>
				</main><!-- #main -->
			</div><!-- #content -->
		</div><!-- #primary -->
	</section>
</div><!-- #container -->


<?php get_footer(); ?>