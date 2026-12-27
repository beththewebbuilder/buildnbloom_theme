/**
 * Full-service production (patterns/fullservice.php): on wider screens the services' photos show in
 * one large frame beside the list that stays in view while the list scrolls past. The service
 * crossing the middle of the screen is highlighted and its photo fades in.
 *
 * The frame is built here from each service's own photo, so a photo is only ever changed in one
 * place. Without JavaScript, and on phones (see style.css), each service shows its own photo instead.
 */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	document.querySelectorAll( '.apex-fullservice' ).forEach( function ( section ) {
		var body = section.querySelector( '.apex-fullservice__body' );
		var items = Array.prototype.slice.call( section.querySelectorAll( '.apex-fullservice__item' ) );
		if ( ! body || ! items.length ) {
			return;
		}

		// The frame: one photo per service, stacked, plus the viewfinder corners (CSS)
		var panel = document.createElement( 'div' );
		panel.className = 'apex-fullservice__panel';
		panel.setAttribute( 'aria-hidden', 'true' ); // the same photos are in the list
		var frame = document.createElement( 'div' );
		frame.className = 'apex-fullservice__frame';
		panel.appendChild( frame );

		var shots = items.map( function ( item ) {
			var source = item.querySelector( 'img' );
			var shot = document.createElement( 'img' );
			shot.className = 'apex-fullservice__shot';
			shot.alt = '';
			shot.decoding = 'async';
			if ( source ) {
				shot.src = source.currentSrc || source.src;
				if ( source.srcset ) {
					shot.srcset = source.srcset;
					shot.sizes = '(min-width: 861px) 55vw, 100vw';
				}
			}
			frame.appendChild( shot );
			return shot;
		} );

		body.insertBefore( panel, body.firstChild );
		section.classList.add( 'is-enhanced' );

		function activate( index ) {
			items.forEach( function ( item, i ) {
				item.classList.toggle( 'is-active', i === index );
				shots[ i ].classList.toggle( 'is-active', i === index );
			} );
		}
		activate( 0 );

		// A line across the middle of the screen: the service it crosses is the active one
		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					activate( items.indexOf( entry.target ) );
				}
			} );
		}, { rootMargin: '-50% 0px -50% 0px' } );
		items.forEach( function ( item ) {
			observer.observe( item );
		} );
	} );
}() );
