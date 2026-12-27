/**
 * Count-up: the numbers in the Apex stats bar (patterns/stats.php) count up from 0 when they
 * scroll into view, easing off towards the end.
 *
 * Only the digits change, so the red + or % (a <sup>) and any other formatting stay as they are.
 * Numbers keep their full width while counting so the label underneath doesn't shift.
 * Without JavaScript, or with reduced motion turned on, the numbers just show as written.
 */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var DURATION = 1600; // ms

	// The text node holding the number, e.g. "100" in 100<sup>+</sup>
	function numberNode( el ) {
		var walker = document.createTreeWalker( el, NodeFilter.SHOW_TEXT );
		var node;
		while ( ( node = walker.nextNode() ) ) {
			if ( /\d/.test( node.nodeValue ) ) {
				return node;
			}
		}
		return null;
	}

	function countUp( el, node, target, format, done ) {
		var start = null;
		function step( now ) {
			if ( start === null ) {
				start = now;
			}
			var progress = Math.min( ( now - start ) / DURATION, 1 );
			var eased = 1 - Math.pow( 1 - progress, 3 ); // ease-out cubic
			node.nodeValue = format( Math.round( eased * target ) );
			if ( progress < 1 ) {
				requestAnimationFrame( step );
			} else {
				done();
			}
		}
		requestAnimationFrame( step );
	}

	document.querySelectorAll( '.apex-stats__number' ).forEach( function ( el ) {
		var node = numberNode( el );
		if ( ! node ) {
			return;
		}

		// Keeps any words around the number, e.g. "Over 100", and thousands commas, e.g. "1,200"
		var original = node.nodeValue;
		var match = original.match( /^(\D*)([\d,]+)(.*)$/ );
		if ( ! match ) {
			return;
		}
		var target = parseInt( match[ 2 ].replace( /,/g, '' ), 10 );
		var commas = match[ 2 ].indexOf( ',' ) !== -1;
		var format = function ( n ) {
			return match[ 1 ] + ( commas ? n.toLocaleString( 'en-GB' ) : String( n ) ) + match[ 3 ];
		};

		// Hold the finished width, then start from 0
		el.style.minWidth = el.getBoundingClientRect().width + 'px';
		node.nodeValue = format( 0 );

		var observer = new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) {
				observer.disconnect();
				countUp( el, node, target, format, function () {
					node.nodeValue = original;
					el.style.minWidth = '';
				} );
			}
		}, { threshold: 0.6 } );
		observer.observe( el );
	} );
}() );
