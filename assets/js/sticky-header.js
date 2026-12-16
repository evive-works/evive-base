/**
 * evive #513: sticky header. Anchor targets must land below a sticky header, so base.css sets
 * scroll-padding-top from --evive-sticky-header-offset. The header's height depends on the logo, the menu
 * and the screen width (on phones it can wrap to two rows), so this script keeps that variable equal to the
 * header's real height. Without JavaScript the CSS default (6rem) applies.
 */
( function () {
	'use strict';
	var sticky = document.querySelector( 'header.wp-block-template-part > .is-position-sticky' );
	if ( ! sticky ) {
		return;
	}
	var header = sticky.parentElement, root = document.documentElement;
	function set( height ) {
		root.style.setProperty( '--evive-sticky-header-offset', Math.ceil( height ) + 'px' );
	}
	function update() {
		set( header.getBoundingClientRect().height );
	}
	if ( 'ResizeObserver' in window ) {
		// evive #742: the observer's first callback arrives right after layout with the header's size, so nothing
		// is measured while the page is still being built (no forced reflow). The variable is set in the next frame:
		// set right away, it would force a style recalculation on the next observer's callback (a carousel).
		new ResizeObserver( function ( entries ) {
			var box = entries[ 0 ].borderBoxSize && entries[ 0 ].borderBoxSize[ 0 ];
			var height = box ? box.blockSize : entries[ 0 ].contentRect.height;
			requestAnimationFrame( function () {
				set( height );
			} );
		} ).observe( header );
	} else {
		update();
		window.addEventListener( 'resize', update );
	}
}() );
