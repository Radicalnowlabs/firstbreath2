<?php
/*
Template Name: Peoples 3 column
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
				<?php if ( get_theme_mod('peoplelayout') == 'peopleright') : ?>
				<div class="col-lg-9 col-md-9 col-sm-9 index float-right posts">
				<?php elseif ( get_theme_mod('peoplelayout') == 'peopleleft') : ?>
				<?php get_sidebar(); ?>
				<div class="col-lg-9 col-md-9 col-sm-9 index float-left posts">
				<?php else : ?>
				<div class="col-xs-12 full-width-index posts">
				<?php endif; ?>
					  <div id="eventContainer">

						<?php 
							$loop = new WP_Query(array('post_type' => 'peoples', 'posts_per_page' => -1));
							$count =0;
						?>
						<!-- portfolio wrapper -->

						<?php if ( $loop ) : 
							while ( $loop->have_posts() ) : $loop->the_post(); ?>
								<?php
								$terms = get_the_terms( $post->ID, 'tagpeoples' );
										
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
								
								<!-- event 2 -->
								<div class="eventsItem peoples col-sm-4 ">
								<?php if ( has_post_thumbnail() ) : ?>
										<div class="eventImg-column margin-bottom-30">
											<?php the_post_thumbnail(); ?>
										</div>
										<?php endif; ?>
										<div class=" adescription">
											<h4 class="eventTitle"><a class="noteasing image-modal" href="<?php the_permalink() ?>"><?php the_title(); ?></a></h4>
											<?php if(get_post_meta( get_the_ID(), 'rnr_disable_peoples', true )){ ?>				
												<div class="event-container">
													<div class="inner">
														<div class="inner items">
															<?php if(get_post_meta( get_the_ID(), 'rnr_stories_Position', true )){ 
															echo '<p class="lead uppercase strong">Position : </p> '; 
															echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_stories_Position', true ).'</p> '; 
															} ?>
														</div>
														<div class="inner items">
															<?php if(get_post_meta( get_the_ID(), 'rnr_stories_Telephone', true )){ 
															echo '<p class="lead uppercase strong">Telephone : </p> '; 
															echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_stories_Telephone', true ).'</p> '; 
															} ?>
														</div>
														<div class="inner items">
															<?php if(get_post_meta( get_the_ID(), 'rnr_stories_Fax', true )){ 
															echo '<p class="lead uppercase strong">Fax : </p> '; 
															echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_stories_Fax', true ).'</p> '; 
															} ?>
														</div>
														<div class="inner items">
														<?php if(get_post_meta( get_the_ID(), 'rnr_stories_mail', true )){ 
															echo '<p class="lead uppercase strong">E-mail :</p> '; 
															echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_stories_mail', true ).'</p> '; 
															} ?>
														</div>
													</div>
												</div>
											 <?php } ?> 
										</div>
									<div class="entry-content">
										<?php
											the_content( sprintf(
												__( 'Continue reading %s', 'ninezakat' ),
												the_title( '<span class="screen-reader-text">', '</span>', false )
											) );
										?>
									</div><!-- .entry-content -->
								</div>

								
								
							<?php endwhile; ?>	
						<?php endif; ?>
					</div>
					</div>
					<?php if ( get_theme_mod('peoplelayout') == 'peopleright') : ?>
						<?php get_sidebar(); ?>
					<?php endif; ?>
				</main><!-- #main -->
			</div><!-- #content -->
		</div><!-- #primary -->
	</section>
</div><!-- #container -->


<?php get_footer(); ?>