<?php

function ninetheme_shortcodes_formatter($content) {
	$block = join("|",array(
						"button",
						"full_width_color",
						"contact_box",
						"testimonial_slider_box",
						"testimonial_slide",
						"service_box",
						"parallax_twitter",

						));

	// opening tag
	$rep = preg_replace("/(<p>)?\[($block)(\s[^\]]+)?\](<\/p>|<br \/>)?/","[$2$3]",$content);

	// closing tag
	$rep = preg_replace("/(<p>)?\[\/($block)](<\/p>|<br \/>)/","[/$2]",$rep);

	return $rep;
}
add_filter('the_content', 'ninetheme_shortcodes_formatter');
add_filter('widget_text', 'ninetheme_shortcodes_formatter');

/*-----------------------------------------------------------------------------------*/
/*	grid elements
/*-----------------------------------------------------------------------------------*/
function ninetheme_container( $atts, $content = null ) {	
   return '<div class="container">'. do_shortcode($content) . '</div>';  
}
add_shortcode('container', 'ninetheme_container');

function ninetheme_row( $atts, $content = null ) {	
   return '<div class="row">'. do_shortcode($content) . '</div>';  
}
add_shortcode('row', 'ninetheme_row');


function ninetheme_heading( $atts, $content = null ) {
	 extract( shortcode_atts(array(       
        "heading_number"   => '',
        "font_weight"   => '',
        "margin_bottom"   => ''
    ), $atts) ); 
   return '<h'.$heading_number.' class="font-weight-'.$font_weight.' margin-bottom-'.$margin_bottom.' uppercase">'. do_shortcode($content) . '</h'.$heading_number.'>';  
}
add_shortcode('heading', 'ninetheme_heading');

function ninetheme_column( $atts, $content = null ) {
	 extract( shortcode_atts(array(       
        "column_number"   => ''
    ), $atts) ); 
   return '<div class="col-sm-'.$column_number.'">'. do_shortcode($content) . '</div>';  
}
add_shortcode('column', 'ninetheme_column');

/*-----------------------------------------------------------------------------------*/
/*	
/*-----------------------------------------------------------------------------------*/

function ninetheme_buttons_container( $atts, $content = null ) {	
	
   return '<div class="text-center">'. do_shortcode($content) . '</div>';  

}

add_shortcode('buttons_container', 'ninetheme_buttons_container');


/*-----------------------------------------------------------------------------------*/
/*	intro
/*-----------------------------------------------------------------------------------*/

function avalith_slider( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        
        "titlefirst"   => '',
        "titlesecond"   => '',
        "description"  => '',
        "buttontext"  => '',
        "buttonlink"  => ''
    ), $atts) ); 
	
   return '<h1 class="uppercase">'.$titlefirst.'<br>'.$titlesecond.'</h1>
				<p class="lead uppercase">'.$description.'</p>
				<a class="button button-big button-light" href="'.$buttonlink.'">'.$buttontext.'</a>
				';  

}

add_shortcode('intro', 'avalith_slider');

/*-----------------------------------------------------------------------------------*/
/*	Zakat about
/*-----------------------------------------------------------------------------------*/

function zakat_about( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "img"      => '',
        "heading"      => '',
        "descriptionfirst"   => '',
        "descriptionsecond"   => '',
        "descriptionthird"   => ''
    ), $atts) ); 
	
   return '<div class="col-lg-12">
			<img class="img-responsive" src="'.$img.'" alt="'.$heading.'">
			<h3>'.$heading.'</h3>
			<div class="row">
				<p class="lead col-lg-4">'.$descriptionfirst.'</p>
				<p class="lead col-lg-4">'.$descriptionsecond.'</p>
				<p class="lead col-lg-4">'.$descriptionthird.'</p>
			</div>
		</div>
		';  

}

add_shortcode('about', 'zakat_about');

/*-----------------------------------------------------------------------------------*/
/*	zakat services container
/*-----------------------------------------------------------------------------------*/

function zakat_services_container( $atts, $content = null ) {	
    extract( shortcode_atts(array( 
       
    ), $atts) ); 
  
   return ' <div id="services" class="col-lg-12">
				 '. do_shortcode($content) . '      
				</div>
				  '; 
}

add_shortcode('services_container', 'zakat_services_container');

/*-----------------------------------------------------------------------------------*/
/*	zakat services
/*-----------------------------------------------------------------------------------*/

function zakat_services( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "icon"      => '',
        "heading"      => '',
        "description"   => '',
        "buttontext"  => '',
        "buttonlink"  => ''
    ), $atts) ); 
	
    $out = '';
	
	$out .= '<div class="service">';
	 if($icon != ''){
				$out .= '<i class="fa fa-3x fa-'.$icon.'"></i>';
	 }
	  if($heading != ''){
				$out .= '<h3 class="uppercase">'.$heading.'</h3>';
	  }
				$out .= '<p>'.$description.'</p>';
				 if($buttontext != ''){
				$out .= '<a class="button button-dark" href="'.$buttonlink.'">'.$buttontext.'</a>';
				 }
				$out .= '</div>';
				return $out;	

}

add_shortcode('services', 'zakat_services');



/*-----------------------------------------------------------------------------------*/
/*	programs
/*-----------------------------------------------------------------------------------*/

function agen_program($atts){
	extract(shortcode_atts(array(
       	'post_number'      => '',
       	'program_category' => 'all',
		'excerpt_size' => '25',
		'showbutton' => '',
		'image_grid' => ''
		
    ), $atts));
    
    global $post;
	$blog_post_type = '';

	$args = array(
		'post_type' => 'program',
		'posts_per_page' => $post_number,
		'order'          => 'DESC',
		'orderby'        => 'date',
		'post_status'    => 'publish'
    );
    
    if($program_category != 'all'){
    	
    	// string to array
    	$str = $program_category;
    	$arr = explode(',', $str);
    	//var_dump($arr);
    	
		$args['tax_query'][] = array(
			'taxonomy' 	=> 'program_category',
			'field' 	=> 'slug',
			'terms' 	=> $arr
		);
	}

    query_posts( $args );
    $out = '';
	$out .= ' <div class="col-lg-12 programsSection">';
	
	if( have_posts() ) :
	$count = 0;
		
		while ( have_posts() ) : the_post();
		$count++;
			
			$out .= '<div class="program">'; 
			$blog_thumbnail= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), $image_grid );
			
			$out .= '	<img class="img-responsive" src="'.$blog_thumbnail[0].'" alt="' . get_the_title() . '">'; 
			  $out .= '  <div class="inner-p">'; 
			  if(get_post_meta( get_the_ID(), 'rnr_program_icon', true )){
						$out .= '<div class="icon">'; 
						$out .= '<i class="fa fa-3x fa-'.get_post_meta( get_the_ID(), 'rnr_program_icon', true ).'"></i>'; 
						$out .= ' </div>'; 
				   }
					$out .= '<h3 class="uppercase">' . get_the_title() . '</h3>'; 
				   $out .= ' <p>' . substr(get_the_excerpt(), 0,330) . '</p>'; 
				   
				   $out .= ' <a class="button button-light" href="'.get_permalink().'">'. __('Read More','zakat').'</a>'; 
					
			  $out .= '  </div>'; 
			$out .= ' </div>'; 
		endwhile;
			$out .= '</div>'; // end row
	 wp_reset_query();
	
	endif;

	return $out;
}
add_shortcode('program', 'agen_program');




/*-----------------------------------------------------------------------------------*/
/*	zakat milestone
/*-----------------------------------------------------------------------------------*/

function zakat_milestone( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "data"      => '',
        "dataspeed"   => '',
        "heading"   => '',
        "icon"   => ''
    ), $atts) ); 
	
   return '<div class="fact col-xs-12 col-md-3 col-lg-3">
                               <p class="timer" data-to="'.$data.'" data-speed="'.$dataspeed.'"></p>
				<p>'.$heading.'</p>
                                <i class="fa fa-2x fa-'.$icon.'"></i>
                            </div>
								';  

}

add_shortcode('milestone', 'zakat_milestone');

/*-----------------------------------------------------------------------------------*/
/*	programs
/*-----------------------------------------------------------------------------------*/

function agen_stories($atts){
	extract(shortcode_atts(array(
       	'post_number'      => '',
       	'program_category' => 'all',
		'excerpt_size' => '25',
		'image_grid' => ''
    ), $atts));
    
    global $post;
	$blog_post_type = '';

	$args = array(
		'post_type' => 'stories',
		'posts_per_page' => $post_number,
		'order'          => 'DESC',
		'orderby'        => 'date',
		'post_status'    => 'publish'
    );
    
    if($program_category != 'all'){
    	
    	// string to array
    	$str = $program_category;
    	$arr = explode(',', $str);
    	//var_dump($arr);
    	
		$args['tax_query'][] = array(
			'taxonomy' 	=> 'stories-category',
			'field' 	=> 'slug',
			'terms' 	=> $arr
		);
	}

    query_posts( $args );
    $out = '';
	
	
	if( have_posts() ) :
	$count = 0;
		
		while ( have_posts() ) : the_post();
		$count++;
			
			$out .= '<div class="story">'; 
			$blog_thumbnail= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), $image_grid );
			
			$out .= '	<img class="img-responsive" src="'.$blog_thumbnail[0].'" alt="' . get_the_title() . '">'; 
			  $out .= '  <div class="inner-p">'; 
			  if(get_post_meta( get_the_ID(), 'rnr_stories_icon', true )){
						$out .= '<div class="icon">'; 
						$out .= '<i class="fa fa-2x fa-'.get_post_meta( get_the_ID(), 'rnr_stories_icon', true ).'"></i>'; 
						$out .= ' </div>'; 
				   }
					$out .= '<h3 class="uppercase">' . get_the_title() . '</h3>'; 
				   $out .= ' <p>' . substr(get_the_excerpt(), 0,330) . '</p>'; 
				   $out .= ' <a class="button button-light" href="'.get_permalink().'">'. __('Read More','zakat').'</a>'; 
			  $out .= '  </div>'; 
			$out .= ' </div>'; 
		endwhile;
			
	 wp_reset_query();
	
	endif;

	return $out;
}
add_shortcode('stories', 'agen_stories');

/*-----------------------------------------------------------------------------------*/
/*	zakat stories
/*-----------------------------------------------------------------------------------*/

function zakat_stories_container( $atts, $content = null ) {	
    extract( shortcode_atts(array( 
       
    ), $atts) ); 
  
   return '    <div class="col-lg-12 storiesCarousel">
				 '. do_shortcode($content) . '      
				</div>
				  '; 
}

add_shortcode('stories_container', 'zakat_stories_container');

/*-----------------------------------------------------------------------------------*/
/*	zakat stories
/*-----------------------------------------------------------------------------------*/

function zakat_storiessss( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "img"      => '',
        "icon"      => '',
        "heading"   => '',
        "description"   => '',
       "buttontext"  => '',
        "buttonlink"  => ''
    ), $atts) ); 
	
   return '<div class="story">
				<img class="img-responsive" src="'.$img.'" alt="'.$heading.'">
				<div>
					<div class="icon">
						<i class="fa fa-2x fa-'.$icon.'"></i>
					</div>
					<h3 class="uppercase">'.$heading.'</h3>
					<p>'.$description.'</p>
					<a class="button button-light" href="'.$buttonlink.'">'.$buttontext.'</a>
				</div>
			</div>
				';  
}

add_shortcode('storiesiptal', 'zakat_storiessss');

/*-----------------------------------------------------------------------------------*/
/*	zakat progress
/*-----------------------------------------------------------------------------------*/

function zakat_progress( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "heading"      => '',
        "total"      => '',
        "progress"   => ''
    ), $atts) ); 
	
   return '  <div class="col-lg-7">
				<div id="donate">
					<p class="lead uppercase">'.$heading.'</p>
					<span class="pledged">'.$total.'</span>
					
					<div class="progress">
						<div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: '.$progress.'%;">
							<span class="sr-only">60% Complete</span>
						</div>
					</div>
				</div>
			</div>
				';  
}

add_shortcode('progress', 'zakat_progress');

/*-----------------------------------------------------------------------------------*/
/*	zakat donate
/*-----------------------------------------------------------------------------------*/

function zakat_donate( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "description"      => '',
        "buttontext"  => '',
        "buttonlink"  => ''
    ), $atts) ); 
	
   return '  <div class="col-lg-5 text-right">
				<p class="lead text-right">'.$description.'</p>
				<a class="button button-big button-dark" href="'.$buttonlink.'">'.$buttontext.'</a>
			</div>
				';  
}

add_shortcode('donate', 'zakat_donate');

/*-----------------------------------------------------------------------------------*/
/*	zakat gallery
/*-----------------------------------------------------------------------------------*/

function zakat_gallery( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "img"      => '',
        "img2"      => '',
        "title"  => '',
        "description"  => ''
    ), $atts) ); 
	
   return '<div class="wrap">
                <a class="image-link" href="'.$img.'"
                title="<h4>'.$title.'</h4>'.$description.'">
                    <img class="img-responsive" src="'.$img2.'" alt="">
                    <div class="plus"></div>
                </a>
            </div>
				';  
}

add_shortcode('gallerys', 'zakat_gallery');

/*-----------------------------------------------------------------------------------*/
/*	zakat events
/*-----------------------------------------------------------------------------------*/

function zakat_events_container( $atts, $content = null ) {	
    extract( shortcode_atts(array( 
       
    ), $atts) ); 
  
   return '    <div class="col-lg-5">
				 '. do_shortcode($content) . '      
				</div>
				  '; 
}

add_shortcode('events_container', 'zakat_events_container');

/*-----------------------------------------------------------------------------------*/
/*	zakat events
/*-----------------------------------------------------------------------------------*/

function zakat_eventfirst( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
      
       
        "title"  => '',
        "description"  => '',
        "heading"  => '',
    ), $atts) ); 
	
   return '<h3>'.$title.'</h3>
             <p>'.$description.'</p>
			  <h3>'.$heading.'</h3>
				';  
}

add_shortcode('eventfirst', 'zakat_eventfirst');


/*-----------------------------------------------------------------------------------*/
/*	zakat events
/*-----------------------------------------------------------------------------------*/

function zakat_events_slider_container( $atts, $content = null ) {	
    extract( shortcode_atts(array( 
       
    ), $atts) ); 
  
   return '     <div id="upcoming-events">
				 '. do_shortcode($content) . '      
				</div>
				  '; 
}

add_shortcode('events_slider_container', 'zakat_events_slider_container');


/* set the [ckhp-tribe-events] shortcode */
function ckhp_get_tribe_events($atts) {
	


	if ( !function_exists( 'tribe_get_events' ) ) { 
		return;
	}

	global $wp_query, $tribe_ecp, $post;
	$output='';
	$ckhp_event_tax = '';
	
	extract( shortcode_atts( array( 
		'cat' => '', 
		'number' => 5,
		'error' => 'y',
		'heading' => ''
	), $atts, 'ckhp-tribe-events' ), EXTR_PREFIX_ALL, 'ckhp' );

	if ( $ckhp_cat ) {
		$ckhp_event_tax = array( 
			array(
				'taxonomy' => 'tribe_events_cat',
				'field' => 'slug',
				'terms' => $ckhp_cat
			) 
		);
	}

	$posts = tribe_get_events(apply_filters('tribe_events_list_widget_query_args', array(
			'eventDisplay' => 'upcoming',
			'posts_per_page' => $number,
			'tax_query'=> $ckhp_event_tax
	)));
	
	if ( $posts && !$no_upcoming_events) {

		
		foreach( $posts as $post ) :
			setup_postdata( $post );
			

			
			
			
			$time_format = get_option( 'time_format', TribeDateUtils::TIMEFORMAT );
			$time_range_separator = tribe_get_option( 'timeRangeSeparator', ' - ' );

			$start_datetime = tribe_get_start_date();
			$start_date = tribe_get_start_date( null, false );
			$start_time = tribe_get_start_date( null, false, $time_format );
			$start_ts = tribe_get_start_date( null, false, TribeDateUtils::DBDATEFORMAT );

			$end_datetime = tribe_get_end_date();
			$end_date = tribe_get_end_date( null, false );
			$end_time = tribe_get_end_date( null, false, $time_format );
			$end_ts = tribe_get_end_date( null, false, TribeDateUtils::DBDATEFORMAT );

			$output .= ' <div class="event">';
					$output .= '<div class="event-inner">';
						$output .= '<div class="icon">';
						$output .= '	<i class="fa fa-3x fa-pencil"></i>';
						$output .= '</div>';
						
						$output .= '<div class="description">';
							$output .= '<h3><a class="black" style="color:#333;" href="' . tribe_get_event_link() . '" role="button">' . get_the_title() . '</a></h3>';
							$output .= '<p>' . substr(get_the_excerpt(), 0,70) . '</p>';
							$output .= '<span class="details"><i class="fa fa-lg fa-clock-o"></i> ' . $start_date . ' </span>';
							$output .= '<span class="details"><i class="fa fa-lg fa-clock-o"></i> ' . esc_html( $end_time ). '</span>';
						$output .= '</div>';
					$output .= '</div>';
				$output .= '</div>';
			
	
			
		endforeach;
		
	} else { //No Events were Found
		$output .= ( $ckhp_error == 'y' ? '<p>' . translate( 'There are no upcoming events at this time.', 'tribe-events-calendar' ) . '</p>' : '' ) ;
	} // endif

	
	wp_reset_query();
	return $output;
}
add_shortcode('events_slider', 'ckhp_get_tribe_events'); // link new function to shortcode name

/*-----------------------------------------------------------------------------------*/
/*	zakat sponsor
/*-----------------------------------------------------------------------------------*/

function zakat_sponsor_container( $atts, $content = null ) {	
    extract( shortcode_atts(array( 
       "title"  => ''
    ), $atts) ); 
  
   return '      <div class="col-lg-8 col-lg-offset-2 text-center">
					<h3>'.$title.'</h3>
					 <div class="partners">
				 '. do_shortcode($content) . '      
				</div>
				</div>
				  '; 
}

add_shortcode('sponsor_container', 'zakat_sponsor_container');

/*-----------------------------------------------------------------------------------*/
/*	zakat sponsor
/*-----------------------------------------------------------------------------------*/

function zakat_sponsor( $atts, $content = null ) {	
    extract( shortcode_atts(array( 
       "img"  => ''
    ), $atts) ); 
  
   return '      <img class="img-responsive" src="'.$img.'" alt="sponsor">
				  '; 
}

add_shortcode('sponsor', 'zakat_sponsor');

/*-----------------------------------------------------------------------------------*/
/*	Latest Blog
/*-----------------------------------------------------------------------------------*/

function onepager_blog($atts){
	extract(shortcode_atts(array(
       	'posts'      => '4',
       	'categories' => 'all',
		'columns'  =>  '4',
		'excerpt_size' => '25'
    ), $atts));
    
    global $post;
	$blog_post_type = '';

	$args = array(
		'post_type' => 'post',
		'posts_per_page' => $posts,
		'order'          => 'DESC',
		'orderby'        => 'date',
		'post_status'    => 'publish'
    );
    
    if($categories != 'all'){
    	
    	// string to array
    	$str = $categories;
    	$arr = explode(',', $str);
    	//var_dump($arr);
    	
		$args['tax_query'][] = array(
			'taxonomy' 	=> 'category',
			'field' 	=> 'slug',
			'terms' 	=> $arr
		);
	}

    query_posts( $args );
    $out = '';
    
		if($columns == '3'){
			$return = 'one_third';
			$image_grid = 'span4';
		}
		elseif($columns == '2'){
			$return = 'one_half';
			$image_grid = 'span6';
		}
		else{
			$return = 'one_fourth';
			$image_grid = 'span3';
		}
		
		
   
$out .= ' <div class="news">';
	if( have_posts() ) :
	$count = 0;

    		
		
		while ( have_posts() ) : the_post();
		$count++;

	
			

			if ( has_post_thumbnail()) {
			

			$out .= ' <figure class="news-effect">'; 
			$blog_thumbnail= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), $image_grid );
			
			$out .= '<img src="'.$blog_thumbnail[0].'" alt="' . get_the_title() . '" />';
			
            $out .= '  <figcaption>';
				$out .= '<h3>' . get_the_title() . '</h3>';
				$out .= ' <p>'.ninezakat_limit_words(get_the_excerpt(), $excerpt_size).'</p>';
				$out .= '  <i class="fa fa-2x fa-external-link"></i>';
				$out .= '  <a class="popup-html" href="'.get_permalink().'">' . get_the_title() . '</a>';
				$out .= ' <span class="date"><i class="fa fa-lg fa-clock-o"></i> '.get_the_time(' F, Y').'</span>';				
			$out .= '  <figcaption>';
			$out .= '</figure>';
			}
 
			
 
		endwhile;
		
		$out .='</div>';
		
		 wp_reset_query();
	
	endif;

	return $out;
}
add_shortcode('blog', 'onepager_blog');


?>