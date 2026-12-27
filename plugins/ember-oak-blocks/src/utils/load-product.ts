import apiFetch from '@wordpress/api-fetch';
import type { StoreProduct } from '../types';

type Resolve = ( product: StoreProduct | null ) => void;

// Products asked for but not yet requested, with who is waiting for each.
const waiting = new Map< number, Resolve[] >();

/** Fetch everything collected so far in one request, then hand each out. */
async function sendBatch() {
	const batch = new Map( waiting );
	waiting.clear();

	const ids = [ ...batch.keys() ].join( ',' );
	const products = await apiFetch< StoreProduct[] >( {
		path: `/wc/store/v1/products?include=${ ids }&per_page=100`,
	} ).catch( (): StoreProduct[] => [] );

	batch.forEach( ( resolvers, id ) => {
		const product = products.find( ( item ) => item.id === id ) ?? null;
		resolvers.forEach( ( resolve ) => resolve( product ) );
	} );
}

/**
 * Ask for one product. Asks made close together share one request.
 *
 * @param id The product's ID.
 */
export default function loadProduct( id: number ) {
	return new Promise< StoreProduct | null >( ( resolve ) => {
		// The first ask starts a short wait, so the other cards can join.
		if ( waiting.size === 0 ) {
			setTimeout( sendBatch, 50 );
		}

		waiting.set( id, [ ...( waiting.get( id ) ?? [] ), resolve ] );
	} );
}
