tinymce.PluginManager.add('ninethemeShortcodes', function(ed, url) {

    // Add a button that opens a window
    ed.addButton('ninetheme_button', {
        type: 'splitbutton',
        text: '',
        icon: 'emoticons',
        tooltip: 'Ninetheme Shortcodes',        
        menu:   [
		
					
					{
                        text: 'Intro',
                        onclick: function() {
                            ed.insertContent('[intro titlefirst=\"FUTURES\" titlesecond=\"FOR CHILDREN\" description="Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat." buttontext=\"Buy Now\" buttonlink=\"www.localhost.com\"]');
                        }
                    },
					
					{
                        text: 'About',
                        onclick: function() {
                            ed.insertContent('[about img=\"img_url\" heading=\"Nunc id enim suscipit\" descriptionfirst=\"Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. \" descriptionsecond=\"Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.\" descriptionthird=\"Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.\"]');
                        }
                    },
					{
                        text: 'Services',
                        onclick: function() {
                            ed.insertContent('[services_container]\
							[services icon=\"pencil\" heading=\"education\" description=\"Donec quis nisi a risus egestas consectetur ultrices congue tellus. Aliquam erat volutpat. Quisque purus ipsum, accumsan vitae accumsan sagittis, vulputate non lorem. Vestibulum cursus,\" buttontext=\"Read More\" buttonlink=\"#\"]\
							[services icon=\"stethoscope\" heading=\"health\" description=\"Donec quis nisi a risus egestas consectetur ultrices congue tellus. Aliquam erat volutpat. Quisque purus ipsum, accumsan vitae accumsan sagittis, vulputate non lorem. Vestibulum cursus,\" buttontext=\"Read More\" buttonlink=\"#\"]\
							[services icon=\"umbrella\" heading=\"protect\" description=\"Donec quis nisi a risus egestas consectetur ultrices congue tellus. Aliquam erat volutpat. Quisque purus ipsum, accumsan vitae accumsan sagittis, vulputate non lorem. Vestibulum cursus,\" buttontext=\"Read More\" buttonlink=\"#\"]\
							[services icon=\"cutlery\" heading=\"food aid\" description=\"Donec quis nisi a risus egestas consectetur ultrices congue tellus. Aliquam erat volutpat. Quisque purus ipsum, accumsan vitae accumsan sagittis, vulputate non lorem. Vestibulum cursus,\" buttontext=\"Read More\" buttonlink=\"#\"]\
							[/services_container]');
                        }
                    },
					{
                        text: 'Program',
                        onclick: function() {
                            ed.insertContent('[program program_category=\"\" post_number=\"3\" ][/program]');
                        }
                    },
					{
                        text: 'Milestone',
                        onclick: function() {
                            ed.insertContent('  [milestone data=\"78\" dataspeed=\"10000\" heading=\"program\" icon=\"cubes\"]\
												[milestone data=\"1453\" dataspeed=\"10000\" heading=\"children\" icon=\"child\"]\
												[milestone data=\"495\" dataspeed=\"10000\" heading=\"charitable\" icon=\"users\"]\
												[milestone data=\"17178\" dataspeed=\"10000\" heading=\"donation\" icon=\"usd\"]');
                        }
                    },
					
					{
                        text: 'Stories',
                        onclick: function() {
                            ed.insertContent('[stories_container]\
							[stories post_number=\"4\" program_category=\"all\" ]\
							[/stories_container]\
							[progress heading=\"You’ve helped us raise a staggering\" total=\"$53.426\" progress=\"70\" ]\
							[donate description=\"Pellentesque eu malesuada nisi. Phasellus eget ornare arcu, et condimentum arcu. Phasellus vitae posuere nisi, at venenatis velit. Morbi lacinia lacus non consectetur accumsan\" buttontext=\"Read More\" buttonlink=\"#\"]');
                        }
                    },
					{
                        text: 'Gallery',
                        onclick: function() {
                            ed.insertContent('  [gallerys img=\"img_url\" title=\"Sed at rutrum felis\" description=\"Phasellus eget ornare arcu, et condimentum arcu.\" img2=\"img_url\"]\
												[gallerys img=\"img_url\" title=\"Sed at rutrum felis\" description=\"Phasellus eget ornare arcu, et condimentum arcu.\" img2=\"img_url\"]\
												[gallerys img=\"img_url\" title=\"Sed at rutrum felis\" description=\"Phasellus eget ornare arcu, et condimentum arcu.\" img2=\"img_url\"]\
												[gallerys img=\"img_url\" title=\"Sed at rutrum felis\" description=\"Phasellus eget ornare arcu, et condimentum arcu.\" img2=\"img_url\"]\
												[gallerys img=\"img_url\" title=\"Sed at rutrum felis\" description=\"Phasellus eget ornare arcu, et condimentum arcu.\" img2=\"img_url\"]\
												[gallerys img=\"img_url\" title=\"Sed at rutrum felis\" description=\"Phasellus eget ornare arcu, et condimentum arcu.\" img2=\"img_url\"]\
												[gallerys img=\"img_url\" title=\"Sed at rutrum felis\" description=\"Phasellus eget ornare arcu, et condimentum arcu.\" img2=\"img_url\"]');
                        }
                    },
					
		{
			text: 'Events',
			onclick: function() {
				ed.insertContent('[events_container]\
				[eventfirst title=\"See Where We Active\" description=\"Donec quis nisi a risus egestas consectetur ultrices congue tellus. Aliquam erat volutpat. Quisque purus ipsum, accumsan vitae accumsan\"  heading=\"Upcoming Events\"]\
				[events_slider_container]\
					[events_slider][/events_slider]\
				[/events_slider_container]\
				[/events_container]');
			}
		},
					{
                        text: 'Sponsor',
                        onclick: function() {
                            ed.insertContent('[sponsor_container title=\"Our Sponspors\" ]\
							[sponsor img=\"img_url\"]\
							[sponsor img=\"img_url\"]\
							[sponsor img=\"img_url\"]\
							[sponsor img=\"img_url\"]\
							[sponsor img=\"img_url\"]\
							[sponsor img=\"img_url\"]\
							[/sponsor_container]');
                        }
                    },
						{
                        text: 'Elements',
                        menu: [ 	
						
								{
									text: 'Grid container',
									onclick: function() {
										ed.insertContent('	[container][/container]');
									}
								},
								{
									text: 'Grid row',
									onclick: function() {
										ed.insertContent('	[row][/row]');
									}
								},
								{
									text: 'Grid columns',
									onclick: function() {
										ed.insertContent('	[column column_number=\"The numbers between 1 and 12\" ][/column]');
									}
								},
								{
									text: 'Html headins',
									onclick: function() {
										ed.insertContent('	[heading heading_number=\"The numbers between 1 and 6\" margin_bottom=\"30\" font_weight=\"600\"]text here[/heading]');
									}
								},
						]
                    },
                ],

    });

});