<?php
/**
 * The template for displaying the footer
 *
 *
 * @package WordPress
 * @subpackage ninezakat
 * @since ninezakat 1.0
 */
?>
	<?php if ( get_theme_mod('footertop') == 'show') : ?>
		<footer class="footer-top">
			<div class="container">
				<div class="row">
				<?php dynamic_sidebar( 'footer' ); ?>
				</div>
			</div>
		</footer>
	<?php endif; ?>
	
	<?php if ( get_theme_mod('footerbottom') == 'show') : ?>
		<!-- FOOTER -->
        <footer class="footer-bottom-main">
        	<div class="container">
            	<div class="row">
                	
                	<div class="col-md-3 col-lg-3">
                        <h3 class="uppercase"><?php echo esc_attr( get_theme_mod( 'footerpowered' ) ) ?></h3>
                        <p><?php echo esc_attr( get_theme_mod( 'footerabout' ) ) ?></p>
                        <div class="social">
							<?php if(esc_url( get_theme_mod( 'twitter' ) )) : ?>
                            <a href="<?php echo esc_url(get_theme_mod('twitter') ); ?>">
                                <span class="fa-stack fa-lg">
                                    <i class="fa fa-circle fa-stack-2x"></i>
                                    <i class="fa fa-twitter fa-stack-1x fa-inverse"></i>
                                </span>
                            </a>
                             <?php endif ?>
							 <?php if(esc_url( get_theme_mod( 'facebook' ) )) : ?>
                            <a href="<?php echo esc_url(get_theme_mod('facebook') ); ?>">
                                <span class="fa-stack fa-lg">
                                    <i class="fa fa-circle fa-stack-2x"></i>
                                    <i class="fa fa-facebook fa-stack-1x fa-inverse"></i>
                                </span>
                            </a>
                             <?php endif ?>
							 <?php if(esc_url( get_theme_mod( 'googleplus' ) )) : ?>
                            <a href="<?php echo esc_url(get_theme_mod('googleplus') ); ?>">
                                <span class="fa-stack fa-lg">
                                    <i class="fa fa-circle fa-stack-2x"></i>
                                    <i class="fa fa-google-plus fa-stack-1x fa-inverse"></i>
                                </span>
                            </a>
							 <?php endif ?>
							  
                    	</div>
                    </div>
                    
                    <div class=" col-md-3 col-lg-3">
                    	<h3 class="uppercase"><?php echo esc_attr( get_theme_mod( 'footercontact' ) ) ?></h3>
                        
                        <div class="address">
                        	<div class="icon">
                            	<i class="fa fa-lg fa-home"></i>
                            </div>
                            <p><?php echo esc_attr( get_theme_mod( 'footeradress' ) ) ?></p>
                        </div>
                        
                        <div class="address">
                        	<div class="icon">
                            	<i class="fa fa-lg fa-phone"></i>
                            </div>
                            <p><?php echo esc_attr( get_theme_mod( 'footerphone' ) ) ?></p>
                        </div>
                        
                        <div class="address">
                        	<div class="icon">
                            	<i class="fa fa-lg fa-envelope"></i>
                            </div>
                            <p><a href="mailto:<?php echo esc_attr( get_theme_mod( 'footermail' ) ) ?>"><?php echo esc_attr( get_theme_mod( 'footermail' ) ) ?></a></p>
							
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                    	<h3 class="uppercase"><?php echo esc_attr( get_theme_mod( 'footernews' ) ) ?></h3>
                        <p><?php echo esc_attr( get_theme_mod( 'footernewsdesc' ) ) ?></p>
                        <div id="newsletter" class="row">
						<?php dynamic_sidebar( 'newsletter' ); ?>
                         
                        </div>
                    </div>

                </div>
            </div>
        </footer>
        <?php endif; ?>
		
        <?php if ( get_theme_mod('subfooter') == 'show') : ?>
        <!-- SUBFOOTER -->
        <div class="subfooter">
        	<div class="container">
            	<div class="row">
                	<div class="col-lg-12">
                    	<p class="pull-left"><?php echo esc_attr( get_theme_mod( 'footerpoweredbottom' ) ) ?></p>
                        
                        <ul class="list-unstyled list-inline pull-right">
                        	<li><a href="<?php echo esc_url(get_theme_mod('footerbl1') ); ?>"><?php echo esc_attr( get_theme_mod( 'footerbt1' ) ) ?></a></li>
                            <li><a href="<?php echo esc_url(get_theme_mod('footerbl2') ); ?>"><?php echo esc_attr( get_theme_mod( 'footerbt2' ) ) ?></a></li>
                            <li><a href="<?php echo esc_url(get_theme_mod('footerbl3') ); ?>"><?php echo esc_attr( get_theme_mod( 'footerbt3' ) ) ?></a></li>
                            <li><a href="<?php echo esc_url(get_theme_mod('footerbl4') ); ?>"><?php echo esc_attr( get_theme_mod( 'footerbt4' ) ) ?></a></li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
		<?php endif; ?>
		
	<?php wp_footer(); ?>
	</body>
</html>
