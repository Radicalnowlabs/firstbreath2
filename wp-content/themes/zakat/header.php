	<!DOCTYPE html>
	<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
	<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
	<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
	<!--[if gt IE 8]><!--> <html class="no-js" <?php language_attributes(); ?> > <!--<![endif]-->
	

	<head>
	
		<!--[if IE]>
		<meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'>
		<![endif]-->
	
		<!-- Meta UTF8 charset -->
		<meta charset="<?php bloginfo( 'charset' ); ?>" />
	
		<!-- Basic page information --> 
		<meta name="author" content="<?php echo esc_attr( get_theme_mod( 'nineauthor' ) ) ?>">
		<meta name="description" content="<?php echo esc_attr( get_theme_mod( 'ninetheme_description' ) ) ?>">
		<meta name="keywords" content="<?php echo esc_attr( get_theme_mod( 'ninetheme_keywords' ) ) ?>">
		<link rel="icon" href="<?php echo esc_url( get_theme_mod( 'favicon' ) ) ?>">
		
		
		<!-- viewport settings -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

		<?php wp_head(); ?>
	</head>

	<!-- BODY START=========== -->
	<body <?php body_class(); ?>>
	
	<?php if (esc_attr( get_theme_mod( 'preloader' ) ) ) : ?>
		<!-- PRELOADING -->
        <div id="preload">
        	<div class="preload">
                <div class="loader">
                    Loading...
                </div>
            </div>
        </div> 
	<?php endif; ?>	


	
	
	