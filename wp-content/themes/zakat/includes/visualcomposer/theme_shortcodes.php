<?php
// Filter to replace default css class names for vc_row shortcode and vc_column
add_filter( 'vc_shortcodes_css_class', 'custom_css_classes_for_vc_row_and_vc_column', 10, 2 );
function custom_css_classes_for_vc_row_and_vc_column( $class_string, $tag ) {
  if (  $tag == 'vc_row_inner' ) {
    $class_string = str_replace( 'vc_row-fluid', 'container bootstrap', $class_string ); // This will replace "vc_row-fluid" with "my_row-fluid"
  }
  return $class_string; // Important: you should always return modified or original $class_string
}
/*-----------------------------------------------------------------------------------*/
/*	Shortcode Filter
/*-----------------------------------------------------------------------------------*/

vc_remove_element(  "vc_wp_search");
vc_remove_element(  "vc_wp_meta" );
vc_remove_element(  "vc_wp_recentcomments" );
vc_remove_element(  "vc_wp_calendar" );
vc_remove_element(  "vc_wp_pages" );
vc_remove_element(  "vc_wp_tagcloud" );
vc_remove_element(  "vc_wp_custommenu" );
vc_remove_element(  "vc_wp_text" );
vc_remove_element(  "vc_wp_posts" );
vc_remove_element(  "vc_wp_categories" );
vc_remove_element(  "vc_wp_archives" );
vc_remove_element(  "vc_wp_rss" );



function urip_vc_remove_woocommerce() {
    if ( is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
        vc_remove_element( 'woocommerce_cart' );
        vc_remove_element( 'woocommerce_checkout' );
        vc_remove_element( 'woocommerce_order_tracking' );
        vc_remove_element( 'woocommerce_my_account' );
        vc_remove_element( 'recent_products' );
        vc_remove_element( 'featured_products' );
        vc_remove_element( 'product' );
        vc_remove_element( 'products' );
        vc_remove_element( 'add_to_cart' );
        vc_remove_element( 'add_to_cart_url' );
        vc_remove_element( 'product_page' );
        vc_remove_element( 'product_category' );
        vc_remove_element( 'product_categories' );
        vc_remove_element( 'sale_products' );
        vc_remove_element( 'best_selling_products' );
        vc_remove_element( 'top_rated_products' );
        vc_remove_element( 'product_attribute' );
        vc_remove_element( 'related_products' );
    }
}
// Hook for admin editor.
add_action( 'vc_build_admin_page', 'urip_vc_remove_woocommerce', 11 );
// Hook for frontend editor.
add_action( 'vc_load_shortcode', 'urip_vc_remove_woocommerce', 11 );




/*-----------------------------------------------------------------------------------*/
/*	blog
/*-----------------------------------------------------------------------------------*/

add_action( 'vc_before_init', 'zakat_pricetable_integrateWithVC' );
function zakat_pricetable_integrateWithVC() {
   vc_map( 
		array(
			"name" => esc_html__( "Price Table", "zakat" ),
			"base" => "pricetable",
			"icon"                   => "icon-wpb-row",
			"category" => esc_html__( "Zakat", "zakat"),
			"params" => array(
				array(
					'type' => 'textfield',
					'heading' => esc_html__( 'Title', 'zakat' ),
					'param_name' => 'heading',
					"description" => __("Add Your Title", "zakat"),
				),
				array(
					'type' => 'textfield',
					'heading' => esc_html__( 'slogan', 'zakat' ),
					'param_name' => 'slogan',
					"description" => __("Add Your slogan", "zakat"),
				),
				array(
					'type' => 'textfield',
					'heading' => esc_html__( 'Section ID', 'zakat' ),
					'param_name' => 'sectionid',
				   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),
				),
				array(
					'type' => 'textfield',
					'heading' => esc_html__( 'Excerpt size', 'zakat' ),
					'param_name' => 'excerpt_size',
					"description" => __("You can control with number your price tables.", "zakat"),
				),
				array(
					'type' => 'textfield',
					'heading' => esc_html__( 'Post Count', 'zakat' ),
					'param_name' => 'post_number',
					"description" => __("You can control with number your post numbers", "zakat"),
				),
				array(
					'type' => 'textfield',
					'heading' => esc_html__( 'Category', 'zakat' ),
					'param_name' => 'categories',
					"description" => __("Enter blog post category or write all", "zakat"),
				),
				array(
					'type' 		 => 'css_editor',
					'heading'	 => esc_html__( 'Section design', 'urip' ),
					'param_name' => 'css',
					'group' 	 => esc_html__( 'Section design', 'urip' ),
				),
			),
		) 
	);
} class WPBakeryShortCode_PriceTable extends WPBakeryShortCode {}


/*-----------------------------------------------------------------------------------*/
/*	blog
/*-----------------------------------------------------------------------------------*/

add_action( 'vc_before_init', 'zakat_program_integrateWithVC' );
function zakat_program_integrateWithVC() {
   vc_map( array(
      "name" => esc_html__( "Program", "zakat" ),
      "base" => "vc_program",
	  "icon"                   => "icon-wpb-row",
	  "category" => esc_html__( "Zakat", "zakat"),
      "params" => array(
	  
	  
	  array(
            "type" => "attach_image",
            "heading" => __("Section background image", "agen"),
            "param_name" => "agen_img",
            "description" => __("Add Your Section  left image", "agen"),
        ),
		

		
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Title', 'zakat' ),
            'param_name' => 'heading',
            "description" => __("Add Your Title", "zakat"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'slogan', 'zakat' ),
            'param_name' => 'slogan',
            "description" => __("Add Your slogan", "zakat"),
        ),
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Section ID', 'zakat' ),
            'param_name' => 'sectionid',
		   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Post Count', 'zakat' ),
            'param_name' => 'post_number',
            "description" => __("You can control with number your price tables.", "zakat"),
        ),


        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Order', 'zakat' ),
            'param_name' => 'orders',
            "description" => __("If you want to use default value leave blank , Default value is DESC. Other order type : ASC ", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Order by', 'zakat' ),
            'param_name' => 'orderbys',
            "description" => __("If you want to use default value leave blank , Default value is date. Other order type : https://codex.wordpress.org/Class_Reference/WP_Query#Order_.26_Orderby_Parameters ", "zakat"),
        ),


        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Category', 'zakat' ),
            'param_name' => 'program_category',
            "description" => __("Enter Price table category or write all", "zakat"),
        ),
		
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Read more button options', 'zakat' ),
			'param_name' => 'readmore',
			'value' => array(
				esc_html__( 'Select visibility date type', 'zakat' ) => 'disable',
				esc_html__( 'default', 'zakat' ) => 'default',
				esc_html__( 'custom', 'zakat' ) => 'custom'
			),
			'description' => esc_html__( 'Select Read more button type. If you want to change text select custom and enter your text in to the textbox below', 'zakat' ),
		),
		
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Read more text', 'zakat' ),
            'param_name' => 'readbuttonlink',
            "description" => __("Enter Read more text or leave blank", "zakat"),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program section background color", "agen"),
            "param_name" => "p_section_bg",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program boxes background color", "agen"),
            "param_name" => "p_color_bg",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Heading text color", "agen"),
            "param_name" => "p_color_title",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Icon text color", "agen"),
            "param_name" => "p_color_i_c",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Icon background color", "agen"),
            "param_name" => "p_color_i_bg",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program box heading text color", "agen"),
            "param_name" => "p_color_heading",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program description text color", "agen"),
            "param_name" => "p_color_desc",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program button background color", "agen"),
            "param_name" => "p_color_button_bg",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program button text color", "agen"),
            "param_name" => "p_color_button_c",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program section carousel dots color", "agen"),
            "param_name" => "p_color_span",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),

		array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),

      ),
   ) );
}
class WPBakeryShortCode_Program extends WPBakeryShortCode {
}

/*-----------------------------------------------------------------------------------*/
/*	blog
/*-----------------------------------------------------------------------------------*/

add_action( 'vc_before_init', 'zakat_project_integrateWithVC' );
function zakat_project_integrateWithVC() {
   vc_map( array(
      "name" => esc_html__( "Project", "zakat" ),
      "base" => "vc_project",
	  "icon"                   => "icon-wpb-row",
	  "category" => esc_html__( "Zakat", "zakat"),
      "params" => array(
	  
	    array(
            "type" => "attach_image",
            "heading" => __("Section background image", "agen"),
            "param_name" => "agen_img",
            "description" => __("Add Your Section  left image", "agen"),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Title', 'zakat' ),
            'param_name' => 'heading',
            "description" => __("Add Your Title", "zakat"),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'slogan', 'zakat' ),
            'param_name' => 'slogan',
            "description" => __("Add Your slogan", "zakat"),
        ),
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Section ID', 'zakat' ),
            'param_name' => 'sectionid',
		   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Post Count', 'zakat' ),
            'param_name' => 'post_number',
            "description" => __("You can control with number your price tables.", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Order', 'zakat' ),
            'param_name' => 'orders',
            "description" => __("If you want to use default value leave blank , Default value is DESC. Other order type : ASC ", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Order by', 'zakat' ),
            'param_name' => 'orderbys',
            "description" => __("If you want to use default value leave blank , Default value is date. Other order type : https://codex.wordpress.org/Class_Reference/WP_Query#Order_.26_Orderby_Parameters ", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Category', 'zakat' ),
            'param_name' => 'project_category',
            "description" => __("Enter Price table category or write all", "zakat"),
        ),

		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Read more button options', 'zakat' ),
			'param_name' => 'readmore',
			'value' => array(
				esc_html__( 'Select visibility date type', 'zakat' ) => 'disable',
				esc_html__( 'default', 'zakat' ) => 'default',
				esc_html__( 'custom', 'zakat' ) => 'custom'
			),
			'description' => esc_html__( 'Select Read more button type. If you want to change text select custom and enter your text in to the textbox below', 'zakat' ),
		),
		
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Read more text', 'zakat' ),
            'param_name' => 'readbuttonlink',
            "description" => __("Enter Read more text or leave blank", "zakat"),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Project section background color", "agen"),
            "param_name" => "p_section_bg",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Project boxes background color", "agen"),
            "param_name" => "p_color_bg",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Heading text color", "agen"),
            "param_name" => "p_color_title",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Icon text color", "agen"),
            "param_name" => "p_color_i_c",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Icon background color", "agen"),
            "param_name" => "p_color_i_bg",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Project box heading text color", "agen"),
            "param_name" => "p_color_heading",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Project description text color", "agen"),
            "param_name" => "p_color_desc",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Project button background color", "agen"),
            "param_name" => "p_color_button_bg",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Project button text color", "agen"),
            "param_name" => "p_color_button_c",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Project section carousel dots color", "agen"),
            "param_name" => "p_color_span",
            "description" => __("Select color", "agen"),
			'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),


      ),
   ) );
}
class WPBakeryShortCode_Project extends WPBakeryShortCode {
}

/*-----------------------------------------------------------------------------------*/
/*	about us 2
/*-----------------------------------------------------------------------------------*/


	vc_map( array(
		"name" 				=> __("About Us", "agen"),
		"base" 				=> "vc_services_container",
		"icon"                   => "icon-wpb-row",
		"as_parent"			=> array('only' => 'vc_services_item'),
		"content_element"   => true,
		"show_settings_on_create" => true,
		"category" 			=> esc_html__( "Zakat", "agen"),
		"params" 			=> array(
       
		
		
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Title', 'zakat' ),
            'param_name' => 'heading',
            "description" => __("Add Your Title", "zakat"),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'slogan', 'zakat' ),
            'param_name' => 'slogan',
            "description" => __("Add Your slogan", "zakat"),
        ),
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Section ID', 'zakat' ),
            'param_name' => 'sectionid',
		   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),

        ),
		array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),
		
    ),
    "js_view" => 'VcColumnView'
) );

vc_map( array(
    "name" => __("About Us item", "agen"),
    "base" => "vc_services_item",
    "content_element" => true,
    "as_child" => array('only' => 'vc_services_container'), 
    "params" => array(
       

	 array(
            "type" => "textfield",
            "heading" => __("Icon", "agen"),
            "param_name" => "icon",
            "description" => __("Add Icon Name", "agen"),
        ),

        array(
            "type" => "textfield",
            "heading" => __("heading", "agen"),
            "param_name" => "heading",
            "description" => __("Add heading", "agen"),
        ),

        array(
            "type" => "textfield",
            "heading" => __("Description Area", "agen"),
            "param_name" => "description",
            "description" => __("Add Your description", "agen"),
        ),
		
		array(
            "type" => "href",
            "heading" => __("Section button link", "agen"),
            "param_name" => "buttonlink",
            "description" => __("Add Your Section  button link, optional", "agen"),
        ),
		array(
            "type" => "textfield",
            "heading" => __("Section button text", "agen"),
            "param_name" => "buttontext",
            "description" => __("Add Your Section  button text", "agen"),
        ),
		array(
            "type" => "textfield",
            "heading" => __("Section box id", "agen"),
            "param_name" => "boxid",
            "description" => __("Don't forgot to add any id for custom options. Demo id : services1", "agen"),
        ),
		
		
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Read more button visibility without hover', 'zakat' ),
			'param_name' => 'button_visiblity',
			'value' => array(
				esc_html__( 'Select visibility button', 'zakat' ) => 'disable',
				esc_html__( 'show', 'zakat' ) => '1',
				esc_html__( 'hide', 'zakat' ) => '2'
			),
			'description' => esc_html__( 'Select Read more button visibility. ', 'zakat' ),
		),
       
		array(
            "type" => "colorpicker",
            "heading" => __("Services box background color", "agen"),
            "param_name" => "box_bg",
            "description" => __("Select color", "agen"),
        ),
       
		array(
            "type" => "colorpicker",
            "heading" => __("Services box background hover color", "agen"),
            "param_name" => "box_bg_hover",
            "description" => __("Select color", "agen"),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Services box icon color", "agen"),
            "param_name" => "icon_color",
            "description" => __("Select color", "agen"),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Services box heading color", "agen"),
            "param_name" => "heading_color",
            "description" => __("Select color", "agen"),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Services box description color", "agen"),
            "param_name" => "description_color",
            "description" => __("Select color", "agen"),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Services box button background color", "agen"),
            "param_name" => "button_bg",
            "description" => __("Select color", "agen"),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Services box button text color", "agen"),
            "param_name" => "button_color",
            "description" => __("Select color", "agen"),
        ),


    )
) );


//Your "container" content element should extend WPBakeryShortCodesContainer class to inherit all required functionality
if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
    class WPBakeryShortCode_vc_services_container extends WPBakeryShortCodesContainer {
    }
}
if ( class_exists( 'WPBakeryShortCode' ) ) {
    class WPBakeryShortCode_vc_services_item extends WPBakeryShortCode {
    }
}

/*-----------------------------------------------------------------------------------*/
/*	about us 1
/*-----------------------------------------------------------------------------------*/


	vc_map( array(
		"name" 				=> __("Counter", "agen"),
		"base" 				=> "vc_counter_container",
		"icon"                   => "icon-wpb-row",
		"as_parent"			=> array('only' => 'vc_milestone'),
		"content_element"   => true,
		"show_settings_on_create" => true,
		"category" 			=> esc_html__( "Zakat", "agen"),
		"params" 			=> array(
       
		
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Section ID', 'zakat' ),
            'param_name' => 'sectionid',
		   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),
        ),
		array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),

    ),
    "js_view" => 'VcColumnView'
) );

vc_map( array(
    "name" => __("Counter item", "agen"),
    "base" => "vc_milestone",
    "content_element" => true,
    "as_child" => array('only' => 'vc_counter_container'), 
    "params" => array(
       

	 array(
            "type" => "textfield",
            "heading" => __("Icon", "agen"),
            "param_name" => "icon",
            "description" => __("Add Icon Name", "agen"),
        ),

	
	array(
		"type" => "textfield",
		"heading" => __("Milestone number", "agen"),
		"param_name" => "data",
		"description" => __("Add Your Milestone number", "agen"),
	),
	array(
		"type" => "textfield",
		"heading" => __("data speed", "agen"),
		"param_name" => "dataspeed",
		"description" => __("Add Your data speed", "agen"),
	),
       
	array(
		"type" => "textfield",
		"heading" => __("counter name", "agen"),
		"param_name" => "heading",
		"description" => __("Add Your counter name", "agen"),
	),
	array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),
       


    )
) );


//Your "container" content element should extend WPBakeryShortCodesContainer class to inherit all required functionality
if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
    class WPBakeryShortCode_vc_counter_container extends WPBakeryShortCodesContainer {
    }
}
if ( class_exists( 'WPBakeryShortCode' ) ) {
    class WPBakeryShortCode_vc_milestone extends WPBakeryShortCode {
    }
}

/*-----------------------------------------------------------------------------------*/
/*	blog
/*-----------------------------------------------------------------------------------*/

add_action( 'vc_before_init', 'zakat_vc_stories_integrateWithVC' );
function zakat_vc_stories_integrateWithVC() {
   vc_map( array(
      "name" => esc_html__( "Stories", "zakat" ),
      "base" => "vc_stories",
	  "icon"                   => "icon-wpb-row",
	  "category" => esc_html__( "Zakat", "zakat"),
      "params" => array(
	  
	  
	  array(
            "type" => "attach_image",
            "heading" => __("Section background image", "agen"),
            "param_name" => "agen_img",
            "description" => __("Add Your Section background image", "agen"),
        ),
		

		array(
            "type" => "colorpicker",
            "heading" => __("background color", "agen"),
            "param_name" => "backgroundcolor",
            "description" => __("Add Your background color", "agen"),
        ),
		
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Title', 'zakat' ),
            'param_name' => 'heading',
            "description" => __("Add Your Title", "zakat"),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'slogan', 'zakat' ),
            'param_name' => 'slogan',
            "description" => __("Add Your slogan", "zakat"),
        ),
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Section ID', 'zakat' ),
            'param_name' => 'sectionid',
		   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Post Count', 'zakat' ),
            'param_name' => 'post_number',
            "description" => __("You can control with number your price tables.", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Category', 'zakat' ),
            'param_name' => 'program_category',
            "description" => __("Enter Price table category or write all", "zakat"),
        ),

		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'donate heading', 'zakat' ),
            'param_name' => 'donateheading',
            "description" => __("Enter donate heading", "zakat"),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'total number', 'zakat' ),
            'param_name' => 'total',
            "description" => __("Enter donate total number", "zakat"),
        ),
		
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'progress', 'zakat' ),
            'param_name' => 'progress',
            "description" => __("Enter donate progress number", "zakat"),
        ),


		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'description', 'zakat' ),
            'param_name' => 'description',
            'std' => 'Pellentesque eu malesuada nisi. Phasellus eget ornare arcu, et condimentum arcu. Phasellus vitae posuere nisi, at venenatis velit. Morbi lacinia lacus non consectetur accumsan.',
            "description" => __("Enter right description", "zakat"),
        ),

		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'button link', 'zakat' ),
            'param_name' => 'buttonlink',
            "description" => __("Enter right button link", "zakat"),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'button text', 'zakat' ),
            'param_name' => 'buttontext',
            "description" => __("Enter right button text", "zakat"),
        ),
		
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Order', 'zakat' ),
            'param_name' => 'orders',
            "description" => __("If you want to use default value leave blank , Default value is DESC. Other order type : ASC ", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Order by', 'zakat' ),
            'param_name' => 'orderbys',
            "description" => __("If you want to use default value leave blank , Default value is date. Other order type : https://codex.wordpress.org/Class_Reference/WP_Query#Order_.26_Orderby_Parameters ", "zakat"),
        ),
		
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Read more button options', 'zakat' ),
			'param_name' => 'readmore',
			'value' => array(
				esc_html__( 'Select visibility date type', 'zakat' ) => 'disable',
				esc_html__( 'default', 'zakat' ) => 'default',
				esc_html__( 'custom', 'zakat' ) => 'custom'
			),
			'description' => esc_html__( 'Select Read more button type. If you want to change text select custom and enter your text in to the textbox below', 'zakat' ),
		),
		
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Read more text', 'zakat' ),
            'param_name' => 'readbuttonlink',
            "description" => __("Enter Read more text or leave blank", "zakat"),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program section background color", "agen"),
            "param_name" => "p_section_bg",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program boxes background color", "agen"),
            "param_name" => "p_color_bg",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Heading text color", "agen"),
            "param_name" => "p_color_title",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Icon text color", "agen"),
            "param_name" => "p_color_i_c",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Icon background color", "agen"),
            "param_name" => "p_color_i_bg",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program box heading text color", "agen"),
            "param_name" => "p_color_heading",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program description text color", "agen"),
            "param_name" => "p_color_desc",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program button background color", "agen"),
            "param_name" => "p_color_button_bg",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program button text color", "agen"),
            "param_name" => "p_color_button_c",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program section carousel dots color", "agen"),
            "param_name" => "p_color_span",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program section progress background color", "agen"),
            "param_name" => "p_color_progress_bg",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program section donate button background color", "agen"),
            "param_name" => "p_color_donate_b_bg",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            "type" => "colorpicker",
            "heading" => __("Program section donate button text color", "agen"),
            "param_name" => "p_color_donate_b_color",
            "description" => __("Select color", "agen"),
			 'group' 	 => esc_html__( 'Colors', 'urip' ),
        ),
		
		array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),
	
      ),
   ) );
}
class WPBakeryShortCode_vc_stories extends WPBakeryShortCode {
}

/*-----------------------------------------------------------------------------------*/
/*	about us 1
/*-----------------------------------------------------------------------------------*/


	vc_map( array(
		"name" 				=> __("Gallery", "agen"),
		"base" 				=> "vc_gallery_contaniner",
		"icon"                   => "icon-wpb-row",
		"as_parent"			=> array('only' => 'vc_gallery_image'),
		"content_element"   => true,
		"show_settings_on_create" => true,
		"category" 			=> esc_html__( "Zakat", "agen"),
		"params" 			=> array(
      
		
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Section ID', 'zakat' ),
            'param_name' => 'sectionid',
		   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),
        ),
		array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),

    ),
    "js_view" => 'VcColumnView'
) );

vc_map( array(
    "name" => __("Gallery image", "agen"),
    "base" => "vc_gallery_image",
    "content_element" => true,
    "as_child" => array('only' => 'vc_gallery_contaniner'), 
    "params" => array(
       

		
		  
	  array(
            "type" => "attach_image",
            "heading" => __("Section background image", "agen"),
            "param_name" => "zakat_gallery_img",
            "description" => __("Add Your Section background image", "agen"),
        ),
	 array(
            "type" => "textfield",
            "heading" => __("title", "agen"),
            "param_name" => "title",
            "description" => __("Add image heading", "agen"),
        ),

	
	array(
		"type" => "textfield",
		"heading" => __("description", "agen"),
		"param_name" => "description",
		"description" => __("Add image description", "agen"),
	),


    )
) );


if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
    class WPBakeryShortCode_Vc_gallery_contaniner extends WPBakeryShortCodesContainer {
    }
}
if ( class_exists( 'WPBakeryShortCode' ) ) {
    class WPBakeryShortCode_Vc_gallery_image extends WPBakeryShortCode {
    }
}

/*-----------------------------------------------------------------------------------*/
/*	blog
/*-----------------------------------------------------------------------------------*/

add_action( 'vc_before_init', 'zakat_vc_blog_integrateWithVC' );
function zakat_vc_blog_integrateWithVC() {
   vc_map( array(
      "name" => esc_html__( "Blog", "zakat" ),
      "base" => "vc_blog",
	  "icon"                   => "icon-wpb-row",
	  "category" => esc_html__( "Zakat", "zakat"),
      "params" => array(
	  
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Title', 'zakat' ),
            'param_name' => 'heading',
            "description" => __("Add Your Title", "zakat"),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'slogan', 'zakat' ),
            'param_name' => 'slogan',
            "description" => __("Add Your slogan", "zakat"),
        ),
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Section ID', 'zakat' ),
            'param_name' => 'sectionid',
		   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Post type', 'zakat' ),
            'param_name' => 'post_types',
            "description" => __("You can use any custom post type. Examples : post, causes, sermon", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Post Order', 'zakat' ),
            'param_name' => 'order',
            "description" => __("You can use : DESC or ASC", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Post Orderby', 'zakat' ),
            'param_name' => 'orderby',
            "description" => __("Default orderby:  date ", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Post Count', 'zakat' ),
            'param_name' => 'posts',
            "description" => __("You can control with number your price tables.", "zakat"),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Category', 'zakat' ),
            'param_name' => 'categories',
            "description" => __("Enter Price table category or write all", "zakat"),
        ),
		array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),
		
      ),
   ) );
}
class WPBakeryShortCode_vc_new_blog extends WPBakeryShortCode {
}

/*-----------------------------------------------------------------------------------*/
/*	blog
/*-----------------------------------------------------------------------------------*/

add_action( 'vc_before_init', 'zakat_vc_events_integrateWithVC' );
function zakat_vc_events_integrateWithVC() {
   vc_map( array(
      "name" => esc_html__( "Events", "zakat" ),
      "base" => "vc_events_slider",
	  "icon"                   => "icon-wpb-row",
	  "category" => esc_html__( "Zakat", "zakat"),
      "params" => array(
	  
	  array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Event right column content type', 'zakat' ),
			'param_name' => 'eventslayout',
			'value' => array(
				esc_html__( 'Select visibility layout type', 'zakat' ) => 'disable',
				esc_html__( 'event', 'zakat' ) => '1',
				esc_html__( 'content', 'zakat' ) => '2'
			),
			'std'         => 'event',
			'description' => esc_html__( 'Select event section right column type. If you want to use event mini slider select event.', 'zakat' ),
		),
	  
        array(
            'type' => 'textarea_html',
            'heading' => esc_html__( 'Right column content type', 'zakat' ),
            'param_name' => 'content',
            "description" => __("If you want to use content in right sidebader don't forgot to choise content into the top selectbox.", "zakat"),
        ),
	  
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Title', 'zakat' ),
            'param_name' => 'heading',
            "description" => __("Add Your Title", "zakat"),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'slogan', 'zakat' ),
            'param_name' => 'slogan',
            "description" => __("Add Your slogan", "zakat"),
        ),
		 array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Section ID', 'zakat' ),
            'param_name' => 'sectionid',
		   "description" => __("Add Your Section ID. NOTE:  Always use a unique ID. Example: firstsection12", "zakat"),
        ),
		
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Event section start / end date', 'zakat' ),
			'param_name' => 'startdate',
			'value' => array(
				esc_html__( 'Select visibility date type', 'zakat' ) => 'disable',
				esc_html__( 'start', 'zakat' ) => 'start',
				esc_html__( 'end', 'zakat' ) => 'end'
			),
			'description' => esc_html__( 'Select event section start / end date.', 'zakat' ),
		),
		
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Event section start / end time', 'zakat' ),
			'param_name' => 'starttime',
			'value' => array(
				esc_html__( 'Select visibility time type', 'zakat' ) => 'disable',
				esc_html__( 'start', 'zakat' ) => 'start',
				esc_html__( 'end', 'zakat' ) => 'end'
			),
			'description' => esc_html__( 'Select event section start / end time.', 'zakat' ),
		),
		
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Title', 'zakat' ),
            'param_name' => 'rightheading',
            "description" => __("Add Your Title", "zakat"),
        ),
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'description', 'zakat' ),
            'param_name' => 'rightslogan',
            "description" => __("Add description", "zakat"),
        ),
		
		array(
            'type' => 'textfield',
            'heading' => esc_html__( 'sponsor heading', 'zakat' ),
            'param_name' => 'sponsorheading',
            "description" => __("Add sponsor heading", "zakat"),
			'group' 	 => esc_html__( 'Sponsor', 'urip' ),
        ),
		
        array(
            'type' => 'attach_images',
            'heading' => esc_html__( 'sponsor images', 'urip' ),
            'param_name' => 'images',
            "description" => __("Add Your images", "urip"),
			'group' 	 => esc_html__( 'Sponsor', 'urip' ),
        ),
		array(
            'type' 		 => 'css_editor',
            'heading'	 => esc_html__( 'Section design', 'urip' ),
            'param_name' => 'css',
            'group' 	 => esc_html__( 'Section design', 'urip' ),
		),
		
      ),
   ) );
}
class WPBakeryShortCode_vc_events extends WPBakeryShortCode {
}

?>