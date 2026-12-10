	<?php
	/*
	Template Name: Contact
	*/
	?>

	<?php
	get_header();
	get_template_part('menu_section'); ?>
	
	<div id="map" style="display: block; width: 100%; height: 350px; margin: 0 auto; position: relative;"></div>
	<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/gmap3.js"></script>
	<script type="text/javascript">
	
	(function($) {
		 //=================================== Google Map  ==============================//
  /*
    Map Settings
    Find the Latitude and Longitude of your address:  
    - http://universimmedia.pagesperso-orange.fr/geo/loc.htm  
    - http://www.findlatitudeandlongitude.com/find-address-from-latitude-and-longitude/
  */

  // Map Markers
  var mapMarkers = [{
    address: "<?php echo esc_attr( get_theme_mod( 'ns_maps_adress' ) ); ?>",
    html: "<strong><?php echo esc_attr( get_theme_mod( 'ns_maps_header' ) ); ?></strong><br><?php echo esc_attr( get_theme_mod( 'ns_maps_content' ) ); ?>",
    icon: {
      image: "<?php echo get_template_directory_uri(); ?>/img/pin.png",
      iconsize: [26, 46],
      iconanchor: [12, 46]
    }
  }
  ];

  // Map Initial Location
  var initLatitude = <?php echo esc_attr( get_theme_mod( 'ns_maps_initLatitude' ) ); ?>;
  var initLongitude = <?php echo esc_attr( get_theme_mod( 'ns_maps_initLongitude' ) ); ?>;

  // Map Extended Settings
  var mapSettings = {
    controls: {
      panControl: true,
      zoomControl: true,
      mapTypeControl: true,
      scaleControl: true,
      streetViewControl: true,
      overviewMapControl: true
    },
    scrollwheel: false,
    markers: mapMarkers,
    latitude: initLatitude,
    longitude: initLongitude,
    zoom: 5
  };
  
  $("#map").gMap(mapSettings);
  
  })(jQuery);

	</script>
	<?php   
	if (have_posts()) : while (have_posts()) : the_post();
	global $post;
	$post_name = $post->post_name;
	$post_id = get_the_ID();

	?> 
	<div id="primary" class="content-area container">
		<div  class="row">
			<article id="post-<?php the_ID(); ?>" class="col-sm-12 margin-bottom-50 contactpage">
				<div class="post-container">
					<?php if (  (function_exists('has_post_thumbnail')) && (has_post_thumbnail())  ) { ?>
					   <div class="featured-image">
						 <?php the_post_thumbnail('post-thumb'); ?>
					   </div> 
					<?php } ?>
					
					<?php the_content(); ?>
					
				 </div>
			 </article><!-- End of the Standard Post -->
		 </div>
	 </div>
	<?php  
	 endwhile;
	  endif; 
	  wp_reset_query();
	   ?>  
	 <?php get_footer(); ?>