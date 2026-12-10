<?php

/*-----------------------------------------------------------------------------------*/
/*	programs
/*-----------------------------------------------------------------------------------*/

function zakat_vc_project($atts){
	extract(shortcode_atts(array(
		'css'      		=> '',
       	'readmore'      => 'default',
       	'readbuttonlink'      => '',
       	'orders'      => 'DESC',
       	'orderbys'      => 'date',
       	'heading'      => '',
       	'slogan'      => '',
       	'backgroundcolor'      => '',
       	'sectionid'      => '',
       	'post_number'      => '4',
       	'project_category' => 'all',
		'agen_img'      => '',
		'p_section_bg'      => '',
		'p_color_title'      => '',
		'p_color_bg'      => '',
		'p_color_i_c'      => '',
		'p_color_i_bg'      => '',
		'p_color_desc'      => '',
		'p_color_heading'      => '',
		'p_color_button_bg'      => '',
		'p_color_button_c'      => '',
		'p_color_span'      => ''
		
    ), $atts));
	$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

    global $post;
	
	$args = array(
		'post_type' => 'project',
		'posts_per_page' => $post_number,
		'order'          => $orders,
		'orderby'        => $orderbys,
		'post_status'    => 'publish'
    );
    
    if($project_category != 'all'){
    	$str = $project_category;
    	$arr = explode(',', $str);
		$args['tax_query'][] = array(
			'taxonomy' 	=> 'project_category',
			'field' 	=> 'slug',
			'terms' 	=> $arr
		);
	}

    query_posts( $args );
    $out = '';
	$agen_imgs = wp_get_attachment_url( $agen_img, 'large' );
	$out .= '<style>';
	$out .= ' .programSection#'. esc_attr($sectionid) . ' {
    background: linear-gradient( rgba(250, 196, 43, 0.60), rgba(250, 196, 43, 0.60) ), url('. esc_url($agen_imgs) . ');
	background-repeat: no-repeat;
	background-size: cover;
	-webkit-background-size: cover;
	-moz-background-size: cover;
	}
	.programSection#'. esc_attr($sectionid) . ' { background-color: '. esc_html($p_section_bg) . '; }
	.programSection#'. esc_attr($sectionid) . ' h2,.programSection#'. esc_attr($sectionid) . ' p { color: '. esc_html($p_color_title) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program { background-color: '. esc_html($p_color_bg) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program .icon { color: '. esc_html($p_color_i_c) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program .icon { background-color: '. esc_html($p_color_i_bg) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program h3 { color: '. esc_html($p_color_heading) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program p { color: '. esc_html($p_color_desc) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program .button { background-color: '. esc_html($p_color_button_bg) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program .button { color: '. esc_html($p_color_button_c) . '; }
	.programSection#'. esc_attr($sectionid) . ' .owl-controls .owl-page span { background-color: '. esc_html($p_color_span) . '; }
	
	';
	$out .= '</style>';
	
	$out .= ' <section id="'. esc_attr($sectionid) . '"  class="programSection '. esc_attr($css_class) . '">';
	$out .= '<div class="container">';
	$out .= '<div class="row">';
	$out .= ' <div class="col-lg-12">';
	$out .= '  <h2 class="uppercase">'. esc_attr($heading) . '</h2>';
	$out .= '<p class="lead uppercase">'. esc_attr($slogan) . '</p>';
	$out .= '</div>';
	$out .= ' <div class="col-lg-12 projectsSection">';
	if( have_posts() ) :
	$count = 0;
		while ( have_posts() ) : the_post();
		$count++;
			$out .= '<div class="program">'; 
			$blog_thumbnail= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'blog' );
			$out .= '	<img class="img-responsive" src="'.$blog_thumbnail[0].'" alt="' . get_the_title() . '">'; 
			  $out .= '  <div class="inner-p">'; 
			  if(get_post_meta( get_the_ID(), 'rnr_program_icon', true )){
						$out .= '<div class="icon">'; 
						$out .= '<i class="fa fa-3x '.get_post_meta( get_the_ID(), 'rnr_program_icon', true ).'"></i>'; 
						$out .= ' </div>'; 
				   }
				$out .= '<h3 class="uppercase">' . get_the_title() . '</h3>'; 
				$out .= ' <p>' . substr(get_the_excerpt(), 0,330) . '</p>'; 
				if ($readmore == 'default'){
				   $out .= ' <a class="button button-light" href="'.get_permalink().'">'. esc_html__('Read More','zakat').'</a>'; 
				   } else { 
				   $out .= ' <a class="button button-light" href="'.get_permalink().'">'.$readbuttonlink.'</a>'; 
				   }			  $out .= '  </div>'; 
			$out .= ' </div>'; 
		endwhile;
			$out .= '</div>'; // end row
			 $out .= ' </div>';
           $out .= '  </div>';
       $out .= '  </section>';
	 wp_reset_query();
	endif;

	return $out;
}
add_shortcode('vc_project', 'zakat_vc_project');



/*-----------------------------------------------------------------------------------*/
/*	price table
/*-----------------------------------------------------------------------------------*/

function agenprice_table($atts){
	extract(shortcode_atts(array(
       	'post_number'      => '',
		'css'      		=> '',
       	'price_category' => 'all',
		'sectionid' => '',
		'heading' => '',
		'slogan' => ''
    ), $atts));
    
    global $post;
	$blog_post_type = '';
	$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

	$args = array(
		'post_type' => 'price',
		'posts_per_page' => $post_number,
		'order'          => 'DESC',
		'orderby'        => 'date',
		'post_status'    => 'publish'
    );
    
    if($price_category != 'all'){
    	
    	// string to array
    	$str = $price_category;
    	$arr = explode(',', $str);
    	//var_dump($arr);
    	
		$args['tax_query'][] = array(
			'taxonomy' 	=> 'price_category',
			'field' 	=> 'slug',
			'terms' 	=> $arr
		);
	}

    query_posts( $args );

    $output = '';
	$output .= '<section id="'. esc_attr($sectionid) . '" class="centered '. esc_attr($css_class) . '">';
	$output .= '<div class="row">';
		$output .= '<h2 class="uppercase">'. esc_attr($heading) . '</h2>';
		$output .= '<p class="lead uppercase">'. esc_attr($slogan) . '</p> ';
	$output .= '</div>';
	$output .= '<div class="box-grey">';
	$output .= '<div class="wrapper padding-all">';
				
	if( have_posts() ) :
	$count = 0;
	
		$output .= '<div class="row margin-none price-table">';
		 
		while ( have_posts() ) : the_post();
		$count++;
			$output .='<div class="col-md-3 col-sm-6 col-xs-12 padding-none">';
			
			$best = get_post_meta( get_the_ID(), 'rnr_best', true );
		
			
			if($best == 'yes') { 
			$output .='<div class="table-item active">';
			}else {
			$output .='<div class="table-item ">';
			}
					$output .='<div class="table-header">';
					if(get_post_meta( get_the_ID(), 'rnr_table_name', true )){
					$output .= '<div class="header-title">'.get_post_meta( get_the_ID(), 'rnr_table_name', true ).'</div>';
					}
					$output .='	<div class="header-price">';
						if(get_post_meta( get_the_ID(), 'rnr_table_price', true )){
						$output .='	'.get_post_meta( get_the_ID(), 'rnr_table_price', true ).'';
						}
						if(get_post_meta( get_the_ID(), 'rnr_table_time', true )){
							$output .='<small>/ '.get_post_meta( get_the_ID(), 'rnr_table_time', true ).'</small>';
						}
						if(get_post_meta( get_the_ID(), 'rnr_table_desc', true )){
							$output .='<p>'.get_post_meta( get_the_ID(), 'rnr_table_desc', true ).'</p>';
						}
						$output .='</div>';
					$output .='</div>';
					$output .='<div class="table-content">';
					
					$contents = get_post_meta( get_the_ID(), 'rnr_features_list_bold', true );
					$socialurl = get_post_meta( get_the_ID(), 'rnr_features_list', true );
					
					if($contents) {
						$output .='<ul class="team-social">';
							foreach (array_combine($contents, $socialurl) as $content => $url)
							   { 
								$output .='	<li>';
									if($url != '') {  $output .='	<b>'.$url.'</b> ';}  
									if($content != '') {  $output .=''.$content.''; }
								$output .='	</li>';
							   } 
						$output .= '</ul>';
					}
				   
					$output .='</div>';
					if(get_post_meta( get_the_ID(), 'rnr_table_link', true )){
						$output .='<div class="table-footer">';
						$output .='<a href="'.get_post_meta( get_the_ID(), 'rnr_table_link', true ).'" class="btn btn-default uppercase">';
						$output .=''.get_post_meta( get_the_ID(), 'rnr_table_link_text', true ).'';
						$output .='</a>';
						$output .='</div>';
					}
				$output .='</div>';
			$output .='</div>';
	
		endwhile;
		
		$output .='</div>';
		$output .='</div>';
		$output .='</div>';
		$output .='</section>';
		
		wp_reset_postdata();
	
	endif;

	return $output;
}
add_shortcode('pricetable', 'agenprice_table');


/*-----------------------------------------------------------------------------------*/
/*	programs
/*-----------------------------------------------------------------------------------*/

function zakat_vc_program($atts){
	extract(shortcode_atts(array(
		'css'      		=> '',
       	'readmore'      => 'default',
       	'readbuttonlink'      => '',
       	'orders'      => 'DESC',
       	'orderbys'      => 'date',
       	'heading'      => '',
       	'slogan'      => '',
       	'backgroundcolor'      => '',
       	'sectionid'      => '',
       	'post_number'      => '4',
       	'program_category' => 'all',
		'agen_img'      => '',
		'p_section_bg'      => '',
		'p_color_title'      => '',
		'p_color_bg'      => '',
		'p_color_i_c'      => '',
		'p_color_i_bg'      => '',
		'p_color_desc'      => '',
		'p_color_heading'      => '',
		'p_color_button_bg'      => '',
		'p_color_button_c'      => '',
		'p_color_span'      => ''
		
    ), $atts));
    
    global $post;
	$blog_post_type = '';
	$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

	$args = array(
		'post_type' => 'program',
		'posts_per_page' => $post_number,
		'order'          => $orders,
		'orderby'        => $orderbys,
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
		$agen_imgs = wp_get_attachment_url( $agen_img, 'large' );
				
	$out .= '<style>';
	$out .= ' .programSection#'. esc_attr($sectionid) . ' {
    background: linear-gradient( rgba(250, 196, 43, 0.60), rgba(250, 196, 43, 0.60) ), url('. esc_url($agen_imgs) . ');
	background-repeat: no-repeat;
	background-size: cover;
	-webkit-background-size: cover;
	-moz-background-size: cover;
	}
	.programSection#'. esc_attr($sectionid) . ' { background-color: '. esc_html($p_section_bg) . '; }
	.programSection#'. esc_attr($sectionid) . ' h2,.programSection#'. esc_attr($sectionid) . ' p { color: '. esc_html($p_color_title) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program { background-color: '. esc_html($p_color_bg) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program .icon { color: '. esc_html($p_color_i_c) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program .icon { background-color: '. esc_html($p_color_i_bg) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program h3 { color: '. esc_html($p_color_heading) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program p { color: '. esc_html($p_color_desc) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program .button { background-color: '. esc_html($p_color_button_bg) . '; }
	.programSection#'. esc_attr($sectionid) . ' .program .button { color: '. esc_html($p_color_button_c) . '; }
	.programSection#'. esc_attr($sectionid) . ' .owl-controls .owl-page span { background-color: '. esc_html($p_color_span) . '; }
	
	';
	$out .= '</style>';
	
	$out .= ' <section id="'. esc_attr($sectionid) . '"  class="programSection '. esc_attr($css_class) . '">';
	$out .= '<div class="container">';
	$out .= '<div class="row">';
	$out .= ' <div class="col-lg-12">';
	$out .= '  <h2 class="uppercase">'. esc_attr($heading) . '</h2>';
	$out .= '<p class="lead uppercase">'. esc_attr($slogan) . '</p>';
	$out .= '</div>';
	$out .= ' <div class="col-lg-12 programsSection">';
	if( have_posts() ) :
	$count = 0;
		while ( have_posts() ) : the_post();
		$count++;
			$out .= '<div class="program">'; 
			$blog_thumbnail= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'blog' );
			$out .= '	<img class="img-responsive" src="'.$blog_thumbnail[0].'" alt="' . get_the_title() . '">'; 
			  $out .= '  <div class="inner-p">'; 
			  if(get_post_meta( get_the_ID(), 'rnr_program_icon', true )){
						$out .= '<div class="icon">'; 
						$out .= '<i class="fa fa-3x '.get_post_meta( get_the_ID(), 'rnr_program_icon', true ).'"></i>'; 
						$out .= ' </div>'; 
				   }
				$out .= '<h3 class="uppercase">' . get_the_title() . '</h3>'; 
				$out .= ' <p>' . substr(get_the_excerpt(), 0,330) . '</p>'; 
				if ($readmore == 'default'){
				   $out .= ' <a class="button button-light" href="'.get_permalink().'">'. esc_html__('Read More','zakat').'</a>'; 
				   } else { 
				   $out .= ' <a class="button button-light" href="'.get_permalink().'">'.$buttonlink.'</a>'; 
				   }
			  $out .= '  </div>'; 
			$out .= ' </div>'; 
		endwhile;
			$out .= '</div>'; // end row
			 $out .= ' </div>';
           $out .= '  </div>';
       $out .= '  </section>';
	 wp_reset_query();
	endif;

	return $out;
}
add_shortcode('vc_program', 'zakat_vc_program');


/*-----------------------------------------------------------------------------------*/
/*	zakat services container
/*-----------------------------------------------------------------------------------*/

function zakat_vc_services_container( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "sectionid"      => '',
		'css'      		=> '',
        "heading"      => '',
        "slogan"   => ''
    ), $atts) ); 
		$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

    $out = '';
	$out .= '  <section id="'. esc_attr($sectionid) . '" class="'. esc_attr($css_class) . '">';
	$out .= ' <div class="container">';
	$out .= '  <div class="row">';
	$out .= ' <div class="col-lg-12">';
	$out .= '  <h2 class="uppercase">'. esc_attr($heading) . '</h2>';
	$out .= '<p class="lead uppercase">'. esc_attr($slogan) . '</p>';
	$out .= '  </div>';
	$out .= '  <div id="services" class="col-lg-12">';
	$out .= ''. do_shortcode($content) . '';  
	$out .= ' </div>';
	$out .= ' </div>';
	$out .= ' </div>';
	$out .= ' </section>';
	return $out;	
		   
}

add_shortcode('vc_services_container', 'zakat_vc_services_container');

/*-----------------------------------------------------------------------------------*/
/*	zakat services
/*-----------------------------------------------------------------------------------*/

function zakat_vc_services_item( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "boxid"      => '',
        "icon"      => '',
        "heading"      => '',
        "description"   => '',
        "buttontext"  => '',
        "buttonlink"  => '',
        "box_bg"  => '',
        "icon_color"  => '',
        "heading_color"  => '',
        "description_color"  => '',
        "button_bg"  => '',
        "button_visiblity"  => '',
        "button_color"  => '',
        "box_bg_hover"  => ''
    ), $atts) ); 
	
    $out = '';
	
		
	$out .= '<style>';
	$out .= '
	.service-box-'.$boxid.' { background-color: '. esc_html($box_bg) . '; }
	.service.service-box-'.$boxid.' i.fa { color: '. esc_html($icon_color) . '; }
	.service.service-box-'.$boxid.' h3 { color: '. esc_html($heading_color) . '; }
	.service.service-box-'.$boxid.' p { color: '. esc_html($description_color) . '; }
	.service.service-box-'.$boxid.' .button { background-color: '. esc_html($button_bg) . '; }
	.service.service-box-'.$boxid.' .button { color: '. esc_html($button_color) . '; }
	.service.service-box-'.$boxid.':hover  { background-color: '. esc_html($box_bg_hover) . '; }';
	
	
	if($button_visiblity != '2'){ $out .= ' .service .button {opacity: 1 !important;} '; }
	
	
	$out .= '</style>';
	
	$out .= '<div class="service service-box-'.$boxid.'">';
	 if($icon != ''){ $out .= '<i class="fa fa-3x fa-'.$icon.'"></i>';  }
	  if($heading != ''){ 	$out .= '<h3 class="uppercase">'.$heading.'</h3>';   }
	$out .= '<p>'.$description.'</p>';
	if($buttontext != ''){ $out .= '<a class="button button-dark" href="'.$buttonlink.'">'.$buttontext.'</a>'; }
	$out .= '</div>';
	return $out;	

}

add_shortcode('vc_services_item', 'zakat_vc_services_item');

/*-----------------------------------------------------------------------------------*/
/*	zakat services container
/*-----------------------------------------------------------------------------------*/

function zakat_vc_counter_container( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
		'css'      		=> '',
    ), $atts) ); 
	
	$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

    $out = '';
		$out .= ' <div id="milestone" class="milestone '. esc_attr($css_class) . '">';
		 $out .= '<div class="container">';
			 $out .= '<div class="row">';
				 $out .= '<div class="col-lg-8 col-lg-offset-2 text-center">';
					$out .= ' <div class="row">';
					
					   $out .= ''. do_shortcode($content) . '';  
					
					$out .= ' </div>';
				 $out .= '</div>';
			 $out .= '</div>';
		$out .= ' </div>';
		$out .= '</div>';
	return $out;	
}

add_shortcode('vc_counter_container', 'zakat_vc_counter_container');

/*-----------------------------------------------------------------------------------*/
/*	zakat milestone
/*-----------------------------------------------------------------------------------*/

function zakat_vc_milestone( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "data"      => '',
        "dataspeed"   => '',
        "heading"   => '',
        "icon"   => ''
    ), $atts) ); 
	
	$out = '';
		$out .= '<div class="fact col-xs-12 col-md-3 col-lg-3">';
			$out .= '<p class="timer" data-to="'.$data.'" data-speed="'.$dataspeed.'"></p>';
			$out .= '<p>'.$heading.'</p>';
			$out .= '<i class="fa fa-2x fa-'.$icon.'"></i>';
		$out .= '</div>';
	return $out;	
}

add_shortcode('vc_milestone', 'zakat_vc_milestone');

/*-----------------------------------------------------------------------------------*/
/*	programs
/*-----------------------------------------------------------------------------------*/

function zakat_vc_stories( $atts, $content = null ) {	
	extract(shortcode_atts(array(
	'readmore'      => 'default',
	'readbuttonlink'      => '',
	'css'      		=> '',
	'program_category' => 'all',
	'sectionid'      => '',
	'heading'      => '',
	'slogan'   => '',
	'donateheading'   => '',
	'total'   => '',
	'progress'   => '',
	'image_grid' => '',
	'description'      => '',
	'buttontext'  => '',
	'buttonlink'  => '',
	'backgroundcolor'      => '',
	'agen_img'      => '',
	'orders'      => 'DESC',
	'orderbys'      => 'date',
	'post_number'      => '4',
	'program_category' => 'all',
	'agen_img'      => '',
	'p_section_bg'      => '',
	'p_color_title'      => '',
	'p_color_bg'      => '',
	'p_color_i_c'      => '',
	'p_color_i_bg'      => '',
	'p_color_desc'      => '',
	'p_color_heading'      => '',
	'p_color_button_bg'      => '',
	'p_color_button_c'      => '',
	'p_color_span'      => '',
	'p_color_progress_bg'      => '',
	'p_color_donate_b_bg'      => '',
	'p_color_donate_b_color'      => ''
    ), $atts));

	$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

	$args = array(
		'post_type' => 'stories',
		'posts_per_page' => $post_number,
		'order'          => $orders,
		'orderby'        => $orderbys,
		'post_status'    => 'publish'
    );
    
    if($program_category != 'all'){
    	$str = $program_category;
    	$arr = explode(',', $str);
		$args['tax_query'][] = array(
			'taxonomy' 	=> 'stories-category',
			'field' 	=> 'slug',
			'terms' 	=> $arr
		);
	}

    query_posts( $args );
	$agen_imgs = wp_get_attachment_url( $agen_img, 'large' );
    $out = '';

	$out .= '<style scoped>';
		$out .= ' .storiesSection#'. esc_attr($sectionid) . ' {
		background:  url('. esc_url($agen_imgs) . ');
		background-repeat: no-repeat;
			background-position: right bottom;
		}
		
		.storiesSection#'. esc_attr($sectionid) . ' { background-color: '. esc_html($p_section_bg) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' h2,.storiesSection#'. esc_attr($sectionid) . ' p { color: '. esc_html($p_color_title) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .story { background-color: '. esc_html($p_color_bg) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .story .icon { color: '. esc_html($p_color_i_c) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .story .icon { background-color: '. esc_html($p_color_i_bg) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .story h3 { color: '. esc_html($p_color_heading) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .story p { color: '. esc_html($p_color_desc) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .story .button { background-color: '. esc_html($p_color_button_bg) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .story .button { color: '. esc_html($p_color_button_c) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .owl-controls .owl-page span { background-color: '. esc_html($p_color_span) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' #donate .progress-bar { background-color: '. esc_html($p_color_progress_bg) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .button-dark { background-color: '. esc_html($p_color_donate_b_bg) . '; }
		.storiesSection#'. esc_attr($sectionid) . ' .button-dark { color: '. esc_html($p_color_donate_b_color) . '; }
		';
	
	$out .= '</style>';
	
	$out .= '  <section id="'. esc_attr($sectionid) . '" class="storiesSection '. esc_attr($css_class) . '" style="background-color: '. esc_attr($backgroundcolor) . ';">';
	$out .= ' <div class="container">';
	$out .= '  <div class="row">';
	$out .= ' <div class="col-lg-12">';
	if($heading != ''){    $out .= '  <h2 class="uppercase">'. esc_attr($heading) . '</h2>'; }
	if($slogan != ''){	$out .= '<p class="lead uppercase">'. esc_attr($slogan) . '</p>'; }
	$out .= '  </div>';
	$out .= ' <div class="col-lg-12 storiesCarousel">'; 
	
	if( have_posts() ) :
	$count = 0;
	while ( have_posts() ) : the_post();
	$count++;
			
		$out .= '<div class="story">'; 
		$blog_thumbnail= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'blog' );
		
		$out .= '	<img class="img-responsive" src="'.$blog_thumbnail[0].'" alt="' . get_the_title() . '">'; 
		  $out .= '  <div class="inner-p">'; 
		  if(get_post_meta( get_the_ID(), 'rnr_stories_icon', true )){
					$out .= '<div class="icon">'; 
					$out .= '<i class="fa fa-2x fa-'.get_post_meta( get_the_ID(), 'rnr_stories_icon', true ).'"></i>'; 
					$out .= ' </div>'; 
			   }
				$out .= '<h3 class="uppercase">' . get_the_title() . '</h3>'; 
			   $out .= ' <p>' . substr(get_the_excerpt(), 0,330) . '</p>'; 
			   if ($readmore == 'default'){
			   $out .= ' <a class="button button-light" href="'.get_permalink().'">'. esc_html__('Read More','zakat').'</a>'; 
			   } else { 
			   $out .= ' <a class="button button-light" href="'.get_permalink().'">'.$readbuttonlink.'</a>'; 
			   }
		  $out .= '  </div>'; 
		$out .= ' </div>'; 
	endwhile;
	wp_reset_query();
	endif;
	
	$out .= '</div>'; 
	
		$out .= ' <div class="col-lg-7">'; 
			$out .= '<div id="donate">'; 
				if ($donateheading != ''){ $out .= '<p class="lead uppercase">'.$donateheading.'</p>'; }
				if ($total != ''){ $out .= '<span class="pledged">'.$total.'</span>'; }

				if ($progress != ''){
				 $out .= '<div class="progress">'; 
					 $out .= '<div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: '.$progress.'%;">'; 
						 $out .= '<span class="sr-only">'.$progress.'% Complete</span>'; 
					 $out .= '</div>'; 
				 $out .= '</div>'; 
				}
				 
			$out .= '</div>'; 
		$out .= '</div>'; 

		$out .= ' <div class="col-lg-5 text-right">'; 
			if ($description != ''){ $out .= '<p class="lead text-right">'.$description.'</p>'; }
			if ($buttonlink != ''){  $out .= ' <a class="button button-big button-dark" href="'.$buttonlink.'">'.$buttontext.'</a>'; }
		$out .= '</div>'; 
		$out .= '</div>'; 
	$out .= '</div>'; 
	$out .= ' </section>'; 

	return $out;
}
add_shortcode('vc_stories', 'zakat_vc_stories');

/*-----------------------------------------------------------------------------------*/
/*	zakat gallery
/*-----------------------------------------------------------------------------------*/

function zakat_vc_gallery_contaniner( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
        "sectionid"      => '',
		'css'      		=> '',
    ), $atts) ); 
		$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

	$out = '';
		
			$out .= ' <div id="'. esc_attr($sectionid) . '" class="gallery '. esc_attr($css_class) . '">'; 
             $out .= ''. do_shortcode($content) . '';  
           $out .= '  </div>'; 
			return $out;  
}

add_shortcode('vc_gallery_contaniner', 'zakat_vc_gallery_contaniner');

/*-----------------------------------------------------------------------------------*/
/*	zakat gallery
/*-----------------------------------------------------------------------------------*/

function zakat_vc_gallery_image( $atts, $content = null ) {	
    extract( shortcode_atts(array(       
       
        "title"  => '',
        "zakat_gallerymini_img"  => '',
        "zakat_gallery_img"  => '',
        "description"  => ''
    ), $atts) ); 
	
	$out = '';
	
	
		$zakat_gallerymini = wp_get_attachment_url( $zakat_gallery_img, 'gallerymini' );
		$zakat_gallery = wp_get_attachment_url( $zakat_gallery_img, 'gallery' );
			$out .= ' <div class="wrap">'; 
              $out .= '   <a class="image-link" href="'. esc_url($zakat_gallery) . '"   title="<h4>'.$title.'</h4>'.$description.'">'; 
                   $out .= '  <img class="img-responsive" src="'. esc_url($zakat_gallerymini) . '" alt="">'; 
                    $out .= ' <div class="plus"></div>'; 
               $out .= '  </a>'; 
           $out .= '  </div>'; 
			return $out;  
}

add_shortcode('vc_gallery_image', 'zakat_vc_gallery_image');

/*-----------------------------------------------------------------------------------*/
/*	Latest Blog
/*-----------------------------------------------------------------------------------*/

function zakat_vc_blog($atts){
	extract(shortcode_atts(array(
       	'sectionid'      	=> '',
		'css'      			=> '',
       	'heading'     		=> '',
       	'slogan'      		=> '',
       	'posts'      		=> '5',
       	'post_types'      	=> 'post',
       	'categories' 		=> 'all',
		'columns'  			=> '4',
		'order'  			=> 'DESC',
		'orderby'  			=> 'date',
		'excerpt_size' 		=> '15'
    ), $atts));
    
	$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

	global $post;
	$args = array(
		'post_type' 	 => $post_types,
		'posts_per_page' => $posts,
		'order'          => $order,
		'orderby'        => $orderby,
		'post_status'    => 'publish'
    );
    
    if($categories != 'all'){
    	$str = $categories;
    	$arr = explode(',', $str);
		$args['tax_query'][] = array(
			'taxonomy' 	=> 'category',
			'field' 	=> 'slug',
			'terms' 	=> $arr
		);
	}
    query_posts( $args );
	
    $out = '';
    $out .= '<section class="'. esc_attr($css_class) . '" id="'. esc_attr($sectionid) . '" style="padding-bottom: 0px;">';
		$out .= '  <div class="container">';
			 $out .= '  <div class="row">';
				$out .= ' <div class="col-lg-12">';
					if($heading != ''){   $out .= '  <h2 class="uppercase">'. esc_attr($heading) . '</h2>'; }
					if($slogan != ''){$out .= '<p class="lead uppercase">'. esc_attr($slogan) . '</p>'; }
				$out .= '  </div>';
			$out .= '  </div>';
		$out .= '  </div>';
				
		$out .= ' <div class="news">';
			if( have_posts() ) :
				$count = 0;
				while ( have_posts() ) : the_post();
				$count++;
				
					if ( has_post_thumbnail()) {
						$out .= ' <figure class="news-effect">'; 
						
						$thumb = get_post_thumbnail_id();
						$img_url = wp_get_attachment_url( $thumb,'full' );
						$image   = aq_resize( $img_url, 700, 320, true, true, true );
						$out .= '<img class="product-gallery-image-single" src="'. esc_url($image) . '" alt="' . get_the_title() . '" />';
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
				wp_reset_query();
			endif;
		$out .='</div>';
	$out .='</section>';
	return $out;
}
add_shortcode('vc_blog', 'zakat_vc_blog');

/*-----------------------------------------------------------------------------------*/
/*	Tribe event
/*-----------------------------------------------------------------------------------*/


function zakat_vc_events_slider( $atts, $content = null ) {	
	
	extract(shortcode_atts(array(
       	'eventslayout'      => '',
		'css'      		=> '',
       	'startdate'      => 'start',
       	'starttime'      => 'start',
       	'sectionid'      => '',
       	'heading'      => '',
       	'rightslogan'      => '',
		'rightheading'      => '',
		'sponsorheading'      => '',
       	'slogan'      => '',
		'thumb_size' => 'gallery',
       	'posts'      => '4',
		'images' => '',
    ), $atts));
	$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ),  $atts );	

	$array_images = explode(",", $images);
	if ( !function_exists( 'tribe_get_events' ) ) {  return; }
	global $wp_query, $tribe_ecp, $post; $output=''; $ckhp_event_tax = '';
	extract( shortcode_atts( array( 
		'cat' => '', 'number' => 5, 'error' => 'y', 'heading' => ''
	), $atts, 'ckhp-tribe-events' ), EXTR_PREFIX_ALL, 'ckhp' );
	if ( $ckhp_cat ) {
	$ckhp_event_tax = array(  array(
	'taxonomy' => 'tribe_events_cat',
	'field' => 'slug',
	'terms' => $ckhp_cat )  ); }
	$posts = tribe_get_events(apply_filters('tribe_events_list_widget_query_args', array(
	'eventDisplay' => 'upcoming',
	'posts_per_page' => $number,
	'tax_query'=> $ckhp_event_tax  )));
	$output .= '<section id="'. esc_attr($sectionid) . '" class="events '. esc_attr($css_class) . '">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';
	$output .= '<div class="col-lg-12">';
	if($heading != ''){	 $output .= '<h2 class="uppercase">'. esc_attr($heading) . '</h2>'; }
	if($slogan  != ''){  $output .= ' <p class="lead uppercase">'. esc_attr($slogan) . '</p>'; }
	$output .= '</div>';
	$output .= ' <div class="col-lg-7">';
	$output .= '<div id="world-map"></div>';
	$output .= ' </div>';
	$contents = get_template_part( 'world-map' );
	$output .= ' <div class="col-lg-5">';
	if($rightheading != ''){  $output .= '<h3>'. esc_attr($rightheading) . '</h3>'; }
	if($rightslogan != ''){  $output .= '<p> '. esc_attr($rightslogan)  . '</p>'; }
	$output .= '<br></br>';

	if ($eventslayout == '1'){
	$output .= '<div id="upcoming-events">';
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
			$output .= ' <div class="event"><div class="event-inner"><div class="icon"><i class="fa fa-3x fa-pencil"></i></div>';
			$output .= '<div class="description">';
			$output .= '<h3><a class="black" style="color:#333;" href="' . tribe_get_event_link() . '" role="button">' . get_the_title() . '</a></h3>';
			$output .= '<p>' . substr(get_the_excerpt(), 0,70) . '</p>';
			if($startdate == 'start'){$output .= '<span class="details"><i class="fa fa-lg fa-clock-o"></i> ' . $start_date . ' </span>'; }
			if($startdate == 'end'){$output .= '<span class="details"><i class="fa fa-lg fa-clock-o"></i> ' . $end_date . ' </span>'; }
			if($starttime == 'start'){$output .= '<span class="details"><i class="fa fa-lg fa-clock-o"></i> ' . esc_html( $start_time ). '</span>'; }
			if($starttime == 'end'){$output .= '<span class="details"><i class="fa fa-lg fa-clock-o"></i> ' . esc_html( $end_time ). '</span>'; }
			$output .= '</div></div></div>'; endforeach; } else { } // endif
	$output .= '</div>';
} else { 
$output .= ''. $content . '';
}
	$output .= '</div>';
	
	
	if ($images != ''){
	$output .= '<div class="col-lg-8 col-lg-offset-2 text-center">';
		$output .= '<h3>'. esc_attr($sponsorheading) . '</h3>';
		$output .= '<div class="partners">';
			
		$array_images = explode(",", $images);
		$i = 0;
			foreach($array_images as $single_image) {
				$img_size = '';
					$img_size = wpb_getImageBySize(array('attach_id' => (int)$single_image, 'thumb_size' => $thumb_size));
					$output .= $img_size['thumbnail'];
				$i++;
			}
			
		$output .= '</div>';
	$output .= '</div>';
	
	}
	
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</section>';
	
	wp_reset_query();
	return $output;
}
add_shortcode('vc_events_slider', 'zakat_vc_events_slider'); 

?>