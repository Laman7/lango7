/* Line the Pro card up with the page's first card, below the title and links. */
( function () {
	var c = document.querySelector( '.lango7-pro-card' ),
		l = c && c.parentNode,
		f = l && l.querySelector( '.lango7-page-nav ~ .lango7-card, .lango7-page-nav ~ * .lango7-card' );
	function a() {
		c.style.marginTop = f && innerWidth >= 1600 ? Math.max( 0, f.getBoundingClientRect().top - l.getBoundingClientRect().top ) + 'px' : '';
	}
	if ( c ) {
		a();
		addEventListener( 'resize', a );
		addEventListener( 'load', a );
	}
} )();
