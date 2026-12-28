/**
 * Scroll effects on project pages:
 *
 * - Header photo: draws in to a rounded frame with viewfinder corners as the page starts to scroll.
 * - Main film: grows to its full size as it comes up the screen.
 * - Photo strip (patterns/project-strip.php): stays in place while its photos slide sideways, then the
 *   page carries on. On phones and short screens it's a row to swipe instead.
 *
 * Without JavaScript, or with reduced motion turned on, the header and film just show, and the strip
 * is a row to scroll sideways.
 */
( function () {
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var photo = document.querySelector( '.apex-project-header__photo' );
	var film = document.querySelector( '.apex-project-header__film' );
	var strips = Array.prototype.map.call( document.querySelectorAll( '.apex-strip' ), function ( section ) {
		return {
			section: section,
			stage: section.querySelector( '.apex-strip__stage' ),
			track: section.querySelector( '.apex-strip__track' ),
			run: 0, // how far the photos slide, in pixels; 0 when it's a row to swipe
		};
	} ).filter( function ( strip ) {
		return strip.stage && strip.track;
	} );
	if ( ! photo && ! film && ! strips.length ) {
		return;
	}

	function clamp( v ) {
		return Math.max( 0, Math.min( 1, v ) );
	}

	// Where the space below the sticky header starts
	function headerBottom() {
		return parseFloat( getComputedStyle( document.documentElement ).scrollPaddingTop ) || 0;
	}

	// The section is made taller by the distance the photos slide, so scrolling through it moves them
	function measure() {
		strips.forEach( function ( strip ) {
			strip.section.classList.remove( 'is-pinned' );
			strip.section.style.height = '';
			strip.track.style.transform = '';
			strip.run = 0;
			if ( window.innerWidth <= 860 || window.innerHeight < 540 ) {
				return;
			}
			strip.section.classList.add( 'is-pinned' );
			strip.run = Math.max( 0, strip.track.scrollWidth - strip.section.clientWidth );
			if ( strip.run ) {
				strip.section.style.height = strip.stage.offsetHeight + strip.run + 'px';
			} else {
				strip.section.classList.remove( 'is-pinned' ); // the photos already fit
			}
		} );
	}

	var frame = 0;
	function update() {
		frame = 0;
		if ( photo ) {
			photo.style.setProperty( '--apex-shrink', clamp( ( headerBottom() - photo.getBoundingClientRect().top ) / 420 ).toFixed( 3 ) );
		}
		if ( film ) {
			var top = film.getBoundingClientRect().top / window.innerHeight;
			film.style.setProperty( '--apex-grow', clamp( ( 0.95 - top ) / 0.6 ).toFixed( 3 ) );
		}
		strips.forEach( function ( strip ) {
			if ( strip.run ) {
				var gone = clamp( ( headerBottom() - strip.section.getBoundingClientRect().top ) / strip.run );
				strip.track.style.transform = 'translateX(' + ( -gone * strip.run ).toFixed( 1 ) + 'px)';
			}
		} );
	}
	function onScroll() {
		if ( ! frame ) {
			frame = requestAnimationFrame( update );
		}
	}

	measure();
	update();
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', function () {
		measure();
		update();
	} );

	// Tabbing to a photo that's off to the side scrolls the page until it slides into view
	document.addEventListener( 'focusin', function ( event ) {
		strips.forEach( function ( strip ) {
			if ( ! strip.run || ! strip.track.contains( event.target ) || ! event.target.matches( ':focus-visible' ) ) {
				return;
			}
			var figure = event.target.closest( 'figure' ) || event.target;
			var box = figure.getBoundingClientRect();
			if ( box.left < 0 || box.right > window.innerWidth ) {
				window.scrollBy( { top: box.left - 60, behavior: 'instant' } );
			}
		} );
	} );
}() );
