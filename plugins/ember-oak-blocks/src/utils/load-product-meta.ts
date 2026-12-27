import apiFetch from '@wordpress/api-fetch';
import type { ProductMeta } from '../types';

type Resolve = ( meta: ProductMeta | null ) => void;

// Products asked for but not yet requested, with who is waiting for each.
const waiting = new Map< number, Resolve[] >();

/** Fetch everything collected so far in one request, then hand each out. */
async function sendBatch() {
	const batch = new Map( waiting );
	waiting.clear();

	const ids = [ ...batch.keys() ].join( ',' );
	const products = await apiFetch< { id: number; meta: ProductMeta }[] >( {
		path: `/wp/v2/product?context=edit&_fields=id,meta&include=${ ids }&per_page=100`,
	} ).catch( (): { id: number; meta: ProductMeta }[] => [] );

	batch.forEach( ( resolvers, id ) => {
		const meta = products.find( ( item ) => item.id === id )?.meta ?? null;
		resolvers.forEach( ( resolve ) => resolve( meta ) );
	} );
}

/**
 * Ask for one product's extra fields. Asks made close together share one
 * request. Works like load-product.ts, which asks the Store API instead.
 *
 * @param id The product's ID.
 */
export default function loadProductMeta( id: number ) {
	return new Promise< ProductMeta | null >( ( resolve ) => {
		// The first ask starts a short wait, so the other cards can join.
		if ( waiting.size === 0 ) {
			setTimeout( sendBatch, 50 );
		}

		waiting.set( id, [ ...( waiting.get( id ) ?? [] ), resolve ] );
	} );
}
