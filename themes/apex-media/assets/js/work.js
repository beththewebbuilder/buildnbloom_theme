/**
 * Project tiles in Our work (patterns/work.php) and the Portfolio grid (patterns/projects.php), and
 * the photos in the service rows (patterns/service-rows.php) and story (patterns/story.php), all called
 * tiles here:
 *
 * - Wipe in: tiles wipe up into place as they scroll into view. Each one is uncovered from the
 *   bottom up while rising a little, the tiles in a row one just after another. Tiles already on
 *   screen when the page loads just show.
 * - Parallax: each photo is a little taller than its tile and moves up a little more slowly than
 *   the page as it scrolls, so it seems to sit behind the tile.
 *
 * Without JavaScript, or with reduced motion turned on, the tiles just show, with still photos.
 */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var STAGGER = 90; // ms between tiles revealed together
	var DEPTH = 0.07; // how far the photos move: 7% of their height per screen height scrolled

	document.querySelectorAll( '.apex-work__grid, .apex-projects__grid, .apex-service-rows__list, .apex-story' ).forEach( function ( grid ) {
		var tiles = Array.prototype.slice.call( grid.querySelectorAll( ':scope > :is(.wp-block-build-n-bloom-blocks-grid-card, .wp-block-post), :scope > .apex-service-row > .wp-block-image, :scope > .apex-story__photo' ) );
		if ( ! tiles.length ) {
			return;
		}
		wipeIn( tiles );
		parallax( grid, tiles );
	} );

	function wipeIn( tiles ) {
		if ( ! Element.prototype.animate ) {
			return;
		}

		// Only tiles still below the screen wait to be revealed
		var waiting = tiles.filter( function ( tile ) {
			return tile.getBoundingClientRect().top > window.innerHeight * 0.94;
		} );
		if ( ! waiting.length ) {
			return;
		}
		waiting.forEach( function ( tile ) {
			tile.classList.add( 'is-waiting' );
			// Gets the photo ready now, so it isn't blank for a moment as the tile is uncovered
			tile.querySelectorAll( 'img' ).forEach( function ( img ) {
				if ( img.decode ) {
					img.decode().catch( function () {} );
				}
			} );
		} );

		// Reveals each tile once its top is 10% up from the bottom of the screen. The area watched
		// reaches far above the screen too, so tiles skipped past (a jump down the page, or a reload
		// further down) are revealed rather than left hidden.
		var observer = new IntersectionObserver( function ( entries ) {
			var shown = 0;
			entries.forEach( function ( entry ) {
				if ( ! entry.isIntersecting ) {
					return;
				}
				var tile = entry.target;
				observer.unobserve( tile );
				tile.classList.remove( 'is-waiting' );
				tile.animate(
					[
						{ clipPath: 'inset(100% 0 0 0 round 10px)', transform: 'translateY(40px)' },
						{ clipPath: 'inset(0 0 0 0 round 10px)', transform: 'none' },
					],
					{ duration: 950, delay: shown * STAGGER, easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)', fill: 'backwards' }
				);
				shown++;
			} );
		}, { rootMargin: '100000px 0px -10% 0px' } );

		waiting.forEach( function ( tile ) {
			observer.observe( tile );
		} );
	}

	function parallax( grid, tiles ) {
		var photos = tiles.map( function ( tile ) {
			return tile.querySelector( '.bnb-card__media img, .apex-projects__photo img, .apex-service-row > .wp-block-image img, .apex-story__photo img' );
		} );

		// The taller photos (see .has-parallax in style.css)
		grid.classList.add( 'has-parallax' );

		var frame = 0;
		function update() {
			frame = 0;
			var screen = window.innerHeight;
			tiles.forEach( function ( tile, i ) {
				var photo = photos[ i ];
				var box = tile.getBoundingClientRect();
				if ( ! photo || box.bottom < -screen * 0.2 || box.top > screen * 1.2 ) {
					return; // off screen, or hidden on phones
				}
				// How far the tile's middle is from the middle of the screen, in screen heights
				var fromMiddle = ( box.top + box.height / 2 ) / screen - 0.5;
				photo.style.setProperty( '--apex-parallax', ( fromMiddle * -100 * DEPTH ).toFixed( 2 ) + '%' );
			} );
		}
		function onScroll() {
			if ( ! frame ) {
				frame = requestAnimationFrame( update );
			}
		}
		update();

		// Only follows scrolling while the tiles are near the screen
		new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) {
				window.addEventListener( 'scroll', onScroll, { passive: true } );
				window.addEventListener( 'resize', onScroll );
				update();
			} else {
				window.removeEventListener( 'scroll', onScroll );
				window.removeEventListener( 'resize', onScroll );
			}
		}, { rootMargin: '20% 0px' } ).observe( grid );
	}
}() );
