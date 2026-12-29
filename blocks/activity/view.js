/* evive #869: Activity card. The steps light up one by one (1.7 s each), the meter follows meterValues, a pause,
   then it starts again. Pauses while the card is off screen. Never runs with reduced motion: then all steps stay
   visible, as without JavaScript. */
( function () {
	'use strict';
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	document.querySelectorAll( '[data-evive-activity]' ).forEach( function ( card ) {
		var steps = card.querySelectorAll( '.evive-activity__step' );
		if ( steps.length < 2 ) {
			return;
		}
		var bar = card.querySelector( '.evive-activity__bar > span' );
		var pct = card.querySelector( '[data-evive-activity-pct]' );
		var values = ( card.getAttribute( 'data-evive-activity' ) || '' ).split( ',' ).filter( Boolean ).map( Number );
		var n = -1;
		var timer = 0;
		var running = false;
		function show( k ) {
			steps.forEach( function ( step, j ) {
				step.classList.toggle( 'is-on', j <= k );
				step.classList.toggle( 'is-now', j === k );
			} );
			if ( values.length ) {
				var v = values[ Math.min( values.length - 1, Math.max( 0, k ) ) ];
				if ( bar ) {
					bar.style.setProperty( '--evive-activity-v', v + '%' );
				}
				if ( pct ) {
					pct.textContent = v + '%';
				}
			}
		}
		function tick() {
			n++;
			if ( n >= steps.length ) {
				steps.forEach( function ( step ) {
					step.classList.remove( 'is-now' );
				} );
				n = -2;
				timer = setTimeout( tick, 3200 );
				return;
			}
			if ( n < 0 ) {
				n = -1;
				show( -1 );
				timer = setTimeout( tick, 600 );
				return;
			}
			show( n );
			timer = setTimeout( tick, 1700 );
		}
		card.classList.add( 'is-running' );
		show( -1 );
		new IntersectionObserver( function ( entries ) {
			var inView = entries[ 0 ].isIntersecting;
			if ( inView && ! running ) {
				running = true;
				timer = setTimeout( tick, 500 );
			} else if ( ! inView && running ) {
				running = false;
				clearTimeout( timer );
			}
		} ).observe( card );
	} );
} )();
