import {
	getConfig,
	getContext,
	store,
	withSyncEvent,
} from '@wordpress/interactivity';

interface Context {
	productId: number;
	quantity: number;
	label: string;
	defaultLabel: string;
	message: string;
	isAdding: boolean;
}

// Set in render.php. Script modules can't use wp.i18n yet, so PHP translates.
interface Config {
	cartUrl: string;
	addItemUrl: string;
	restNonce: string;
	adding: string;
	added: string;
	addedMessage: string;
	failed: string;
}

// Store API error messages arrive with HTML entities such as &quot;.
const toPlainText = ( html: string ) =>
	new DOMParser().parseFromString( html, 'text/html' ).body.textContent ?? '';

// A refusal from the shop, with a message written for the visitor. Any other
// error (no network, broken reply) has a technical message we shouldn't show.
class CartError extends Error {}

async function addItem( config: Config, id: number, quantity: number ) {
	const headers: Record< string, string > = {};

	// Logged-in visitors must be identified, or they get a guest's cart.
	if ( config.restNonce ) {
		headers[ 'X-WP-Nonce' ] = config.restNonce;
	}

	// Ask for a fresh Store API token now: one printed in a cached page goes stale.
	const cart = await fetch( config.cartUrl, { headers } );
	const response = await fetch( config.addItemUrl, {
		method: 'POST',
		headers: {
			...headers,
			'Content-Type': 'application/json',
			Nonce: cart.headers.get( 'Nonce' ) ?? '',
		},
		body: JSON.stringify( { id, quantity } ),
	} );

	if ( ! response.ok ) {
		const error: { message?: string } = await response.json();
		throw new CartError( toPlainText( error.message || config.failed ) );
	}
}

store( 'ember-oak', {
	actions: {
		// withSyncEvent: preventDefault() must run the moment the click happens.
		addToCart: withSyncEvent( function* ( event: MouseEvent ) {
			// Ctrl/Cmd/Shift click: let the browser open the link as usual.
			if ( event.ctrlKey || event.metaKey || event.shiftKey ) {
				return;
			}
			event.preventDefault();

			const context = getContext< Context >();
			const config = getConfig( 'ember-oak' ) as unknown as Config;

			if ( context.isAdding ) {
				return; // Ignore double clicks.
			}
			context.isAdding = true;
			context.label = config.adding;
			context.message = '';

			try {
				yield addItem( config, context.productId, context.quantity );

				context.label = config.added;
				context.message = config.addedMessage;

				// Tells WooCommerce's mini cart to refresh its count.
				document.body.dispatchEvent(
					new CustomEvent( 'wc-blocks_added_to_cart', {
						bubbles: true,
						detail: { preserveCartData: false },
					} )
				);

				yield new Promise( ( resolve ) => setTimeout( resolve, 2000 ) );
			} catch ( error ) {
				context.message =
					error instanceof CartError ? error.message : config.failed;
			}

			context.label = context.defaultLabel;
			context.isAdding = false;
		} ),
	},
} );
