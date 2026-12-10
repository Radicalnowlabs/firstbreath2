<?php
/**

 *
 * @package WordPress
 * @subpackage Nine_zakat
 * @since Nine zakat 1.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	
	
	<div class="eventInner">
		<?php if ( has_post_thumbnail() ) : ?>
		<div class="eventImg">
		<?php 
			$att=get_post_thumbnail_id();
			$image_src = wp_get_attachment_image_src( $att, 'span5' );
			$image_src = $image_src[0]; ?> 
			<img src="<?php echo esc_url($image_src); ?>" alt="<?php the_title(); ?>">
		<?php  ?>
			<div class="rank-container">
				<?php if(get_post_meta( get_the_ID(), 'rnr_causes_slider', true )){ 
				echo '<span class="rank-text">' . __('completing :', 'nine') . ' </span>'; 
				echo '<span class="rank">%'.get_post_meta( get_the_ID(), 'rnr_causes_slider', true ).'</span>'; 
				} ?>
			</div>
		</div>
		<?php endif; ?>
		
	</div>

	
	<?php if(get_post_meta( get_the_ID(), 'rnr_disable_events', true )){ ?>				
		<div class="event-container">
			<div class="inner">
				<div class="inner items">
					<?php if(get_post_meta( get_the_ID(), 'rnr_events_date', true )){ 
					echo '<p class="lead uppercase strong">' . __('Events Date:', 'nine') . ' </p> '; 
					echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_events_date', true ).'</p> '; 
					} ?>
				</div>
				<div class="inner items">
					<?php if(get_post_meta( get_the_ID(), 'rnr_events_time_start', true )){ 
					echo '<p class="lead uppercase strong">' . __('Event Start:', 'nine') . ' </p> '; 
					echo '<p class="lead uppercase">'.get_post_meta( get_the_ID(), 'rnr_events_time_start', true ).'</p> '; 
					} ?>
				</div>
				<div class="inner items">
					<?php if(get_post_meta( get_the_ID(), 'rnr_events_time_end', true )){ 
					echo '<p class="lead uppercase strong">' . __('Event End:', 'nine') . ' </p> '; 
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
				

			</div></div>
							<?php if(get_post_meta( get_the_ID(), 'address', true )){ echo '<div class="title-icon">

<script type="text/javascript">
jQuery(document).ready(function() {
function initialize() {
    var latlng = new google.maps.LatLng( '.get_post_meta( get_the_ID(), 'loc', true ).');
    var myOptions = {
        zoom: 15,
        center: latlng,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    };


    var map = new google.maps.Map(document.getElementById("'.get_the_title().'"),
            myOptions);

        var marker = new google.maps.Marker({
            position: latlng,
            map: map,
            icon: "'.get_bloginfo('template_directory').'/img/map-marker.svg",

        });

}
google.maps.event.addDomListener(window, "load", initialize);
});
</script></div><div style="height: 500px; width: 100%;" id="'.get_the_title().'"></div>  '; } ?>
		
	<?php } ?>  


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
