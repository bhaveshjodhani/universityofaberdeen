import { getElement, store } from '@wordpress/interactivity';

const { state } = store( 'universityofaberdeen/programs', {
	actions: {
		*filterByType( event ) {
			if ( event ) {
				event.preventDefault();
			}

			const { ref } = getElement();
			if ( ! ref ) {
				return;
			}

			const targetType = ref.dataset.filterType || 'all';
			const targetUrl = ref.getAttribute( 'href' );

			if ( targetType === state.activeType && ! state.errorMsg ) {
				return;
			}

			if ( targetUrl && window.history && window.history.pushState ) {
				window.history.pushState( { programType: targetType }, '', targetUrl );
			}

			yield loadProgrammes( targetType );
		},
	},
	callbacks: {
		isFilterActive() {
			const { ref } = getElement();
			if ( ! ref ) {
				return false;
			}
			return ( ref.dataset.filterType || 'all' ) === state.activeType;
		},
		getAriaCurrent() {
			const { ref } = getElement();
			if ( ! ref ) {
				return null;
			}
			return ( ref.dataset.filterType || 'all' ) === state.activeType ? 'page' : null;
		},
	},
} );

async function loadProgrammes( typeSlug ) {
	const resultsEl = document.getElementById( 'uoa-programs-results' );
	if ( ! resultsEl || ! state.restUrl ) {
		return;
	}

	state.activeType = typeSlug;
	state.isLoading = true;
	state.errorMsg = '';

	try {
		const requestUrl = new URL( state.restUrl, window.location.origin );
		requestUrl.searchParams.set( 'type', typeSlug );

		const response = await fetch( requestUrl.toString(), {
			headers: {
				Accept: 'application/json',
			},
		} );

		if ( ! response.ok ) {
			throw new Error( `HTTP ${ response.status }` );
		}

		const data = await response.json();
		resultsEl.innerHTML = typeof data.html === 'string' ? data.html : '';
		state.heading = data.title || state.heading;
		state.isEmpty = Number( data.count || 0 ) === 0;

		if ( data.title ) {
			const siteParts = document.title.split( '\u2013' );
			const suffix = siteParts.length > 1 ? ` \u2013 ${ siteParts.slice( 1 ).join( '\u2013' ).trim() }` : '';
			document.title = `${ data.title }${ suffix }`;
		}
	} catch ( error ) {
		state.errorMsg = 'Unable to load programmes right now. Please try again or reload the page.';
	} finally {
		state.isLoading = false;
	}
}

window.addEventListener( 'popstate', ( event ) => {
	const nextType = event.state?.programType || resolveTypeFromPath( window.location.pathname );
	loadProgrammes( nextType );
} );

function resolveTypeFromPath( pathname ) {
	const clean = pathname.replace( /\/+$/, '' );
	if ( clean.endsWith( '/undergraduate' ) ) {
		return 'undergraduate';
	}
	if ( clean.endsWith( '/postgraduate' ) ) {
		return 'postgraduate';
	}
	return 'all';
}
