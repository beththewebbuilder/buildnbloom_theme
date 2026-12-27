/**
 * Strategy statement (patterns/strategy.php): as the big statement scrolls up the screen its words
 * light up one after another, from dim to full strength. They are all lit by the time the statement
 * is a little above the middle of the screen.
 *
 * Each word is wrapped in a <span> so it can be dimmed on its own; the text and any highlight (the
 * red word is a <mark>) stay as they are. Without JavaScript, or with reduced motion turned on,
 * the statement just shows at full strength.
 */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var DIM = 0.22; // opacity of a word that hasn't lit up yet

	function clamp( v ) {
		return Math.max( 0, Math.min( 1, v ) );
	}

	// Wraps every word inside el (including inside a <mark>) in a span, keeping the spaces between them
	function splitWords( el ) {
		var walker = document.createTreeWalker( el, NodeFilter.SHOW_TEXT );
		var nodes = [];
		var node;
		while ( ( node = walker.nextNode() ) ) {
			nodes.push( node );
		}
		var words = [];
		nodes.forEach( function ( text ) {
			var fragment = document.createDocumentFragment();
			text.nodeValue.split( /(\s+)/ ).forEach( function ( part ) {
				if ( ! part ) {
					return;
				}
				if ( /^\s+$/.test( part ) ) {
					fragment.appendChild( document.createTextNode( part ) );
				} else {
					var span = document.createElement( 'span' );
					span.className = 'apex-strategy__word';
					span.textContent = part;
					fragment.appendChild( span );
					words.push( span );
				}
			} );
			text.parentNode.replaceChild( fragment, text );
		} );
		return words;
	}

	document.querySelectorAll( '.apex-strategy__statement' ).forEach( function ( statement ) {
		var words = splitWords( statement );
		if ( ! words.length ) {
			return;
		}

		var frame = 0;
		function update() {
			frame = 0;
			// Starts as the statement's top passes 86% down the screen, done by 36%
			var top = statement.getBoundingClientRect().top / window.innerHeight;
			var lit = clamp( ( 0.86 - top ) / 0.5 ) * words.length;
			words.forEach( function ( word, i ) {
				word.style.opacity = ( DIM + ( 1 - DIM ) * clamp( lit - i ) ).toFixed( 2 );
			} );
		}
		function onScroll() {
			if ( ! frame ) {
				frame = requestAnimationFrame( update );
			}
		}
		update();

		// Only listens to scrolling while the statement is near the screen
		new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) {
				window.addEventListener( 'scroll', onScroll, { passive: true } );
				window.addEventListener( 'resize', onScroll );
				update();
			} else {
				window.removeEventListener( 'scroll', onScroll );
				window.removeEventListener( 'resize', onScroll );
				update(); // leaves it fully lit (scrolled past) or dim (not reached yet)
			}
		}, { rootMargin: '20% 0px' } ).observe( statement );
	} );
}() );
