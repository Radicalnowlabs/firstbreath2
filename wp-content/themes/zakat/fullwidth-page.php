	<?php
		/*
		Template name: Fullwidth Template
		*/

		get_header(); 
		get_template_part('menu_section');

	?>
	
	<div class="vertical-padding" style="padding: 0 20px; max-width:1280px; margin: 60px auto;">
	<?php
						
		while ( have_posts() ) : the_post();

			// Include the page content template.
			get_template_part( 'content', 'page' );

			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		// End the loop.
		endwhile;
		?>
		</div>
	<?php
		get_footer(); 
	
	?>