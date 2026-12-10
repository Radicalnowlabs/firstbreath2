	
	 <?php if ( ot_get_option('mapsdisable') != '2' ){ ?>
	<script type="text/javascript">
		jQuery(document).ready(function($) {
		   'use strict';
			var basic_choropleth = new Datamap({
			  element: document.getElementById("world-map"),
			  projection: 'mercator',
			  fills: {
				defaultFill: "<?php echo esc_attr( ot_get_option( 'mapdefaultcolor' ) ) ?>",
				event: "<?php echo esc_attr( ot_get_option( 'mapcolor' ) ) ?>"
				
			  },
			  data: {
				  <?php $maps = ot_get_option( 'mapscodes' );
				if ($maps) {
					foreach($maps as $key => $value) {
							echo ''.$value['link_title'].': { fillKey: "event" },';
					}
				} else { ?>
				SYR: { fillKey: "event" },
				PAK: { fillKey: "event" },
				SEN: { fillKey: "event" },
				SOM: { fillKey: "event" },
				SDN: { fillKey: "event" },
				TZA: { fillKey: "event" },
				TGO: { fillKey: "event" },
				VUT: { fillKey: "event" },
				VNM: { fillKey: "event" },
				ZMB: { fillKey: "event" },
				ZWE: { fillKey: "event" },
				AFG: { fillKey: "event" },
				AGO: { fillKey: "event" },
				BGD: { fillKey: "event" },
				BFA: { fillKey: "event" },
				KHM: { fillKey: "event" },
				DJI: { fillKey: "event" },
				<?php } ?>
			  }
			});
		});
	</script>
	
	<?php } ?>