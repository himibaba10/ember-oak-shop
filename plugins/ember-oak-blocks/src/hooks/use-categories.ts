import type { StoreCategory } from '../types';
import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';

export default function useCategories() {
	const [ categories, setCategories ] = useState< StoreCategory[] | null >(
		null
	);
	const [ failed, setFailed ] = useState( false );

	// Fetch once, when the component using this hook first appears.
	useEffect( () => {
		let isMounted = true;

		apiFetch< StoreCategory[] >( {
			path: '/wc/store/v1/products/categories',
		} )
			.then(
				( result ) =>
					isMounted &&
					setCategories( result.filter( ( item ) => item.count > 0 ) )
			)
			.catch( () => isMounted && setFailed( true ) );

		return () => {
			isMounted = false;
		};
	}, [] );

	return { categories, failed };
}
