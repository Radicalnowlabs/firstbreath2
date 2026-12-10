<?php
/*
Template Name: Teams
*/
?>

<?php
get_header();
get_template_part('page_header'); ?>

<div class="container">
	<section class="page">
		<div id="primary" class="teamPage">
			<div id="content-portfolio">
	
					<div class="col-lg-12-off">
                        <h2 class="uppercase"><?php if(get_post_meta( get_the_ID(), 'rnr_alt_title', true )){ echo get_post_meta( get_the_ID(), 'rnr_alt_title', true ); } else { the_title(); } ?></h2>
						<p class="lead uppercase"><?php if(get_post_meta( get_the_ID(), 'rnr_subtitle', true )){ echo ''.get_post_meta( get_the_ID(), 'rnr_subtitle', true ).''; } ?></p>                       
                    </div>
				<div class=" full-width-index posts">
				
					  <div  class="row">

						<?php 
							$loop = new WP_Query(array('post_type' => 'teams', 'posts_per_page' => -1));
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
								<div class="eventsItem col-sm-4">
									<div class="eventInner">
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="eventImg">
											<?php the_post_thumbnail(); ?>
											
										</div>
										<?php endif; ?>
										<div class="description">
											<h4 class="eventTitle"><?php the_title(); ?></h4>
											
										</div>
									</div>
									
									<?php if(get_post_meta( get_the_ID(), 'rnr_disable_events', true )){ ?>				
									<div class="event-container">
										<div class="inner">
											<div class="inner items">
												<?php if(get_post_meta( get_the_ID(), 'rnr_mail', true )){ 
												echo '<p class="lead uppercase strong">' . __('E-mail : ', 'nine') . '</p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_mail', true ).'</p> '; 
												} ?>
											</div>
											<div class="inner items">
												<?php if(get_post_meta( get_the_ID(), 'rnr_team_phone', true )){ 
												echo '<p class="lead uppercase strong">' . __('Phone : ', 'nine') . '</p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_team_phone', true ).'</p> '; 
												} ?>
											</div>
											<div class="inner items">
												<?php if(get_post_meta( get_the_ID(), 'rnr_team_location', true )){ 
												echo '<p class="lead uppercase strong">' . __('Location :  ', 'nine') . '</p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_team_location', true ).'</p> '; 
												} ?>
											</div>
											<div class="inner items">
											<?php if(get_post_meta( get_the_ID(), 'rnr_team_adress', true )){ 
												echo '<p class="lead uppercase strong">' . __('Address : ', 'nine') . '</p> '; 
												echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_team_adress', true ).'</p> '; 
												} ?>
											</div>
											
										</div>
									</div>
									 <?php } ?> 
									<?php if(get_post_meta( get_the_ID(), 'rnr_team_about', true )){ 

												echo '<p class="lead uppercase-off">'.get_post_meta( get_the_ID(), 'rnr_team_about', true ).'</p> '; 
												} ?>
									
								</div>
								
							<?php endwhile; ?>	
						<?php endif; ?>
					</div>
					</div>
			
			</div><!-- #content -->
		</div><!-- #primary -->
	</section>
</div><!-- #container -->


<?php get_footer(); ?>