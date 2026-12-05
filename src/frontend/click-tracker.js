/**
 * Delegated click-tracking sender (no jQuery, non-blocking, works with dynamic DOM).
 */
( function () {
	'use strict';

	function sendTrackEvent( payload ) {
		const config = window.uoaTrackingConfig || {};
		const endpoint = config.endpoint;
		if ( ! endpoint ) {
			return;
		}

		const body = JSON.stringify( {
			page_url: window.location.pathname || '/',
			payload,
		} );

		try {
			if ( typeof window.fetch === 'function' ) {
				const headers = {
					'Content-Type': 'application/json',
				};
				if ( config.nonce ) {
					headers[ 'X-WP-Nonce' ] = config.nonce;
				}

				window
					.fetch( endpoint, {
						method: 'POST',
						headers,
						body,
						keepalive: true,
					} )
					.catch( () => {} );
				return;
			}

			if ( navigator.sendBeacon ) {
				const blob = new Blob( [ body ], { type: 'application/json' } );
				navigator.sendBeacon( endpoint, blob );
			}
		} catch ( err ) {
			// Tracking must never break navigation or page execution.
		}
	}

	document.addEventListener(
		'click',
		function ( event ) {
			const target = event.target;
			if ( ! target || typeof target.closest !== 'function' ) {
				return;
			}

			const trackedEl = target.closest( '[data-track]' );
			if ( ! trackedEl ) {
				return;
			}

			const rawValue = trackedEl.getAttribute( 'data-track' );
			if ( ! rawValue ) {
				return;
			}

			let parsed;
			try {
				parsed = JSON.parse( rawValue );
			} catch ( err ) {
				return;
			}

			if ( ! parsed || typeof parsed !== 'object' ) {
				return;
			}

			sendTrackEvent( parsed );
		},
		{ passive: true }
	);
}() );
