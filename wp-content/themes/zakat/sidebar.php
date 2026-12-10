<?php
/**
 * The sidebar containing the main widget area
 *
 * @package WordPress
 * @subpackage ninezakat
 * @since ninezakat 1.0
 */

if (  is_active_sidebar( 'sidebar-1' )  ) : ?>


		<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
			<div id="widget-area" class="widget-area col-lg-3 col-md-3 col-sm-3" >
				<?php dynamic_sidebar( 'sidebar-1' ); ?>
			</div><!-- .widget-area -->
		<?php endif; ?>


<?php endif; ?>
