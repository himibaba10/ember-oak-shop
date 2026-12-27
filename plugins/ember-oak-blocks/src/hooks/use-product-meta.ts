import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';
import type { ProductMeta } from '../types';

/**
 * The extra fields of one product. Null while loading, and in the template
 * editor, where there is no product.
 *
 * @param postId The product to read.
 */
export default function useProductMeta( postId?: number ) {
	const [ meta, setMeta ] = useState< ProductMeta | null >( null );

	useEffect( () => {
		setMeta( null );

		if ( ! postId ) {
			return;
		}

		apiFetch< { meta: ProductMeta } >( {
			path: `/wp/v2/product/${ postId }?context=edit&_fields=meta`,
		} )
			.then( ( product ) => setMeta( product.meta ) )
			.catch( () => setMeta( null ) );
	}, [ postId ] );

	return meta;
}
