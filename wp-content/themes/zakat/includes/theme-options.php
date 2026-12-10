<?php
/**
 * Initialize the custom theme options.
 */
add_action( 'admin_init', 'custom_theme_options' );

/**
 * Build the custom settings & update OptionTree.
 */
function custom_theme_options() {
  /**
   * Get a copy of the saved settings array. 
   */
  $saved_settings = get_option( 'option_tree_settings', array() );
  
  /**
   * Custom settings array that will eventually be 
   * passes to the OptionTree Settings API Class.
   */
  $custom_settings = array( 
    'contextual_help' => array( 
      'sidebar'       => ''
    ),
    'sections'        => array(
	 array(
        'id'          => 'copyright',
        'title'       => 'Frontpage events map country'
      ),
    
	 array(
        'id'          => 'changelog',
        'title'       => 'Changelog'
      ),
    
    ),
    'settings'        => array( 
	
	 array(
		  'label'       => __( 'Frontpage world map options', 'theme-text-domain' ),
		  'id'          => 'mapsdisable',
		  'desc'        => __( '<b>If you do not use world map, please select no.</b>', 'theme-text-domain' ),
		  'std'         => '1',
		  'section'     => 'copyright',
		  'type'        => 'select',
		  'choices'     => array(
			
			array(
			  'value'       => '1',
			  'label'       => 'yes'
			),
			array(
			  'value'       => '2',
			  'label'       => 'no'
			)
		  )
		),
	
	   array(
			'id'          => 'mapscodes',
			'label'       => 'Insert your country codes',
			'desc'        => 'Insert your country codes. Example : SRY , TUR, UGA. https://countrycode.org/',
			'std'         => '',
			'type'        => 'list-item',
			'section'     => 'copyright',
			'rows'        => '',
			'post_type'   => '',
			'taxonomy'    => '',
			'min_max_step'=> '',
			'class'       => '',
			'condition'   => '',
			'operator'    => 'and',
			'settings'    => array( 
			  
			  array(
				'id'          => 'link_title',
				'label'       => 'Insert your country codes',
				'desc'        => 'Insert your country codes. Example : SRY , TUR, UGA. https://countrycode.org/',
				'std'         => '',
				'type'        => 'text',
				'rows'        => '',
				'post_type'   => '',
				'taxonomy'    => '',
				'min_max_step'=> '',
				'class'       => ''
			  )
			)
		  ),
		  
		   array(
			'id'          => 'mapdefaultcolor',
			'label'       => 'Country default color',
			'desc'        => 'Select Country default color',
			'std'         => '',
			'type'        => 'colorpicker',
			'section'     => 'copyright',
			'rows'        => '',
			'post_type'   => '',
			'taxonomy'    => '',
			'min_max_step'=> '',
			'class'       => '',
			'condition'   => '',
			'operator'    => 'and'
		  ),
		  
		   array(
			'id'          => 'mapcolor',
			'label'       => 'Country fill color',
			'desc'        => 'Select Country fill color',
			'std'         => '',
			'type'        => 'colorpicker',
			'section'     => 'copyright',
			'rows'        => '',
			'post_type'   => '',
			'taxonomy'    => '',
			'min_max_step'=> '',
			'class'       => '',
			'condition'   => '',
			'operator'    => 'and'
		  ),
		  
		   array(
        'id'          => 'krown_changelog',
        'label'       => 'Changelog', 'krown',
        'desc'        => '<li><ul>

<li><strong>5.0 - 17/10/2015</strong></li>
<br>
<li>Changed</li>
<br>~ footer.php<br><br>
<br><br>
<li><strong>4.9 - 14/10/2015</strong></li>
<br>
<li>Added</li>
<br>~ Updated program, stories, services and events shortcodes - Added new options
<br>~ Added services box color options
<br>~ Added events shortcode options
<br>
<li>Changed</li>
<br>~ functions.php
<br>~ includes\visualcomposer\agen_shortcodes_list.php
<br>~ includes\visualcomposer\agen_shortcodes.php
<br>~ footer.php
<br>~ page_header.php
<br>~ menu_section.php
<br>
<br>
<br>
<li>Fixed</li>
<br>~ 1 jquery problem
<br>~ services box color options
<br>~ events shortcode options
<br>~ updated revslider
<br>~ Visual composer frontend working now ( frontpage created by pages so you cant use on frontpage)
<br><br>
<li><strong>4.8</strong></li>
<br>
<br>
<br>
<li>Added</li>

<br>~ Demo data
<br>~ Project post type plugin
<br>~ project-page.php
<br>~ single-project.php
<br>~ Project post type shortcode
<br>~ Project and program post type icon list with selectbox ( please update your programs when you use this update)
<br>~ New sidebar option on the customizer
<br>~ Footer link color option on the customizer
<br>~ New javascript code block for project shortcode
<br>~ New sections for onepage sections
<br>
<br>
<li>Changed</li>

<br>~ functions.php
<br>~ includes\visualcomposer\agen_shortcodes_list.php
<br>~ includes\visualcomposer\agen_shortcodes.php
<br>~ includes\metaboxes.php
<br>~ includes\extras.php
<br>~ js\main-options.js
<br>~ frontpage.php
<br>
<br>
<li>Fixed</li>
<br>~ Program and stories shortcode background image problem ( please check your these pages 
<br>~ after update. Also added more options for shortcodes )
<br>~ Footer link color problem
<br>~ Project post type added
<br>~ Program + stories and project post content type updated. You can use gallery video and 
<br>~ audio post types.
<br>~ Updated revslider + visual composer 
<br><br>
<li><strong>4.7</strong></li>
<br>
<br>
<li>Added</li>
<br>~ Added visual composer plugin
<br>~ Added Price table manager plugin
<br>~ Added for visual builder frontpage page type
<br>
<br>
<li>Changed</li>
<br>~ style.css
<br>~ function.php

<li>Please read documentation for how to use visual page builder on the frontpage.</li>
</ul>',
        'std'         => '',
        'type'        => 'textblock',
        'section'     => 'changelog',
        'rows'        => '',
        'post_type'   => '',
        'taxonomy'    => '',
        'class'       => ''
      ),
		  
    )
  );
  
  /* allow settings to be filtered before saving */
  $custom_settings = apply_filters( 'option_tree_settings_args', $custom_settings );
  
  /* settings are not the same update the DB */
  if ( $saved_settings !== $custom_settings ) {
    update_option( 'option_tree_settings', $custom_settings ); 
  }
  
}