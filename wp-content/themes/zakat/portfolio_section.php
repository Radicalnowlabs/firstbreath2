<div class="wrapper">
		<?php
		$terms = get_terms("tagportifolio");
		$count = count($terms);
		echo '   <div id="filters-container" class="cbp-l-filters-button text-center">';
		echo '   <div data-filter="*" class="cbp-filter-item-active cbp-filter-item">All</div>';
		if ( $count > 0 ){

			foreach ( $terms as $term ) {
				
				$termname = strtolower($term->name);
				$termname = strtolower($term->name);
				$termname = str_replace(' ', '-', $termname);
				echo " <div data-filter=.".$term->slug." class='cbp-filter-item'>" . $term->name . "</div>\n";
			}
		}
		echo "</div>";
		?>
<div id="grid-container" class="cbp-l-grid-projects ">
			  <ul>

	<?php 
		$loop = new WP_Query(array('post_type' => 'project', 'posts_per_page' => -1));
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

			 
			   <li class="cbp-item <?php echo strtolower($tax); ?>">
			
               <div class="cbp-caption">
					<div class="cbp-caption-defaultWrap">
						 <?php the_post_thumbnail(); ?>
					</div>
					<div class="cbp-caption-activeWrap">
						<div class="cbp-l-caption-alignCenter">
							<div class="cbp-l-caption-body">
								<a href="<?php the_permalink() ?>" class="cbp-l-caption-buttonLeft"><i class="pe-3x pe-7s-plus"></i></a>
							</div>
						</div>
					</div>
				</div>
				<div class="cbp-l-grid-projects-title"><a href="<?php the_permalink() ?>" ><?php the_title(); ?></a></div>
				<div class="cbp-l-grid-projects-desc"><?php echo substr(get_the_excerpt(), 0,30); ?>...</div>
            
          </li>
         
			
		<?php endwhile; ?>	
	<?php endif; ?>
	 </ul>
  </div>
</div>
