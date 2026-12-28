/**
 * Draws an X in every order summary row.
 */
import { useSelect } from '@wordpress/data';
import { createPortal } from '@wordpress/element';

import RemoveButton from './remove-button';
import type { CartItem } from './types';
import useSummaryRows from './use-summary-rows';

type CartStore = { getCartData: () => { items: CartItem[] } };

export default function RemoveButtons() {
	// Read from WooCommerce's basket store. Runs again when the basket changes.
	const items = useSelect(
		( select ) =>
			( select( 'wc/store/cart' ) as CartStore ).getCartData().items,
		[]
	);
	const rows = useSummaryRows( items );

	return (
		<>
			{ rows.map( ( { item, element }, index ) =>
				// Drawn by us, but placed inside WooCommerce's row.
				createPortal(
					<RemoveButton item={ item } />,
					element,
					`${ item.key }-${ index }`
				)
			) }
		</>
	);
}
