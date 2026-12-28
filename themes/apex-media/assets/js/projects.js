/**
 * Portfolio grid (patterns/projects.php) filter: turns the list of project types into buttons that
 * show only that type's projects, with "All" first. The type is kept in the address
 * (/portfolio/?type=film), so a filtered view can be linked to.
 *
 * Without JavaScript every project shows.
 */
( function () {
	document.querySelectorAll( '.apex-projects' ).forEach( function ( section ) {
		var list = section.querySelector( '.apex-projects__filter' );
		var grid = section.querySelector( '.apex-projects__grid' );
		if ( ! list || ! grid ) {
			return;
		}

		var tiles = Array.prototype.slice.call( grid.children );
		var buttons = [];

		function addButton( item, name, type ) {
			var button = document.createElement( 'button' );
			button.type = 'button';
			button.textContent = name;
			button.addEventListener( 'click', function () {
				show( type );
				var url = new URL( window.location.href );
				if ( type ) {
					url.searchParams.set( 'type', type );
				} else {
					url.searchParams.delete( 'type' );
				}
				window.history.replaceState( null, '', url );
			} );
			item.replaceChildren( button );
			buttons.push( { button: button, type: type } );
		}

		var all = document.createElement( 'li' );
		addButton( all, 'All', '' );
		list.querySelectorAll( 'a' ).forEach( function ( link ) {
			var type = new URL( link.href ).searchParams.get( 'type' );
			if ( type ) {
				addButton( link.parentElement, link.textContent, type );
			}
		} );
		list.prepend( all );

		// Tells screen reader users how many projects are showing
		var status = document.createElement( 'p' );
		status.className = 'screen-reader-text';
		status.setAttribute( 'role', 'status' );
		list.after( status );

		function show( type ) {
			var count = 0;
			tiles.forEach( function ( tile ) {
				tile.hidden = !! type && ! tile.classList.contains( 'apex_project_type-' + type );
				count += tile.hidden ? 0 : 1;
			} );
			buttons.forEach( function ( entry ) {
				entry.button.setAttribute( 'aria-pressed', String( entry.type === type ) );
			} );
			status.textContent = count + ( count === 1 ? ' project' : ' projects' );
			window.dispatchEvent( new Event( 'resize' ) ); // the photos' parallax (work.js) follows the new layout
		}

		// An unknown type in the address shows everything
		var asked = new URLSearchParams( window.location.search ).get( 'type' );
		show( buttons.some( function ( entry ) { return entry.type === asked; } ) ? asked : '' );
	} );
}() );
