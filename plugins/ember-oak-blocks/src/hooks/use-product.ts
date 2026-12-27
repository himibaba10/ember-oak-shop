import type { StoreProduct } from '../types';
import { useEffect, useState } from '@wordpress/element';
import loadProduct from '../utils/load-product';

export default function useProduct( productId?: number ) {
	const [ product, setProduct ] = useState< StoreProduct | null >( null );

	// Fetch again only if the block is given a different product.
	useEffect( () => {
		let isMounted = true;
		setProduct( null );

		if ( productId ) {
			// Null means not a product, or not published: show no badge.
			loadProduct( productId ).then(
				( result ) => isMounted && setProduct( result )
			);
		}

		return () => {
			isMounted = false;
		};
	}, [ productId ] );

	return product;
}
