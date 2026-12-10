jQuery(document).ready(function($) {
   
   'use strict';
   


	//MILESTONE
    $('.timer').countTo();


	//MAGNIFIC POPUP IMAGE
	$('.image-link').magnificPopup({
		type:'image',
		gallery: {
			enabled: true,
			navigateByImgClick: true,
			preload: [0,1] // Will preload 0 - before current, and 1 after the current image
		},
		
	});	
	
	
	//OWLCAROUSEL SERVICES
	var owl = $("#services");
 
	  owl.owlCarousel({
		  itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 2],
			[700, 2],
			[1000, 4],
			[1200, 4],
			[1600, 4]
		  ],
		  pagination : false,
		  navigation : false,
	  });
	
	
	//OWLCAROUSEL PROGRAM
	var owl = $(".programsSection");
 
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
	  
	  //OWLCAROUSEL PROGRAM
	var owl = $(".projectsSection");
 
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
	  
	//OWLCAROUSEL STORIES
	var owl = $(".storiesCarousel");
 
	  owl.owlCarousel({
		  itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 2],
			[700, 2],
			[1000, 4],
			[1200, 4],
			[1600, 4]
		  ],
		  pagination : true,
		  navigation : false,
	  });
	
	
	//OWLCAROUSEL IMAGE GALLERY
	var owl = $(".gallery");
 
	  owl.owlCarousel({
		  itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 4],
			[700, 4],
			[1000, 6],
			[1200, 6],
			[1600, 6]
		  ],
		  pagination : true,
		  navigation : false,
	 });
	  
	  
	// UPCOMING EVENTS SLIDER
	$("#upcoming-events").owlCarousel({
 
		navigation : true, // Show next and prev buttons
		navigationText : ['<div class="icon"><i class="fa fa-lg fa-angle-left"></i></div>','<div class="icon"><i class="fa fa-lg fa-angle-right"></i></div>'],
		slideSpeed : 300,
		pagination:false,
		paginationSpeed : 400,
		singleItem:true
		 
		// "singleItem:true" is a shortcut for:
		// items : 1,
		// itemsDesktop : false,
		// itemsDesktopSmall : false,
		// itemsTablet: false,
		// itemsMobile : false
		 
	});
	
	
	// PARTNERS SLIDER
	var owl = $(".partners");
 
	  owl.owlCarousel({
		  itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 2],
			[700, 4],
			[1000, 4],
			[1200, 4],
			[1600, 4]
		  ],
		  pagination : true,
		  navigation : false,
		  navigationText : ['<i class="fa fa-4x fa-chevron-circle-left"></i>','<i class="fa fa-4x  fa-chevron-circle-right"></i>'],
	  });
	  

	//OWLCAROUSEL NEWS
	var owl = $(".news");
 
	  owl.owlCarousel({
		  autoPlay: false,
		  
		  itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 2],
			[700, 2],
			[1000, 3],
			[1200, 3],
			[1600, 4]
		  ],
		  pagination : false,
		  navigation : false,
	  });
	 
});