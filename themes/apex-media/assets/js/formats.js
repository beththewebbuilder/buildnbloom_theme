/**
 * One shoot, every format (patterns/formats.php): shows one project at a time, with a button for each
 * one under the intro. The buttons are the projects' names, so they follow the names in the editor.
 *
 * Without JavaScript the projects show one under another.
 */
( function () {
	document.querySelectorAll( '.apex-formats' ).forEach( function ( section ) {
		var head = section.querySelector( '.apex-formats__head' );
		var sets = Array.prototype.slice.call( section.querySelectorAll( '.apex-formats__set' ) );
		if ( ! head || sets.length < 2 ) {
			return;
		}

		var row = document.createElement( 'div' );
		row.className = 'apex-formats__buttons';
		row.setAttribute( 'role', 'group' );
		row.setAttribute( 'aria-label', 'Choose a project' );

		var buttons = sets.map( function ( set, i ) {
			var name = set.querySelector( 'h3' );
			var button = document.createElement( 'button' );
			button.type = 'button';
			button.textContent = name ? name.textContent : 'Project ' + ( i + 1 );
			button.addEventListener( 'click', function () {
				show( i );
			} );
			row.appendChild( button );
			return button;
		} );

		function show( chosen ) {
			sets.forEach( function ( set, i ) {
				set.hidden = i !== chosen;
				buttons[ i ].setAttribute( 'aria-pressed', String( i === chosen ) );
			} );
		}

		// Hidden photos aren't loaded, so they're fetched as soon as someone reaches for the buttons
		function load() {
			section.querySelectorAll( 'img' ).forEach( function ( img ) {
				img.loading = 'eager';
			} );
		}
		[ 'pointerenter', 'focusin', 'touchstart' ].forEach( function ( type ) {
			row.addEventListener( type, load, { once: true, passive: true } );
		} );

		section.classList.add( 'is-enhanced' );
		head.appendChild( row );
		show( 0 );
	} );
}() );
