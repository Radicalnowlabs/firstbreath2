	<?php
	
	get_header(); 
	get_template_part('page_header');

	?>

	<!-- start sibgle.php -->
		<div id="primary" class="content-area container">
			<main id="main" class="site-main" role="main">
			
		
			<?php if ( get_theme_mod('pagelayout') == 'pageright') : ?>
			<div class="col-lg-9 col-md-9 col-sm-7 index float-right posts">
			<?php elseif ( get_theme_mod('pagelayout') == 'pageleft') : ?>
			<?php get_sidebar(); ?>
			<div class="col-lg-9 col-md-9 col-sm-7 index float-left posts">
			<?php else : ?>
			<div class="col-xs-12 full-width-index posts">
			<?php endif; ?>
				

				<?php while ( have_posts() ) : the_post(); ?>

					<?php get_template_part( 'post-format/content', get_post_format() ); ?>

					<?php
						// If comments are open or we have at least one comment, load up the comment template
						if ( comments_open() || '0' != get_comments_number() ) :
							comments_template();
						endif;
					?>

				<?php endwhile; // end of the loop. ?>
				
				<?php ninezakat_post_nav(); ?>
					
				</div><!-- #end sidebar+ content -->

				
			<?php if ( get_theme_mod('pagelayout') == 'pageright') : ?>
				<?php get_sidebar(); ?>
				<?php endif; ?>
		
	
		</main><!-- #main -->

	</div><!-- #primary -->
	<div class="container">
		<div class="section-title">
			<h4>  <?php _e( 'RELATED PROGRAM', 'church' ); ?></h4>
		</div>
		<div class="row feature-block article-img">
			<?php
				$related = get_posts( array( 
				'category__in' => wp_get_post_categories($post->ID), 
				'numberposts' => 3,
				'post_type' => 'program', 
				'post__not_in' => array($post->ID)
				) );
				if( $related ) foreach( $related as $post ) {
				setup_postdata($post); 
			?>
			
			<div class="col-md-4 col-sm-6 has-margin-bottom">
				<?php the_post_thumbnail( 'midi' ); ?>
				<h5 class="uppercase"><?php the_title(); ?></h5>
				<p><?php echo substr(get_the_excerpt(), 0,130); ?>...</p> 
				<p><a href="<?php the_permalink() ?>" role="button"><?php _e( 'Read more', 'church' ); ?> &#8594;</a></p>
			</div>
			
			<?php } wp_reset_postdata(); ?>
		</div>
	</div>
	<?php get_footer(); ?>