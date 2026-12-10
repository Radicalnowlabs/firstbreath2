<?php
/*
Template Name: Peoples
*/
?>

<?php
	get_header();
	get_template_part('page_header'); 
?>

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
							if ( $loop ) : 
							while ( $loop->have_posts() ) : $loop->the_post();
							$position 	= 	rwmb_meta( 'rnr_stories_Position' ); 
							$telephone 	= 	rwmb_meta( 'rnr_stories_Position' ); 
							$fax 		= 	rwmb_meta( 'rnr_stories_Position' ); 
							$mail 		= 	rwmb_meta( 'rnr_stories_Position' ); 
						?>
							<!-- event 1 -->
							<div class="eventsItem peoples">
								<div class="eventInner row">
								<?php if ( has_post_thumbnail() ) : ?>
									<div class="col-lg-4 col-sm-5 eventImg">
										<?php the_post_thumbnail(); ?>
									</div>
									<?php endif; ?>
									<div class="col-lg-8 col-sm-7 description">
										<h4 class="eventTitle"><a class="noteasing image-modal" href="<?php the_permalink() ?>"><?php the_title(); ?></a></h4>
										<?php if(get_post_meta( get_the_ID(), 'rnr_disable_peoples', true )){ ?>				
											<div class="event-container">
												<div class="inner">
													<div class="inner items">
														<?php if( $position !='' ){ ?>
															<p class="lead uppercase strong"><?php esc_html_e('Position : ','ninezakat'); ?></p>
															<p class="lead uppercase"><?php echo $position ?></p> 
														<?php } ?>
													</div>
													<div class="inner items">
														<?php if( $telephone !='' ){ ?>
															<p class="lead uppercase strong"><?php esc_html_e('Telephone : ','ninezakat'); ?></p>
															<p class="lead uppercase"><?php echo $telephone ?></p> 
														<?php } ?>
													</div>
													<div class="inner items">
														<?php if( $fax !='' ){ ?>
															<p class="lead uppercase strong"><?php esc_html_e('Fax : ','ninezakat'); ?></p>
															<p class="lead uppercase"><?php echo $fax ?></p> 
														<?php } ?>
													</div>
													<div class="inner items">
													<?php if( $mail !='' ){ ?>
															<p class="lead uppercase strong"><?php esc_html_e('E-mail : ','ninezakat'); ?></p>
															<p class="lead uppercase"><?php echo $mail ?></p> 
														<?php } ?>
													</div>
												</div>
											</div>
										 <?php } ?> 
									</div>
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