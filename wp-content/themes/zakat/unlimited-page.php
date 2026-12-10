<?php
/*
Template name: Unlimited Template
*/
get_header(); 
?>


	<!-- NAVIGATION -->
	<header class="banner">
		<nav class="navbar navbar-custom" role="navigation">
		  <!-- We use the fluid option here to avoid overriding the fixed width of a normal container within the narrow content columns. -->
			<div class="container">
				<div data-scroll-header class="navbar-header">
					<button type="button" class="navbar-toggle">
						<span class="sr-only"><?php esc_html_e( 'Toggle navigation' , 'zakat' ); ?></span>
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
				<ul id="menu-menu-1" class="nav navbar-nav navbar-right nav-effect uppercase">
					<?php
				
						$contents = rwmb_meta('rnr_section_name', 'type=text');
						$socialurl = rwmb_meta('rnr_section_url', 'type=text');

						if(($contents && $socialurl ) !=''){
							foreach (array_combine($contents, $socialurl) as $content => $url) {
								echo ' 	<li><a data-scroll="" href="'. $url .'"><span data-hover="'.esc_html($content).'">'.esc_html($content).'</span></a></li>'; 
							}
						}
					
					?>
				</ul>
			</div><!-- /.navbar-collapse -->
		  </div>
		</nav>
	</header>

	<?php 
		if ( have_posts() ) :
			while ( have_posts() ) : the_post();  
				the_content(); 
			endwhile; 
		endif; 
	?>
	<?php get_footer(); ?>