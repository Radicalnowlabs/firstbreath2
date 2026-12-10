<?php
/*
Template Name: Causes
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
				<?php if ( get_theme_mod('pagecauses') == 'causesright') : ?>
				<div class="col-lg-9 col-md-9 col-sm-7 index float-right posts">
				<?php elseif ( get_theme_mod('pagecauses') == 'causesleft') : ?>
				<?php get_sidebar(); ?>
				<div class="col-lg-9 col-md-9 col-sm-7 index float-left posts">
				<?php else : ?>
				<div class="col-xs-12 full-width-index posts">
				<?php endif; ?>
					  <div id="eventContainer">

						<?php 
							$loop = new WP_Query(array('post_type' => 'causes', 'posts_per_page' => -1));
							$count =0;
						?>
						<!-- portfolio wrapper -->

						<?php if ( $loop ) : 
							while ( $loop->have_posts() ) : $loop->the_post(); ?>
								<?php
								$terms = get_the_terms( $post->ID, 'tagcauses' );
										
								if ( $terms && ! is_wp_error( $terms ) ) : 
									$links = array();

									foreach ( $terms as $term ) 
									{
										$links[] = $term->name;
									}
									$links = str_replace(' ', '-', $links);	
									$tax = join( " ", $links );		
								else :	
									$tax = '';	
								endif;
								?>
								
								<?php $infos = get_post_custom_values('_url'); ?>
								<!-- portfolio boxes -->

								<!-- event 1 -->
								<div class="eventsItem">
									<div class="eventInner">
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="eventImg">
											<?php the_post_thumbnail(); ?>
											<div class="rank-container">
												<?php if(get_post_meta( get_the_ID(), 'rnr_causes_slider', true )){ 
												echo '<span class="rank-text">Completing : </span>'; 
												echo '<span class="rank">%'.get_post_meta( get_the_ID(), 'rnr_causes_slider', true ).'</span>'; 
												} ?>
											</div>
										</div>
										<?php endif; ?>
										<div class="description">
											<h4 class="eventTitle"><a class="noteasing image-modal" href="<?php the_permalink() ?>"><?php the_title(); ?></a></h4>
											<div class="post-meta-first">
												<span class="details"><i class="fa  fa-user"></i> <?php the_author(); ?></span>
												<span class="details"><i class="fa  fa-clock-o"></i> <?php the_time('F j, Y'); ?></span>
												<span class="details"><i class="fa fa-map-marker"></i> <?php if(get_post_meta( get_the_ID(), 'rnr_causes_location', true )){ echo ''.get_post_meta( get_the_ID(), 'rnr_causes_location', true ).''; } ?></span>
											</div>
										</div>
									</div>
									
									<?php if(get_post_meta( get_the_ID(), 'rnr_disable_causes', true )){ ?>				
									<div class="event-container">
										<div class="inner">
											
											<div class="inner items causes">
												<?php if(get_post_meta( get_the_ID(), 'rnr_causes_collacted', true )){ 
												echo '<p class="lead uppercase strong">Collacted : </p> '; 
												echo '<p class="lead uppercase yellow">'.get_post_meta( get_the_ID(), 'rnr_causes_collacted', true ).'</p> '; 
												} ?>
											</div>
											<div class="inner items causes">
												<?php if(get_post_meta( get_the_ID(), 'rnr_causes_goal', true )){ 
												echo '<p class="lead uppercase strong">Goal : </p> '; 
												echo '<p class="lead uppercase yellow">'.get_post_meta( get_the_ID(), 'rnr_causes_goal', true ).'</p> '; 
												} ?>
											</div>
											<div class="inner items causes">
												<?php if(get_post_meta( get_the_ID(), 'rnr_causes_time_end', true )){ 
												echo '<p class="lead uppercase strong">Event End : </p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_causes_time_end', true ).'</p> '; 
												} ?>
											</div>
											<div class="causes buttons">
											<?php if(get_post_meta( get_the_ID(), 'rnr_causes_button', true )){ echo ''.get_post_meta( get_the_ID(), 'rnr_causes_button', true ).''; } ?>
											</div>
										</div>
									</div>
									 <?php } ?> 
									<p><?php echo substr(get_the_excerpt(), 0,230); ?>...</p> 
									
								</div>
								
							<?php endwhile; ?>	
						<?php endif; ?>
					</div>
					</div>
					<?php if ( get_theme_mod('pagecauses') == 'causesright') : ?>
						<?php get_sidebar(); ?>
					<?php endif; ?>
				</main><!-- #main -->
			</div><!-- #content -->
		</div><!-- #primary -->
	</section>
</div><!-- #container -->


<?php get_footer(); ?>