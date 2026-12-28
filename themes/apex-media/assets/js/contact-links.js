/**
 * "Start a project" and other links to the homepage's contact section (/#contact) go to the contact
 * section on the page being viewed instead, when it has one. On pages without one, and without
 * JavaScript, they go to the homepage's.
 */
( function () {
	if ( ! document.getElementById( 'contact' ) ) {
		return;
	}
	document.querySelectorAll( 'a[href$="/#contact"]' ).forEach( function ( link ) {
		if ( link.origin === window.location.origin ) {
			link.setAttribute( 'href', '#contact' );
		}
	} );
}() );
