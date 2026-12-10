
		
		 <!-- NAVIGATION -->
        <header class="banner page-headers">
            <nav class="navbar navbar-custom" role="navigation">
              <!-- We use the fluid option here to avoid overriding the fixed width of a normal container within the narrow content columns. -->
				<div class="container">
					<div data-scroll-header class="navbar-header">
						<button type="button" class="navbar-toggle">
							<span class="sr-only">Toggle navigation</span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
						</button>
						<?php if (esc_url( get_theme_mod( 'logo' ) )) : ?>
							<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( get_theme_mod( 'logo' ) ) ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>"></a>
						<?php  else : ?>
							<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="http://placehold.it/176x55&text=logo" alt=""></a>
						<?php endif; ?>
					
					</div>
        
                <div class="collapse navbar-collapse" id="nav">
					<?php 
						wp_nav_menu(array(
							'theme_location' 	=> 'main-menu',
							'container' 		=> '',
							'fallback_cb' 		=> 'show_top_menu',
							'menu_class' 		=> 'nav navbar-nav navbar-right nav-effect uppercase',
							'menu_id' 			=> '',
							'echo' 				=> true,
							'walker' 			=> new description_walker(),
							'depth' 			=> 2 
						)); 
					?> 
                </div><!-- /.navbar-collapse -->
              </div>
            </nav>
        </header>
		<?php 
		$rnr_disable_title 			= 	rwmb_meta( 'rnr_disable_title' );
		$rnr_bread 					= 	rwmb_meta( 'rnr_bread' );
		?>
		 <!--END Header bar-->
	   <div class="bread-container">
		   <div class="container">
			   <div class="row">
					<?php  if( ( $rnr_disable_title ) != true ): ?>
					<div class="col-sm-6 breadcrumbs left">
						<?php single_post_title(); ?>
					</div> 
					<?php endif; ?>
					
					<div class="col-sm-6 right" <?php  if( ( $rnr_bread ) != true ): ?>style="display:none;"<?php endif; ?>>
						<?php digitalstore_breadcrubms(); ?>
				   </div>
				  
			   </div>
		   </div>
	   </div>
		
	