<?php
/**
 *
 * @package WordPress
 * @subpackage ninezakat
 * @since ninezakat 1.0
 *
 */
/*************************************************
## Styles and Scripts
*************************************************/

function ninezakat_scripts() {

	if ( is_singular() ) wp_enqueue_script( 'comment-reply' );

	wp_enqueue_style( 'bootstrap', 				get_template_directory_uri() . '/css/bootstrap.css', false, '1.0');
	wp_enqueue_style( 'awesome', 				get_template_directory_uri() . '/css/font-awesome.min.css', false, '1.0');
	wp_enqueue_style( 'headhesive', 			get_template_directory_uri() . '/css/headhesive.css', false, '1.0');
	wp_enqueue_style( 'magnific-popup', 		get_template_directory_uri() . '/css/magnific-popup.css', false, '1.0');
	wp_enqueue_style( 'owl-carousel', 			get_template_directory_uri() . '/css/owl.carousel.css', false, '1.0');
	wp_enqueue_style( 'theme', 					get_template_directory_uri() . '/css/owl.theme.css', false, '1.0');
	wp_enqueue_style( 'flexslider', 			get_template_directory_uri() . '/css/flexslider.css', false, '1.0');
	wp_enqueue_style( 'maincss', 				get_template_directory_uri() . '/css/main.css', false, '1.0');
	wp_enqueue_style( 'generics', 				get_template_directory_uri() . '/css/generics.css', false, '1.0');
	wp_enqueue_style( 'zakat-update', 			get_template_directory_uri() . '/css/update.css', false, '1.0');

	if ( get_theme_mod('ninezakat_colorscheme') == 'red' ){
		wp_enqueue_style( 'red', 				get_template_directory_uri() . '/css/color/red.css', false, '1.0');
	}
	if ( get_theme_mod('ninezakat_colorscheme') == 'blue' ){
		wp_enqueue_style( 'blue', 				get_template_directory_uri() . '/css/color/blue.css', false, '1.0');
	}
	if ( get_theme_mod('ninezakat_colorscheme') == 'yellow' ){
		wp_enqueue_style( 'yellow', 			get_template_directory_uri() . '/css/color/yellow.css', false, '1.0');
	}
	if ( get_theme_mod('ninezakat_colorscheme') == 'green' ){
		wp_enqueue_style( 'green', 				get_template_directory_uri() . '/css/color/green.css', false, '1.0');
	}
	wp_enqueue_style( 'style', 					get_stylesheet_uri() );


	wp_enqueue_script( 'modernizr-custom', 	get_template_directory_uri() .  '/js/modernizr.custom.js', array('jquery'), '1.0', false);

	wp_deregister_script( 'jquery' );
	wp_register_script(   'jquery', '//code.jquery.com/jquery-1.11.0.min.js', false, '1.11', true );
	wp_enqueue_script(    'jquery' );
	wp_deregister_script( 'jquery-migrate' );
	wp_register_script(   'jquery-migrate', '//code.jquery.com/jquery-migrate-1.2.1.min.js', array( 'jquery' ), '1.2.1', true );
	wp_enqueue_script(    'jquery-migrate' );

	wp_enqueue_script( 'bootstrap', 		get_template_directory_uri()  .  '/js/bootstrap.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script( 'headhesive', 		get_template_directory_uri() .  '/js/headhesive.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script( 'owl-carousel', 		get_template_directory_uri() .  '/js/owl.carousel.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script( 'magnific-popup', 	get_template_directory_uri() .  '/js/jquery.magnific-popup.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script( 'countTo', 	 		get_template_directory_uri()  .  '/js/jquery.countTo.js', array('jquery'), '1.0', true);
	wp_enqueue_script( 'stellar', 	 		get_template_directory_uri()  .  '/js/jquery.stellar.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script( 'scroll', 	 		get_template_directory_uri()  .  '/js/smooth-scroll.js', array('jquery'), '1.0', true);
	wp_enqueue_script( 'flexslider', 		get_template_directory_uri()  .  '/js/jquery.flexslider.js', array('jquery'), '1.0', true);
	if ( is_front_page() || is_page_template( 'unlimited-page.php' )  )  {
		if ( ot_get_option('mapsdisable') != '2' ){
			wp_enqueue_script( 'map', 	 		get_template_directory_uri()  .  '/js/map/d3.v3.min.js', array('jquery'), '1.0', true);
			wp_enqueue_script( 'topojson', 	 	get_template_directory_uri()  .  '/js/map/topojson.v1.min.js', array('jquery'), '1.0', true);
			wp_enqueue_script( 'datamaps', 	 	get_template_directory_uri()  .  '/js/map/datamaps.world.min.js', array('jquery'), '1.0', true);
		}
		wp_enqueue_script( 'ninezakat-option', 	 	get_template_directory_uri()  .  '/js/main-options.js', array('jquery'), '1.0', true);
	}
	wp_enqueue_script( 'ninezakat-main', 	 		get_template_directory_uri()  .  '/js/main.js', array('jquery'), '1.0', true);
}
add_action( 'wp_enqueue_scripts', 'ninezakat_scripts' );



if (is_admin() ){
	function ninezakat_admin_scripts(){
		wp_register_script('ninezakat-init', get_template_directory_uri() .'/js/init.js', array('jquery','media-upload','thickbox'));
		wp_enqueue_script('ninezakat-init');
	}
}


if(!is_admin()) {
	add_action('wp_enqueue_scripts', 'ninezakat_jq_scripts');
}
function ninezakat_jq_scripts(){
	wp_deregister_script('jquerydf');
	wp_register_script('jquerydf', get_template_directory_uri()  . '/js/jquery.min.js', false);
	wp_enqueue_script('jquerydf');
}


add_action('admin_enqueue_scripts', 'ninezakat_admin_scripts');


/*************************************************
## Theme option & Metaboxes & shortcodes
*************************************************/


	if(function_exists('vc_set_as_theme')) {
		require_once get_template_directory() . '/includes/visualcomposer/theme_shortcodes.php';
		require_once get_template_directory() . '/includes/visualcomposer/theme_shortcodes_list.php';
	}

	// Metabox plugin check
	if ( ! function_exists( 'rwmb_meta' ) ) {
		function rwmb_meta( $key, $args = '', $post_id = null ) {
			return false;
		}
	}

	require_once get_template_directory() . '/includes/metaboxes.php';
	require_once get_template_directory() . '/includes/causes-post-type.php';
	require_once get_template_directory() . '/includes/peoples-post-type.php';
	require_once get_template_directory() . '/includes/stories-post-type.php';
	require_once get_template_directory() . '/includes/edd_breadcrumb.php';
	require_once get_template_directory() . '/includes/customizer.php';
	require_once get_template_directory() . '/includes/extras.php';
	require_once get_template_directory() . '/includes/template-tags.php';
	require_once get_template_directory() . '/includes/aq-resizer.php';
	require 	 get_template_directory() . '/includes/woocommerce/woocommerce.php';

	add_filter( 'ot_show_pages', '__return_false' );
	add_filter( 'ot_show_new_layout', '__return_false' );
	add_filter( 'ot_theme_mode', '__return_true' );
	include_once get_template_directory() . '/option-tree/ot-loader.php';
	include_once get_template_directory() . '/includes/theme-options.php';


/*************************************************
## Register Menu
*************************************************/
function register_menus() {
	register_nav_menus( array( 'main-menu' => 'Primary Navigation Menu') );
}
add_action('init', 'register_menus');
class description_walker extends Walker_Nav_Menu
{
      function start_el(&$output, $object, $depth = 0, $args = Array() , $current_object_id = 0) {
           global $wp_query;
           $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';
           $class_names = $value = '';
           $classes = empty( $object->classes ) ? array() : (array) $object->classes;
           $icon_class = $classes[0];
		   $classes = array_slice($classes,1);
           $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $object ) );
           $class_names = ' class="'. esc_attr( $class_names ) . '"';
           $attributes  = ! empty( $object->attr_title ) ? ' title="'  . esc_attr( $object->attr_title ) .'"' : '';
           $attributes .= ! empty( $object->target )     ? ' target="' . esc_attr( $object->target     ) .'"' : '';
           $attributes .= ! empty( $object->xfn )        ? ' rel="'    . esc_attr( $object->xfn        ) .'"' : '';
          	if( $icon_class != '' ) {
            	$icon_classes = '';
		   	}
		   	else{
		   		$icon_classes = '';
		   	}
           if($object->object == 'page')
           {
                $varpost = get_post($object->object_id);
                $separate_page = get_post_meta($object->object_id, "rnr_separate_page", true);
                $disable_menu = get_post_meta($object->object_id, "rnr_disable_section_from_menu", true);
				$current_page_id = get_option('page_on_front');
                if ( ( $disable_menu != true ) && ( $varpost->ID != $current_page_id ) ) {
                	$output .= $indent . '<li>';
                	if ( $separate_page == true )
	                	$attributes .= ! empty( $object->url ) ? ' href="'   . esc_attr( $object->url ) .'"' : '';
	                else{
	                	if (is_front_page())
	                		$attributes .= ' href="#' . $varpost->post_name . '"';
	                	else
	                		$attributes .= ' href="' .  ''.home_url().'/#' . $varpost->post_name . '"';
	                }
	                $object_output = $args->before;
					if( $separate_page != true ) {
		            $object_output .= '<a data-scroll '. $attributes .'>';
					 } else {
		            $object_output .= '<a'. $attributes .' >';
					}
		            $object_output .= '<span data-hover="'. apply_filters( 'the_title', $object->title, $object->ID ) .'">';
		            $object_output .= $args->link_before . $icon_classes .  apply_filters( 'the_title', $object->title, $object->ID ) . '</span>';
		            $object_output .= $args->link_after;
		            $object_output .= '</a>';
		            $object_output .= $args->after;
		             $output .= apply_filters( 'walker_nav_menu_start_el', $object_output, $object, $depth, $args );
                }
           }
           else{
           		$output .= $indent . '<li>';
                $attributes .= ! empty( $object->url ) ? ' href="' . esc_attr( $object->url ) .'"' : '';
	            $object_output = $args->before;
	            $object_output .= '<a  data-scroll '. $attributes .' class="link-inpage">';
				$object_output .= '<span data-hover="'. apply_filters( 'the_title', $object->title, $object->ID ) .'">';
	            $object_output .= $args->link_before . $icon_classes .  apply_filters( 'the_title', $object->title, $object->ID ) . '</span>';
	            $object_output .= $args->link_after;
	            $object_output .= '</a>';
	            $object_output .= $args->after;
	             $output .= apply_filters( 'walker_nav_menu_start_el', $object_output, $object, $depth, $args );
	        }
      }
}
/*************************************************
## Theme Setup
*************************************************/
if ( ! isset( $content_width ) ) $content_width = 960;
add_action( 'after_setup_theme', 'ninezakat_theme_setup' );
function ninezakat_theme_setup() {
	add_editor_style();
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-background' );
	add_theme_support( 'post-formats', array('gallery', 'audio', 'video', 'project'));
	add_image_size( 'gallery', 9999, 9999 ); //80 pixels wide
	add_image_size( 'midi', 360, 300 ); //300 pixels wide
	add_image_size( 'blog',  500, 500, TRUE, array( 'center', 'top' ) ); //portfolio
	add_image_size( 'gallerymini',  500, 500, TRUE, array( 'center', 'top' ) ); //portfolio
}
/*************************************************
## Word Limiter
*************************************************/
function ninezakat_limit_words($string, $limit) {
	$words = explode(' ', $string);
	return implode(' ', array_slice($words, 0, $limit));
}
/*************************************************
## Widgets
*************************************************/
function ninezakat_widgets_init() {
	register_sidebar( array(
		'name' => esc_html__( 'Blog Sidebar', 'ninezakat' ),
		'id' => 'sidebar-1',
		'description'   => esc_html__( 'These are widgets for the Blog page.','ninezakat' ),
		'before_widget' => '<div class="widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h1 class="widget-title">',
		'after_title'   => '</h1>'
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Newsletter', 'ninezakat' ),
		'id' => 'newsletter',
		'description'   => esc_html__( 'These are widgets for the footer newsletter.','ninezakat' )
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Widgetize footer', 'ninezakat' ),
		'id' => 'footer',
		'description'   => esc_html__( 'These are widgets for the Shop single Sidebar.','ninezakat' ),
		'before_widget' => '<div class="col-sm-3"><div class="widget">',
		'after_widget'  => '</div></div>',
		'before_title'  => '<h3 class="uppercase">',
		'after_title'   => '</h3>'
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Shop single Sidebar', 'ninezakat' ),
		'id' => 'shop-sidebar',
		'description'   => esc_html__( 'These are widgets for the Shop single Sidebar.','ninezakat' ),
		'before_widget' => '<div class="widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h1 class="widget-title">',
		'after_title'   => '</h1>'
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Woo  shop page Sidebar', 'ninezakat' ),
		'id' => 'shop-page-sidebar',
		'description'   => esc_html__( 'These are widgets for the shop page Sidebar.','ninezakat' ),
		'before_widget' => '<div class="widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h1 class="widget-title">',
		'after_title'   => '</h1>'
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Project Page Sidebar', 'ninezakat' ),
		'id' => 'project-page-sidebar',
		'description'   => esc_html__( 'These are widgets for the project page sidebar.','ninezakat' ),
		'before_widget' => '<div class="widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h1 class="widget-title">',
		'after_title'   => '</h1>'
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Program Page Sidebar', 'ninezakat' ),
		'id' => 'program-page-sidebar',
		'description'   => esc_html__( 'These are widgets for the program page sidebar.','ninezakat' ),
		'before_widget' => '<div class="widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h1 class="widget-title">',
		'after_title'   => '</h1>'
	) );
}
add_action( 'widgets_init', 'ninezakat_widgets_init' );

/*************************************************
## Include the TGM_Plugin_Activation class.
*************************************************/

require_once get_template_directory() . '/includes/class-tgm-plugin-activation.php';
add_action( 'tgmpa_register', 'ninezakat_register_required_plugins' );
function ninezakat_register_required_plugins() {
    $plugins = array(
		array(
            'name'                  => 'List custom taxonomy widget',
			'slug'                  => 'list-custom-taxonomy-widget',
            'required'              => false,
        ),
		array(
            'name'                  => 'Program manager',
            'slug'                  => 'program-post-type',
            'source'                => get_template_directory() . '/plugins/program-post-type.zip',
            'required'              => false,
        ),
		array(
            'name'                  => 'Project manager',
            'slug'                  => 'project-post-type',
            'source'                => get_template_directory() . '/plugins/project-post-type.zip',
            'required'              => false,
        ),
		array(
            'name'                  => 'Price table type',
            'slug'                  => 'price-table-type',
            'source'                => get_template_directory() . '/plugins/price-table-type.zip',
            'required'              => false,
        ),
		 array(
            'name'      			=> 'Contact corm 7',
            'slug'      			=> 'contact-form-7',
            'required'  			=> false,
        ),
        array(
            'name'      			=> 'Events',
            'slug'      			=> 'the-events-calendar',
            'required'  			=> false,
        ),
        array(
            'name'      			=> 'Woocommerce',
            'slug'      			=> 'woocommerce',
            'required'  			=> false,
        ),
        array(
            'name'      			=> 'Seamless donations',
            'slug'      			=> 'seamless-donations',
            'required'  			=> false,
        ),
		array(
            'name'                  => esc_html__('Meta Box', "ninezakat"),
            'slug'                  => 'meta-box',
			'required'              => true,
        ),
		array(
            'name'		   => esc_html__('Visual CSS Style Editor', 'ninezakat'),
            'slug'		   => 'yellow-pencil-visual-theme-customizer',
        ),
		array(
			'name'		   	=> esc_html__('Envato Auto Update Theme', "nt-verder"),
			'slug'		   	=> 'envato-market-update-theme',
			'source'       	=> get_template_directory() . '/plugins/envato-market-update-theme.zip',
			'required'	   	=> false,
		),
		array(
			'name'         	=> esc_html__('Visual Composer', "nt-verder"),
			'slug'         	=> 'visual_composer',
			'source'        => get_template_directory() . '/plugins/visual_composer.zip',
			'required'     	=> true,
		),
		array(
			'name'         	=> esc_html__('Revolution Slider', "nt-verder"),
			'slug'         	=> 'revolution_slider',
			'source'        => get_template_directory() . '/plugins/revolution_slider.zip',
			'required'     	=> false,
		),
    );

   $config = array(
		'id'           => 'tgmpa',
		'default_path' => '',
		'menu'         => 'tgmpa-install-plugins',
		'parent_slug'  => 'themes.php',
		'capability'   => 'edit_theme_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'dismiss_msg'  => '',
		'is_automatic' => true,
		'message'      => '',
	);
	tgmpa( $plugins, $config );
}

/*************************************************
## ninezakat Comment
*************************************************/
if ( ! function_exists( 'ninezakat_comment' ) ) :
 function ninezakat_comment( $comment, $args, $depth ) {
  $GLOBALS['comment'] = $comment;
  switch ( $comment->comment_type ) :
   case 'pingback' :
   case 'trackback' :
  ?>
   <div class="container">
   <div class="comments">
   <article class="post pingback">
   <p><?php _e( 'Pingback:', 'ninezakat' ); ?> <?php comment_author_link(); ?><?php edit_comment_link( esc_html__( '(Edit)', 'ninezakat' ), ' ' ); ?></p>
	  <?php
		break;
	   default :
	  ?>
        <div class="comments">
            <ul>
				<li class="comment">
					<span class="who">
						<?php echo get_avatar( $comment, 80 ); ?>
					</span>
					<div class="who-comment">
					<p class="name"><?php comment_author(); ?></p>
					<?php comment_text(); ?>
                    <?php edit_comment_link( esc_html__( '<i class="fa fa-pencil"></i> Edit', 'ninezakat' ), ' ' ); ?>
                    <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); ?>
                    <span class="meta-data"><time class="comment-date" pubdate datetime="<?php comment_time( 'c' ); ?>"><?php comment_date(); ?> at <?php comment_time(); ?></time></span>
					<?php if ( $comment->comment_approved == '0' ) : ?>
						<em><?php _e( 'Your comment is awaiting moderation.', 'ninezakat' ); ?></em>
					<?php endif; ?>
					</div>
				</li>
            </ul>
		</div>
	  <?php
		break;
	  endswitch;
	 }
	endif;