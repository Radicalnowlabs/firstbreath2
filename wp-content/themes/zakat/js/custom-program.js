jQuery(window).load(function() {	
jQuery(document).ready(function($) {

	var owl = $(".projectsSections"+projectss.id+"");
 
	  owl.owlCarousel({
		  itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 2],
			[700, 2],
			[1000, 3],
			[1200, 3],
			[1600, 3]
		  ],
		  pagination : true,
		  navigation : false,
	  });
	
});
});