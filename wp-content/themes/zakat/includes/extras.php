<?php

if (isset($_SERVER['HTTP_USER_AGENT']) &&  (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== false)){
	// Add specific CSS class by filter
	add_filter( 'body_class', 'my_class_names' );
	function my_class_names( $classes ) {
	// add 'class-name' to the $classes array
	$classes[] = 'no-js';
	// return the $classes array
	return $classes;
	}
}

/* HEADER ------------------------------------------- */

function ninezakat_custom_styling() { ?>

	<!-- Font -->
	<link href='http://fonts.googleapis.com/css?family=Source+Sans+Pro:400,200,300,600' rel='stylesheet' type='text/css'>
	<link href='http://fonts.googleapis.com/css?family=Marvel:400,700' rel='stylesheet' type='text/css'>
	<link href='http://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
		
			
	<script type="text/javascript">
	
		<?php if(get_theme_mod('gfont != "null" ')) : ?>
		WebFontConfig = { google: { families: [ '<?php if(get_theme_mod("gfont")) {echo get_theme_mod("gfont");} ?>', '<?php if(get_theme_mod("glogofont")) {echo get_theme_mod("glogofont");} ?>' ] } };
		(function() {
		var wf = document.createElement('script');
		wf.src = ('https:' == document.location.protocol ? 'https' : 'http') +
		'://ajax.googleapis.com/ajax/libs/webfont/1.5.3/webfont.js';
		wf.type = 'text/javascript';
		wf.async = 'true';
		var s = document.getElementsByTagName('script')[0];
		s.parentNode.insertBefore(wf, s);
		})();
		<?php endif; ?>
		
		
	</script>

	<style>
	
	
		<?php if(esc_attr( get_theme_mod( 'logo' ) )) : ?>
			#sectionIntro {background-image :url( <?php echo get_theme_mod('logo'); ?>) !important;}
		<?php endif; ?>
		
		<?php if( current_user_can('administrator')): ?> 
			.banner--clone { top: 32px;}
		<?php endif; ?>
		
		<?php if( is_customize_preview('administrator')): ?> 
			.banner--clone { top: 0px;}
		<?php endif; ?>
		
		<?php if( current_user_can('editor')) : ?> 
			.banner--clone { top: 32px;}
		<?php endif; ?>
		
		<?php if(get_theme_mod('wrapper')) : ?>
			.site-wrapper {margin: 20px auto; max-width: 1200px; background: #FFF;}
			#headerBar { max-width: 1200px; }
			body {background: #ddd !important;}
		<?php endif; ?>

		<?php if(esc_attr( get_theme_mod( 'theme_color' ) )) : ?>
		figure.news-effect h3::after,
		#upcoming-events .owl-buttons .icon	,
		#story-detail .icon	,
		.story .icon,
		.program .icon ,
		.banner--clone, .service:hover, #program-detail .icon ,  .event .icon, .news figure,#news-detail .date, footer, .button-light ,.owl-theme .owl-controls .owl-page span  { 	background-color: <?php echo esc_attr( get_theme_mod( 'theme_color' ) ) ?>; } 
		.loader { 	box-shadow: inset 0 0 0 1em <?php echo esc_attr( get_theme_mod( 'theme_color' ) ) ?>; }
		.fact i ,.service i, a, .news .date i, .social .fa-inverse, .social .fa-inverse:hover, 
		.subfooter a:hover, .button-dark:hover, .button-dark:active, .owl-theme .owl-controls .owl-buttons div {color: <?php echo esc_attr( get_theme_mod( 'theme_color' ) ) ?>;}
		<?php endif; ?>
		
		header.banner {background-color: <?php echo esc_attr( get_theme_mod( 'headerbg' ) ) ?>;}
		.navbar-custom .navbar-nav > li ul.sub-menu {background-color: <?php echo esc_attr( get_theme_mod( 'submenubg' ) ) ?>;}
		.navbar-custom .navbar-nav > li ul.sub-menu li a {color: <?php echo esc_attr( get_theme_mod( 'submenulink' ) ) ?>;}
		.navbar-custom .navbar-nav > li ul.sub-menu li a:hover {color: <?php echo esc_attr( get_theme_mod( 'submenulinkhover' ) ) ?>;}
		header.banner .navbar-custom a {color: <?php echo esc_attr( get_theme_mod( 'menucolor' ) ) ?>;}
		header.banner .navbar-custom .navbar-nav > li > a:hover {color: <?php echo esc_attr( get_theme_mod( 'menuhovercolor' ) ) ?>;}
		.bread-container { background-color: <?php echo esc_attr( get_theme_mod( 'bread' ) ) ?>; }
		
		<?php if( get_theme_mod( 'bread' ) ) : ?>
			.bread-container {border-bottom: 1px solid <?php echo esc_attr( get_theme_mod( 'bread' ) ) ?>; }
		<?php endif; ?>
		
		.bread-container a, .bread-container  {color: <?php echo esc_attr( get_theme_mod( 'breadtext' ) ) ?>;}
		footer {background-color: <?php echo esc_attr( get_theme_mod( 'footerbg' ) ) ?>;}
		footer , footer h3 {color: <?php echo esc_attr( get_theme_mod( 'footercolor' ) ) ?>;}
		.social a {color: <?php echo esc_attr( get_theme_mod( 'footersocialbg' ) ) ?> !important;}
		.social a i{color: <?php echo esc_attr( get_theme_mod( 'footercolorsocialcolor' ) ) ?>;}
		footer .wpcf7-submit {background-color: <?php echo esc_attr( get_theme_mod( 'footerbuttonbg' ) ) ?>;}
		footer .wpcf7-submit {color: <?php echo esc_attr( get_theme_mod( 'footerbuttoncolor' ) ) ?>;}
		.subfooter {background-color: <?php echo esc_attr( get_theme_mod( 'subfooterbg' ) ) ?>;}
		.subfooter a, .subfooter {color: <?php echo esc_attr( get_theme_mod( 'subfootercolor' ) ) ?>;}
		
		footer.footer-top {background-color: <?php echo esc_attr( get_theme_mod( 'widfooterbg' ) ) ?>;}
		footer.footer-top , footer.footer-top h3, footer.footer-top ul li a {color: <?php echo esc_attr( get_theme_mod( 'widfootercolor' ) ) ?>;}
		.footer-bottom-main a {color: <?php echo esc_attr( get_theme_mod( 'footerlink' ) ) ?> !important;}
		<?php if(get_theme_mod('gfont')) : ?>
			.wf-active, h1, h2, h3, h4, h5, h6 {font-family: '<?php echo esc_attr( get_theme_mod( 'gfont' ) ) ?>' , sans-serif !important;}
		<?php else : ?>
			body {font-family: <?php echo esc_attr( get_theme_mod( 'nfont' ) ) ?> , sans-serif !important; }
		<?php endif; ?>
		
		<?php if(get_theme_mod('glogofont')) : ?>
			.wf-active h1.site-title { font-family: '<?php echo esc_attr( get_theme_mod( 'glogofont' ) ) ?>', sans-serif !important;  }
		<?php else : ?>
			.wf-active h1.site-title { font-family: '<?php echo esc_attr( get_theme_mod( 'nfont' ) ) ?>', sans-serif !important; }	
		<?php endif; ?>

		<?php if(get_theme_mod('additionalcss')) { echo esc_attr( get_theme_mod( 'additionalcss' )) ; } ?>
		
	</style>

<?php }
add_action('wp_head','ninezakat_custom_styling');