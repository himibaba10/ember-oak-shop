import type { StoreProduct } from '../types';
import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';

export default function useProduct( productId?: number ) {
	const [ product, setProduct ] = useState< StoreProduct | null >( null );

	// Fetch again only if the block is given a different product.
	useEffect( () => {
		let isMounted = true;
		setProduct( null );

		if ( productId ) {
			apiFetch< StoreProduct >( {
				path: `/wc/store/v1/products/${ productId }`,
			} )
				.then( ( result ) => isMounted && setProduct( result ) )
				// Not a product, or not published: show no badge.
				.catch( () => {} );
		}

		return () => {
			isMounted = false;
		};
	}, [ productId ] );

	return product;
}
