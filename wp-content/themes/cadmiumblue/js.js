//
$ = jQuery;

// key is url, value is { html: string, menu: string, title: string }
cache = {};

// todo left and right arrows

// ajax everything!
// TODO make this work in browsers other than firefox
if( history.pushState ){
	$(document).delegate( 'a', 'click', function(e){
		href = this.href;
		
		if( e.metaKey ){
			// dont intercept cmd click
			return true;
		} else if( document.location.host != $(this).eq(0)[0].host && href ){
			// open off site links in another window
			window.open( href,' _blank' );
		} else if( href.indexOf('wp-admin/') > -1 ){
			// dont try to ajax admin actions
			return true;
		} else if( href.indexOf('.jpg') > -1 ){
			// TODO change this, quick fix to not ajax jpgs
			return true;
		} else if( href ){
			// normal ajax
			handle( href );
		};
		
		return false;
	} );
	
	$(document).keydown( function(e){
		//console.log(e.keyCode);
		switch( e.keyCode ){
			case 37:
				// left on single portfolio page
				href = $('div.next a').attr( 'href' );
				break;
			
			case 39:
				// right on single portfolio page
				href = $('div.prev a').attr( 'href' );
				break;
			
			case 38:
				// up on sub category to parent or parent to main
				// todo clean up, implement from single page
				href = $('a.current').parents('li').parents('ul').eq(0).prev().children('a').attr('href') || $('a.current').parents('li').prev().children('a').attr( 'href' );
				break;
				
			default:
				href = false;
				break;
		}
		
		console.log( e.keyCode, href );
		
		if( href ){
			handle( href );
		}
	} );
	
	// handle back & forward browser events
	window.onpopstate = function(e){
		href = e.currentTarget.location.href;
	
		if( cache[ href ] ){
			page( href, false );
		};
	};
};

/*
*	handles ajaxing for page content or pulling from cache
*	@param string
*/
function handle( href ){
	$('#main').fadeTo( 100, .5 );
	
	if( cache[href] ){
		page( href, true );
	} else {
		$.ajax( {
			dataType: 'json',
			url: href,
			success: function( json, status, jx ){
				cache[ this.url ] = {
					html: json.html,
					menu: json.menu,
					title: json.title
				};
	
				page( this.url, true );
			}
		} );
	}
}

/*
*	actual dom manipulation. cache must be set by the time this is called
*	@param string
*	@param bool whether to add this url to the cache
*/
function page( href, push ){
	$('#main').replaceWith( cache[ href ].html ).hide(); 
	$('#mainnav').html( cache[ href ].menu );
	$('title').html( cache[ href ].title );
	
	if( push )
		window.history.pushState( cache[ href ].html, 'Title', href );
		
	window.scrollTo( 0, 0 );
}