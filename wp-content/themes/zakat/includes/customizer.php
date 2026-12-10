<?php
function ninezakat_customize_register( $wp_customize ) {

	class Additional_CSS extends WP_Customize_Control {
	    public $type = 'textarea';
	 
	    public function render_content() {
	        ?>
	        <label>
	        <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
	        <textarea rows="5" style="width:100%;" <?php $this->link(); ?>><?php echo esc_textarea( $this->value() ); ?></textarea>
	        </label>
	        <?php
	    }
	}	

	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
	$wp_customize->get_setting( 'background_color' )->transport = 'postMessage';
	
	//  header start ----------------------------------------------
	$wp_customize->add_section('the_header', array(
		'title' => __( 'Header Options', 'ninezakat' ),
		'capability' => 'edit_theme_options',
		'description' => __( 'Upload your background image / pattern.' , 'ninezakat' ),
		'priority'    => 1
	));

	    $wp_customize->add_setting('logo', array(
			'sanitize_callback' => 'esc_url_raw',
	        'capability'        => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control( new WP_Customize_Image_Control($wp_customize, 'logo_upload', array(
	        'label'    => __('Upload Logo', 'ninezakat'),
	        'section'  => 'the_header',
	        'settings' => 'logo'
	    )));
		

		
	
		
		// header name
	    $wp_customize->add_setting('nineauthor', array(
	        'default'        => 'Ninetheme',
			'sanitize_callback' => 'esc_html',
	        'capability'     => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('nineauthor', array(
	        'label'      => __('Site meta author', 'ninezakat'),
	        'section'    => 'the_header',
	        'settings'   => 'nineauthor'
	       
	    ));
		
		// header name
	    $wp_customize->add_setting('ninetheme_description', array(
	        'default'        => 'Site description',
			'sanitize_callback' => 'esc_html',
	        'capability'     => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('ninetheme_description', array(
	        'label'      => __('Site meta description', 'ninezakat'),
	        'section'    => 'the_header',
	        'settings'   => 'ninetheme_description'
	       
	    ));
		
		// header name
	    $wp_customize->add_setting('ninetheme_keywords', array(
	        'default'        => 'Site, theme, desc',
			'sanitize_callback' => 'esc_html',
	        'capability'     => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('ninetheme_keywords', array(
	        'label'      => __('Site meta keyword', 'ninezakat'),
	        'section'    => 'the_header',
	        'settings'   => 'ninetheme_keywords'
	       
	    ));
		
		
		
		
		//  general start ----------------------------------------------
		$wp_customize->add_section('the_general', array(
			'title' => __( 'General Options', 'ninezakat' ),
			'capability' => 'edit_theme_options',
			'description' => __( 'Upload your background image / pattern.' , 'ninezakat' ),
			'priority'    => 2
		));
		
		
		//  header type
		$wp_customize->add_setting('disable_event_section', array(
	        'default'        => '1',
			'sanitize_callback' => 'esc_html',
	        'capability'     => 'edit_theme_options'
	 
	    ));
	    $wp_customize->add_control( 'disable_event_section', array(
	        'settings' => 'disable_event_section',
	        'label'   => 'Select frontpage events section option - If you not use events section selecet deactive',
	        'section' => 'the_general',
	        'type'    => 'select',
	        'choices'    => array(
	            '1' => 'active',
	            '2' => 'deactive'
	        )
	    ));
		
		//  header type
		$wp_customize->add_setting('ninezakat_colorscheme', array(
	        'default'        => 'yellow',
			'sanitize_callback' => 'esc_html',
	        'capability'     => 'edit_theme_options'
	 
	    ));
	    $wp_customize->add_control( 'ninezakat_colorscheme', array(
	        'settings' => 'ninezakat_colorscheme',
	        'label'   => 'Select color scheme',
	        'section' => 'the_header',
	        'type'    => 'select',
	        'choices'    => array(
	            'red' => 'Red',
	            'blue' => 'Blue',
	            'yellow' => 'Yellow',
	            'green' => 'Green'
	        )
	    ));
		// preloader
		$wp_customize->add_setting('preloader', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('preloader', array(
	        'settings' => 'preloader',
	        'label'    => __('Display effective preloader', 'ninezakat' ),
	        'section'  => 'the_general',
	        'type'     => 'checkbox'
	    ));
		
		//  general start ----------------------------------------------
		$wp_customize->add_section('themecolor', array(
			'title' => __( 'Theme color', 'ninezakat' ),
			'capability' => 'edit_theme_options',
			'description' => __( 'Theme color option' , 'ninezakat' ),
			'priority'    => 3
		));
		
		// preloader
		$wp_customize->add_setting('theme_color', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options',
			'transport'   => 'refresh'
	    ));
	 
	    $wp_customize->add_control('theme_color', array(
	        'settings' => 'theme_color',
	        'label'    => __('Theme general color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		// preloader
		$wp_customize->add_setting('headerbg', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
			'transport'   => 'refresh',
	        'capability' => 'edit_theme_options'
			
	    ));
	 
	    $wp_customize->add_control('headerbg', array(
	        'settings' => 'headerbg',
	        'label'    => __('header background color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		// preloader
		$wp_customize->add_setting('menucolor', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
			'transport'   => 'refresh',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('menucolor', array(
	        'settings' => 'menucolor',
	        'label'    => __('header menu link color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		// preloader
		$wp_customize->add_setting('submenubg', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('submenubg', array(
	        'settings' => 'submenubg',
	        'label'    => __('header submenu background color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		// preloader
		$wp_customize->add_setting('submenulink', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('submenulink', array(
	        'settings' => 'submenulink',
	        'label'    => __('header submenu link color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		// preloader
		$wp_customize->add_setting('submenulinkhover', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('submenulinkhover', array(
	        'settings' => 'submenulinkhover',
	        'label'    => __('header submenu link hover color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		// preloader
		$wp_customize->add_setting('bread', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('bread', array(
	        'settings' => 'bread',
	        'label'    => __('Breadcrumb background color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
			// preloader
		$wp_customize->add_setting('breadtext', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('breadtext', array(
	        'settings' => 'breadtext',
	        'label'    => __('Breadcrumb text color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
			// preloader
		$wp_customize->add_setting('footerbg', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('footerbg', array(
	        'settings' => 'footerbg',
	        'label'    => __('footer background color', 'ninezakat' ),
	        'section'  => 'themecolor',
			'transport'   => 'refresh',
	        'type'     => 'color'
	    ));
		
			// preloader
		$wp_customize->add_setting('footercolor', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('footercolor', array(
	        'settings' => 'footercolor',
	        'label'    => __('footer text color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
			// preloader
		$wp_customize->add_setting('footersocialbg', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('footersocialbg', array(
	        'settings' => 'footersocialbg',
	        'label'    => __('footer social background color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
			// preloader
		$wp_customize->add_setting('footercolorsocialcolor', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('footercolorsocialcolor', array(
	        'settings' => 'footercolorsocialcolor',
	        'label'    => __('footer social icon color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
			// preloader
		$wp_customize->add_setting('footerbuttonbg', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('footerbuttonbg', array(
	        'settings' => 'footerbuttonbg',
	        'label'    => __('footer button background color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		// preloader
		$wp_customize->add_setting('footerbuttoncolor', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('footerbuttoncolor', array(
	        'settings' => 'footerbuttoncolor',
	        'label'    => __('footer button text color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		// preloader
		$wp_customize->add_setting('subfooterbg', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('subfooterbg', array(
	        'settings' => 'subfooterbg',
	        'label'    => __('footer button background color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		// preloader
		$wp_customize->add_setting('subfootercolor', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('subfootercolor', array(
	        'settings' => 'subfootercolor',
	        'label'    => __('footer button text color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		// preloader
		$wp_customize->add_setting('widfooterbg', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('widfooterbg', array(
	        'settings' => 'widfooterbg',
	        'label'    => __('Widgetize footer background color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		// preloader
		$wp_customize->add_setting('widfootercolor', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('widfootercolor', array(
	        'settings' => 'widfootercolor',
	        'label'    => __('Widgetize footer text color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		
		// preloader
		$wp_customize->add_setting('footerlink', array(
			'default' => true,
			'sanitize_callback' => 'esc_html',
	        'capability' => 'edit_theme_options'
	    ));
	 
	    $wp_customize->add_control('footerlink', array(
	        'settings' => 'footerlink',
	        'label'    => __('footer link color', 'ninezakat' ),
	        'section'  => 'themecolor',
	        'type'     => 'color'
	    ));
		
		// Page Layout ----------------------------------------------
		$wp_customize->add_section('the_layout', array(
			'title' => __( 'Sidebars', 'ninezakat' ),
			'capability' => 'edit_theme_options',
			'description' => __( 'Choose layout type for pages.', 'ninezakat' ),
			'priority'    => 4
		));
		
		 $wp_customize->add_setting( 'pagelayout', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'pageleft'
		));
		$wp_customize->add_control( 'pagelayout', array(
			'type' => 'radio',
			'label' => __( 'Page layout', 'ninezakat' ),
			'section' => 'the_layout',
			'choices' => array(
				'pageright' => __( 'Right sidebar', 'ninezakat' ),
				'pageleft' => __( 'Left sidebar', 'ninezakat' ),
				'pageno' => __( 'No sidebar', 'ninezakat' )
			),
			'settings' => 'pagelayout'
		));
		
		$wp_customize->add_setting( 'pagecauses', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'causesright'
		));
		$wp_customize->add_control( 'pagecauses', array(
			'type' => 'radio',
			'label' => __( 'Causes Page sidebar', 'ninezakat' ),
			'section' => 'the_layout',
			'choices' => array(
				'causesright' => __( 'Right sidebar', 'ninezakat' ),
				'causesleft' => __( 'Left sidebar', 'ninezakat' ),
				'pageno' => __( 'No sidebar', 'ninezakat' )
			),
			'settings' => 'pagecauses'
		));
		
		$wp_customize->add_setting( 'pageproject', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'projectright'
		));
		$wp_customize->add_control( 'pageproject', array(
			'type' => 'radio',
			'label' => __( 'Project Page sidebar', 'ninezakat' ),
			'section' => 'the_layout',
			'choices' => array(
				'projectright' => __( 'Right sidebar', 'ninezakat' ),
				'projectleft' => __( 'Left sidebar', 'ninezakat' ),
				'pageno' => __( 'No sidebar', 'ninezakat' )
			),
			'settings' => 'pageproject'
		));
		
		$wp_customize->add_setting( 'pageprogram', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'projectright'
		));
		$wp_customize->add_control( 'pageprogram', array(
			'type' => 'radio',
			'label' => __( 'Program Page sidebar', 'ninezakat' ),
			'section' => 'the_layout',
			'choices' => array(
				'programright' => __( 'Right sidebar', 'ninezakat' ),
				'programleft' => __( 'Left sidebar', 'ninezakat' ),
				'pageno' => __( 'No sidebar', 'ninezakat' )
			),
			'settings' => 'pageprogram'
		));
		
		$wp_customize->add_setting( 'eventslayout', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'eventsright'
		));
		$wp_customize->add_control( 'eventslayout', array(
			'type' => 'radio',
			'label' => __( 'Events Page sidebar', 'ninezakat' ),
			'section' => 'the_layout',
			'choices' => array(
				'eventsright' => __( 'Right sidebar', 'ninezakat' ),
				'eventsleft' => __( 'Left sidebar', 'ninezakat' ),
				'pageno' => __( 'No sidebar', 'ninezakat' )
			),
			'settings' => 'eventslayout'
		));
		
			$wp_customize->add_setting( 'peoplelayout', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'peopleright'
		));
		$wp_customize->add_control( 'peoplelayout', array(
			'type' => 'radio',
			'label' => __( 'People Page sidebar', 'ninezakat' ),
			'section' => 'the_layout',
			'choices' => array(
				'peopleright' => __( 'Right sidebar', 'ninezakat' ),
				'peopleleft' => __( 'Left sidebar', 'ninezakat' ),
				'pageno' => __( 'No sidebar', 'ninezakat' )
			),
			'settings' => 'peoplelayout'
		));
		
		 $wp_customize->add_setting( 'woosingle', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'pageleft'
		));
		$wp_customize->add_control( 'woosingle', array(
			'type' => 'radio',
			'label' => __( 'Woo single layout', 'ninezakat' ),
			'section' => 'the_layout',
			'choices' => array(
				'singleright' => __( 'Right sidebar', 'ninezakat' ),
				'singleleft' => __( 'Left sidebar', 'ninezakat' ),
				'pageno' => __( 'No sidebar', 'ninezakat' )
			),
			'settings' => 'woosingle'
		));
		
		 $wp_customize->add_setting( 'wooshop', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'pageleft'
		));
		$wp_customize->add_control( 'wooshop', array(
			'type' => 'radio',
			'label' => __( 'Woo single layout', 'ninezakat' ),
			'section' => 'the_layout',
			'choices' => array(
				'wooshopright' => __( 'Right sidebar', 'ninezakat' ),
				'wooshopleft' => __( 'Left sidebar', 'ninezakat' ),
				'pageno' => __( 'No sidebar', 'ninezakat' )
			),
			'settings' => 'wooshop'
		));
		

		
		
		
		//  Footer ----------------------------------------------
			$wp_customize->add_section('the_footer', array(
				'title' => __( 'Footer', 'ninezakat' ),
				'capability' => 'edit_theme_options',
				'description' => __( 'Footer settings', 'ninezakat' ),
				'priority'    => 5
			));
			
		$wp_customize->add_setting( 'footertop', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'peopleright'
		));
		$wp_customize->add_control( 'footertop', array(
			'type' => 'radio',
			'label' => __( 'Widgetize footer top', 'ninezakat' ),
			'section' => 'the_footer',
			'choices' => array(
				'show' => __( 'show', 'ninezakat' ),
				'hide' => __( 'hide', 'ninezakat' )
			),
			'settings' => 'footertop'
		));
		
		$wp_customize->add_setting( 'footerbottom', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'peopleright'
		));
		$wp_customize->add_control( 'footerbottom', array(
			'type' => 'radio',
			'label' => __( 'Normal footer top', 'ninezakat' ),
			'section' => 'the_footer',
			'choices' => array(
				'show' => __( 'show', 'ninezakat' ),
				'hide' => __( 'hide', 'ninezakat' )
			),
			'settings' => 'footerbottom'
		));
		
		$wp_customize->add_setting( 'subfooter', array(
		 'sanitize_callback' => 'esc_html',
			'default' => 'peopleright'
		));
		$wp_customize->add_control( 'subfooter', array(
			'type' => 'radio',
			'label' => __( 'footer bottom', 'ninezakat' ),
			'section' => 'the_footer',
			'choices' => array(
				'show' => __( 'show', 'ninezakat' ),
				'hide' => __( 'hide', 'ninezakat' )
			),
			'settings' => 'subfooter'
		));
			
			// header name
			$wp_customize->add_setting('footerpowered', array(
				'default'        => 'Zakat',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerpowered', array(
				'label'      => __('Footer About Heading', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'footerpowered'
			   
			));
			
			// header name
			$wp_customize->add_setting('footerabout', array(
				'default'        => 'Sed lacus lectus, consectetur commodo lobortis in, tincidunt ac risus. Suspendisse id ligula volutpat.',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerabout', array(
				'label'      => __('Footer About Heading', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'footerabout'
			   
			));
			
			// header name
			$wp_customize->add_setting('facebook', array(
				'default'        => '#',
				'sanitize_callback' => 'esc_url_raw',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('facebook', array(
				'label'      => __('Facebook', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'facebook'
			   
			));
			
			// header name
			$wp_customize->add_setting('twitter', array(
				'default'        => '#',
				'sanitize_callback' => 'esc_url_raw',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('twitter', array(
				'label'      => __('Twitter', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'twitter'
			   
			));
			
			// header name
			$wp_customize->add_setting('googleplus', array(
				'default'        => '#',
				'sanitize_callback' => 'esc_url_raw',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('googleplus', array(
				'label'      => __('googleplus', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'googleplus'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footercontact', array(
				'default'        => 'contact',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footercontact', array(
				'label'      => __('Footer Contact Heading', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'footercontact'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footeradress', array(
				'default'        => '1721 Merry Rabbit Village, Broadview, New York, 14010 US',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footeradress', array(
				'label'      => __('Footer Contact Adress', 'ninezakat'),
				'section'    => 'the_footer',
				'type'     => 'textarea',
				'settings'   => 'footeradress'
			   
			));
			
			
			// footer contact
			$wp_customize->add_setting('footerphone', array(
				'default'        => '(917) 162-6930',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerphone', array(
				'label'      => __('Footer Phone number', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'footerphone'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footermail', array(
				'default'        => 'info@company.org',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footermail', array(
				'label'      => __('Footer email', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'footermail'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footernews', array(
				'default'        => 'newsletter',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footernews', array(
				'label'      => __('Footer Newsletter Heading', 'ninezakat'),
				'section'    => 'the_footer',
				'settings'   => 'footernews'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footernewsdesc', array(
				'default'        => 'Etiam congue mi vitae eleifend ullamcorper. Vestibulum gravida aliquet purus, nec laoreet massa malesuada a.',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footernewsdesc', array(
				'label'      => __('Footer Newsletter Description', 'ninezakat'),
				'section'    => 'the_footer',
				'type'     => 'textarea',
				'settings'   => 'footernewsdesc'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('form', array(
				'default'        => 'Etiam congue mi vitae eleifend ullamcorper. Vestibulum gravida aliquet purus, nec laoreet massa malesuada a.',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('form', array(
				'label'      => __('Footer Newsletter form', 'ninezakat'),
				'section'    => 'the_footer',
				'type'     => 'textarea',
				'settings'   => 'form'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footerpoweredbottom', array(
				'default'        => 'Zakat. One Page Charity template. Themecube - Ninetheme',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerpoweredbottom', array(
				'label'      => __('Footer Bottom Description', 'ninezakat'),
				'section'    => 'the_footer',
				'type'     => 'textarea',
				'settings'   => 'footerpoweredbottom'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footerbl1', array(
				'default'        => '#',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerbl1', array(
				'label'      => __('Footer Bottom Link 1', 'ninezakat'),
				'section'    => 'the_footer',
				
				'settings'   => 'footerbl1'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footerbt1', array(
				'default'        => 'Blog',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerbt1', array(
				'label'      => __('Footer Bottom Link 1 Text', 'ninezakat'),
				'section'    => 'the_footer',
				
				'settings'   => 'footerbt1'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footerbl2', array(
				'default'        => '#',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerbl2', array(
				'label'      => __('Footer Bottom Link 2', 'ninezakat'),
				'section'    => 'the_footer',
				
				'settings'   => 'footerbl2'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('footerbt2', array(
				'default'        => 'Events',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerbt2', array(
				'label'      => __('Footer Bottom Link 2 Text', 'ninezakat'),
				'section'    => 'the_footer',
				
				'settings'   => 'footerbt2'
			   
			));
			
			
			// footer contact
			$wp_customize->add_setting('footerbl3', array(
				'default'        => '#',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerbl3', array(
				'label'      => __('Footer Bottom Link 3', 'ninezakat'),
				'section'    => 'the_footer',
				
				'settings'   => 'footerbl3'
			   
			));
			
				// footer contact
			$wp_customize->add_setting('footerbt3', array(
				'default'        => 'Contact',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerbt3', array(
				'label'      => __('Footer Bottom Link 3 Text', 'ninezakat'),
				'section'    => 'the_footer',
				
				'settings'   => 'footerbt3'
			   
			));
			
			
			// footer contact
			$wp_customize->add_setting('footerbl4', array(
				'default'        => '#',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerbl4', array(
				'label'      => __('Footer Bottom Link 4', 'ninezakat'),
				'section'    => 'the_footer',
				
				'settings'   => 'footerbl4'
			   
			));
			
				// footer contact
			$wp_customize->add_setting('footerbt4', array(
				'default'        => 'About',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('footerbt4', array(
				'label'      => __('Footer Bottom Link 4 Text', 'ninezakat'),
				'section'    => 'the_footer',
				
				'settings'   => 'footerbt4'
			   
			));
			
			//  general start ----------------------------------------------
			$wp_customize->add_section('customcss', array(
				'title' => __( 'Custom CSS', 'ninezakat' ),
				'capability' => 'edit_theme_options',
				'description' => __( 'You can use this area for custom css' , 'ninezakat' ),
				'priority'    => 6
			));
							// footer contact
			$wp_customize->add_setting('additionalcss', array(
				'default'        => '',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('additionalcss', array(
				'label'      => __('You can use this area for custom css', 'ninezakat'),
				'section'    => 'customcss',
				'type'     => 'textarea',
				'settings'   => 'additionalcss'
			   
			));
			
			//  general start ----------------------------------------------
			$wp_customize->add_section('maps', array(
				'title' => __( 'Contact page maps', 'ninezakat' ),
				'capability' => 'edit_theme_options',
				'description' => __( 'You can use this area for google maps' , 'ninezakat' ),
				'priority'    => 7
			));
			
			// footer contact
			$wp_customize->add_setting('ns_maps_adress', array(
				'default'        => '217 Summit Boulevard, Birmingham, AL 35243',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('ns_maps_adress', array(
				'label'      => __('Map adress', 'ninezakat'),
				'section'    => 'maps',
				
				'settings'   => 'ns_maps_adress'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('ns_maps_header', array(
				'default'        => 'Alabama Office',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('ns_maps_header', array(
				'label'      => __('Map adress popup header', 'ninezakat'),
				'section'    => 'maps',
				
				'settings'   => 'ns_maps_header'
			   
			));
			// footer contact
			$wp_customize->add_setting('ns_maps_content', array(
				'default'        => '645 E. Shaw Avenue, Fresno, CA 93710',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('ns_maps_content', array(
				'label'      => __('Map adress popup header', 'ninezakat'),
				'section'    => 'maps',
				
				'settings'   => 'ns_maps_content'
			   
			));
			// footer contact
			$wp_customize->add_setting('ns_maps_initLatitude', array(
				'default'        => '38.09024',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('ns_maps_initLatitude', array(
				'label'      => __('Map latitude code here', 'ninezakat'),
				'section'    => 'maps',
				'settings'   => 'ns_maps_initLatitude'
			   
			));
			
			// footer contact
			$wp_customize->add_setting('ns_maps_initLongitude', array(
				'default'        => '-98.71289',
				'capability'     => 'edit_theme_options'
			));
		 
			$wp_customize->add_control('ns_maps_initLongitude', array(
				'label'      => __('Map Longitude code here', 'ninezakat'),
				'section'    => 'maps',
				'settings'   => 'ns_maps_initLongitude'
			   
			));
			
}
add_action( 'customize_register', 'ninezakat_customize_register' );
/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function serenityshop_customize_preview_js() {
	wp_enqueue_script( 'serenityshop_customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), '20130508', true );
}
add_action( 'customize_preview_init', 'serenityshop_customize_preview_js' );