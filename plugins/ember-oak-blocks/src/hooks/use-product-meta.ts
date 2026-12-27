import { useEffect, useState } from '@wordpress/element';
import type { ProductMeta } from '../types';
import loadProductMeta from '../utils/load-product-meta';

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

		loadProductMeta( postId ).then( setMeta );
	}, [ postId ] );

	return meta;
}
