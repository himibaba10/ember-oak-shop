import type { StoreProduct } from '../types';
import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';

export default function useProducts() {
	const [ products, setProducts ] = useState< StoreProduct[] | null >( null );
	const [ failed, setFailed ] = useState( false );

	// Fetch once, when the component using this hook first appears.
	useEffect( () => {
		let isMounted = true;

		apiFetch< StoreProduct[] >( {
			path: '/wc/store/v1/products?per_page=100',
		} )
			.then( ( result ) => isMounted && setProducts( result ) )
			.catch( () => isMounted && setFailed( true ) );

		return () => {
			isMounted = false;
		};
	}, [] );

	return { products, failed };
}
