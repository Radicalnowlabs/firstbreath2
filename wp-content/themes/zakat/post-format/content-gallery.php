				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				
    <?php global $blog_post_type; 
    
    $blog_slides = get_post_meta( get_the_ID( ), 'rnr_blogitemslides', false ); 

    if(!empty($blog_slides)) { ?>

      <div class="blog-bg">

  
        <div class="flexslider">
          <ul class="slides">

                <?php global $wpdb, $post;

                if ( !is_array( $blog_slides ) )
                    $blog_slides = ( array ) $blog_slides;

                if ( !empty( $blog_slides ) ) {

                    $blog_slides = implode( ',', $blog_slides );
                    $images = $wpdb->get_col( "
                    SELECT ID FROM $wpdb->posts
                    WHERE post_type = 'attachment'
                    AND ID IN ( $blog_slides )
                    ORDER BY menu_order ASC
                    " );

                    foreach ( $images as $att ) {
                        // Get image's source based on size, can be 'thumbnail', 'medium', 'large', 'full' or registed post thumbnails sizes
                        $image_src = wp_get_attachment_image_src( $att, 'blog-standard' );
                        $image_src2= wp_get_attachment_image_src( $att, '');
                        $image_src = $image_src[0];
                        $image_src2 = $image_src2[0]; ?>
                        <li><?php echo '<img src="'.$image_src.'"   />'; ?></li>
                    <?php 
                    } // ends foreach loop
                } // ends if block (!empty $blogs_slides)
                ?>
              </ul>
            </div>

 
    </div><!-- Ends Post Media -->

    <?php } // ends if block (!empty $blogs_slides)?>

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

