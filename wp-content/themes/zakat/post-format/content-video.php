
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				 
    <?php global $blog_post_type; ?>
    
     <div class="blog-bg"  >
            <?php  
            if (get_post_meta( get_the_ID(), 'rnr_blog_video_type', true ) == 'vimeo') {  
              echo '<iframe src="http://player.vimeo.com/video/'.get_post_meta( get_the_ID(), 'rnr_blog_video_embed', true ).'?title=0&amp;byline=0&amp;portrait=0&amp;color=ffffff" width="960" height="540" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>';  
            }  
            else if (get_post_meta( get_the_ID(), 'rnr_blog_video_type', true ) == 'youtube') {  
              echo '<iframe width="960" height="540" src="http://www.youtube.com/embed/'.get_post_meta( get_the_ID(), 'rnr_blog_video_embed', true ).'?rel=0&showinfo=0&modestbranding=1&hd=1&autohide=1&color=white" frameborder="0" allowfullscreen></iframe>';  
            }  
            else {  
                echo get_post_meta( get_the_ID(), 'rnr_blog_video_embed', true ); 
            }  
            ?> 
    
    </div><!-- Ends Post Media -->

	<div class="content-container">
		<header class="entry-header">
			<?php
				if ( is_single() ) :
					the_title( '<h2 class="entry-title">', '</h2>' );
				else :
					the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
				endif;
			?>
		</header><!-- .entry-header -->
		<?php
			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', __( ', ', 'zakat' ) );
			if ( $tags_list ) :
		?>
		
		<?php endif; // End if $tags_list ?>
			<div class="post-meta-first">
			<span><i class="fa fa-calendar"></i> <?php the_time('F j, Y'); ?></span>
			<span><i class="fa fa-user"></i> <?php the_author(); ?></span>
			<span> <?php _e('<i class="fa fa-folder-o"></i> ', 'ninezakat'); the_category(', '); ?></span>
			<span><?php the_tags( '<i class="fa fa-tag"></i>', ',', ' '); ?></span>
		</div>
		<div class="post-meta-second">
			
			
		</div>
	</div>
	

	<div class="entry-content">
			<?php
			/* translators: %s: Name of current post */
			the_content( sprintf(
				__( 'Continue reading %s', 'twentyfifteen' ),
				the_title( '<span class="screen-reader-text">', '</span>', false )
			) );

			
		?>
	</div><!-- .entry-content -->
		<!-- I got these buttons from simplesharebuttons.com -->
	<div id="share-buttons">
		
			<a href="http://www.facebook.com/sharer.php?u=<?php echo get_permalink(); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/facebook.png" alt="Facebook" /></a>
			<a href="http://twitter.com/share?url=<?php echo get_permalink(); ?>&text=Simple Share Buttons&hashtags=simplesharebuttons" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/twitter.png" alt="Twitter" /></a>
			<a href="https://plus.google.com/share?url=<?php echo get_permalink(); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/google.png" alt="Google" /></a>
			<a href="http://www.digg.com/submit?url=<?php echo get_permalink(); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/diggit.png" alt="Digg" /></a>
			<a href="http://reddit.com/submit?url=<?php echo get_permalink(); ?>&title=Simple Share Buttons" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/reddit.png" alt="Reddit" /></a>
			<a href="http://www.linkedin.com/shareArticle?mini=true&url=<?php echo get_permalink(); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/linkedin.png" alt="LinkedIn" /></a>
			<a href="javascript:void((function()%7Bvar%20e=document.createElement('script');e.setAttribute('type','text/javascript');e.setAttribute('charset','UTF-8');e.setAttribute('src','http://assets.pinterest.com/js/pinmarklet.js?r='+Math.random()*99999999);document.body.appendChild(e)%7D)());"><img src="<?php echo get_template_directory_uri(); ?>/img/pinterest.png" alt="Pinterest" /></a>
			<a href="http://www.stumbleupon.com/submit?url=<?php echo get_permalink(); ?>&title=Simple Share Buttons" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/stumbleupon.png" alt="StumbleUpon" /></a>
			<a href="mailto:?Subject=Simple Share Buttons&Body=I%20saw%20this%20and%20thought%20of%20you!%20 <?php echo get_template_directory_uri(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/img/email.png" alt="Email" /></a>
	</div>

</article><!-- #post-## -->
