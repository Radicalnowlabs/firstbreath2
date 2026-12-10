<?php
/*
Template Name: Events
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
				<?php if ( get_theme_mod('eventslayout') == 'eventsright') : ?>
				<div class="col-lg-9 col-md-9 col-sm-7 index float-right posts">
				<?php elseif ( get_theme_mod('eventslayout') == 'eventsleft') : ?>
				<?php get_sidebar(); ?>
				<div class="col-lg-9 col-md-9 col-sm-7 index float-left posts">
				<?php else : ?>
				<div class="col-xs-12 full-width-index posts">
				<?php endif; ?>
					  <div id="eventContainer">

						<?php 
							$loop = new WP_Query(array('post_type' => 'events', 'posts_per_page' => -1));
							$count =0;
						?>
						<!-- portfolio wrapper -->

						<?php if ( $loop ) : 
							while ( $loop->have_posts() ) : $loop->the_post(); ?>
								<?php
								$terms = get_the_terms( $post->ID, 'tagportifolio' );
										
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
												<?php if(get_post_meta( get_the_ID(), 'rnr_slider', true )){ 
												echo '<span class="rank-text">' . __('completing :', 'nine') . ' </span>'; 
												echo '<span class="rank">%'.get_post_meta( get_the_ID(), 'rnr_slider', true ).'</span>'; 
												} ?>
											</div>
										</div>
										<?php endif; ?>
										<div class="description">
											<h4 class="eventTitle"><a class="noteasing image-modal" href="<?php the_permalink() ?>"><?php the_title(); ?></a></h4>
											<div class="post-meta-first">
												<span class="details"><i class="fa  fa-user"></i> <?php the_author(); ?></span>
												<span class="details"><i class="fa  fa-clock-o"></i> <?php the_time('F j, Y'); ?></span>
											</div>
										</div>
									</div>
									
									<?php if(get_post_meta( get_the_ID(), 'rnr_disable_events', true )){ ?>				
									<div class="event-container">
										<div class="inner">
											<div class="inner items">
												<?php if(get_post_meta( get_the_ID(), 'rnr_events_date', true )){ 
												echo '<p class="lead uppercase strong">' . __('Events Date: ', 'nine') . '</p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_events_date', true ).'</p> '; 
												} ?>
											</div>
											<div class="inner items">
												<?php if(get_post_meta( get_the_ID(), 'rnr_events_time_start', true )){ 
												echo '<p class="lead uppercase strong">' . __('Events Start: ', 'nine') . '</p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_events_time_start', true ).'</p> '; 
												} ?>
											</div>
											<div class="inner items">
												<?php if(get_post_meta( get_the_ID(), 'rnr_events_time_end', true )){ 
												echo '<p class="lead uppercase strong">' . __('Event End:  ', 'nine') . '</p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_events_time_end', true ).'</p> '; 
												} ?>
											</div>
											<div class="inner items">
											<?php if(get_post_meta( get_the_ID(), 'rnr_meet_adress', true )){ 
												echo '<p class="lead uppercase strong">' . __('Meet Address :', 'nine') . '</p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_meet_adress', true ).'</p> '; 
												} ?>
											</div>
											<?php if(get_post_meta( get_the_ID(), 'rnr_about_events', true )){ echo '<p class="as">'.get_post_meta( get_the_ID(), 'rnr_about_events', true ).'</p> '; } ?>
											<?php if(get_post_meta( get_the_ID(), 'rnr_paypal_button', true )){ echo ''.get_post_meta( get_the_ID(), 'rnr_paypal_button', true ).''; } ?>
										</div>
									</div>
									 <?php } ?> 
									<p><?php echo substr(get_the_excerpt(), 0,230); ?>...</p> 
									
								</div>
								
							<?php endwhile; ?>	
						<?php endif; ?>
					</div>
					</div>
					<?php if ( get_theme_mod('eventslayout') == 'eventsright') : ?>
						<?php get_sidebar(); ?>
					<?php endif; ?>
				</main><!-- #main -->
			</div><!-- #content -->
		</div><!-- #primary -->
	</section>
</div><!-- #container -->


<?php get_footer(); ?>