document.addEventListener( 'DOMContentLoaded', function () {

	const { anchor, onlySubsequent, animate } = window.acordisToolsJump;

	if ( onlySubsequent && ! window.acordisToolsVisits?.returning ) {
		return;
	}

	// A link to a specific part of the page wins, and going back or forward returns to where the visitor left off
	if ( window.location.hash || performance.getEntriesByType( 'navigation' )[0]?.type === 'back_forward' ) {
		return;
	}

	const target = document.getElementById( anchor );
	if ( ! target ) {
		return;
	}

	const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const jump = () => target.scrollIntoView( { behavior: animate && ! reducedMotion ? 'smooth' : 'instant', block: 'start' } );

	// Images and fonts can move the target as they load, so line it up again afterwards unless the visitor has taken over
	const takeoverEvents = [ 'wheel', 'touchstart', 'pointerdown', 'keydown' ];
	const controller = new AbortController();
	takeoverEvents.forEach( ( event ) => window.addEventListener( event, () => controller.abort(), { passive: true, signal: controller.signal } ) );
	window.addEventListener( 'load', () => {
		jump();
		controller.abort();
	}, { signal: controller.signal } );

	// On a refresh, browsers put back the previous scroll position while the page loads, which would undo the jump.
	// Turned back on afterwards so that returning to this page later still works as usual.
	history.scrollRestoration = 'manual';
	window.addEventListener( 'load', () => setTimeout( () => {
		history.scrollRestoration = 'auto';
	}, 100 ) );

	jump();

} );
