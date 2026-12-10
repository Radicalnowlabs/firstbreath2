jQuery(document).ready(function($) {
   
   'use strict';
   
   //ON-DEMAND STICKY HEADER
	var options = {
    offset: 300,
    classes: {
        clone:   'banner--clone',
        stick:   'banner--stick',
        unstick: 'banner--unstick'
    	}
	};
	
	// Initialise with options
	var banner = new Headhesive('.banner', options);
	
	/**
	 * Need to use the JS version, rather than the data-* attributes.
	 */
	$('.navbar-toggle').on('click', function () {
		$('.collapse').collapse('toggle');
	});


   
	
	//SMOOTH SCROLL
	smoothScroll.init({
		speed: 500, // How fast to complete the scroll in milliseconds
		easing: 'easeInOutCubic', // Easing pattern to use
		updateURL: false, // Boolean. Whether or not to update the URL with the anchor hash on scroll
		callbackBefore: function ( toggle, anchor ) {}, // Function to run before scrolling
		callbackAfter: function ( toggle, anchor ) {} // Function to run after scrolling
	 });
	 
	  //FlexSlider
	  $('.flexslider').flexslider({
        animation: "slide",
        start: function(slider){
          $('body').removeClass('loading');
        }
      });
	
	  
	
	//FIX HOVER EFFECT ON IOS DEVICES
	document.addEventListener("touchstart", function(){}, true);
 
});


$(window).load(function(){
	
	
	
    //PRELOADER
    $('#preload').delay(350).fadeOut('slow'); // will fade out the white DIV that covers the website.
	
});




