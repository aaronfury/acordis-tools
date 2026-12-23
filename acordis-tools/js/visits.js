// Printed inline in the <head> (see Plugin::enqueue_visits) so the page is marked before any of it is drawn
( function () {

	const { cookieName, swap, anchor } = window.acordisToolsVisits;
	const maxAge = 30 * 24 * 60 * 60; // Safari shortens this to 7 days for cookies set by a script

	// Each page gets its own cookie, scoped to its path. Pages below that path are sent the cookie too, so its value
	// says which page it belongs to.
	const path = window.location.pathname.replace( /;/g, '%3B' );
	const cookie = `${ cookieName }=${ path }`;

	const returning = document.cookie.split( '; ' ).includes( cookie );
	window.acordisToolsVisits.returning = returning;
	document.documentElement.classList.toggle( 'acordistools-return-visit', returning );

	// Only pages that use one of the features need to be remembered
	document.addEventListener( 'DOMContentLoaded', function () {
		if ( ( swap && document.querySelector( '.swap-container' ) ) || ( anchor && document.getElementById( anchor ) ) ) {
			const secure = window.location.protocol === 'https:' ? '; secure' : '';
			document.cookie = `${ cookie }; path=${ path }; max-age=${ maxAge }; samesite=lax${ secure }`;
		}
	} );

} )();
