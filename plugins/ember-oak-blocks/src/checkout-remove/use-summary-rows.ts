/**
 * Finds the order summary rows, and keeps the list up to date.
 */
import { useEffect, useState } from '@wordpress/element';

import type { CartItem } from './types';

export type Row = { item: CartItem; element: Element };

// The summary can be drawn in more than one place, so take every match.
function findRows( items: CartItem[] ): Row[] {
	return items.flatMap( ( item ) =>
		Array.from(
			document.querySelectorAll( `.eo-item-${ item.key }` ),
			( element ) => ( { item, element } )
		)
	);
}

function isSame( a: Row[], b: Row[] ): boolean {
	return (
		a.length === b.length &&
		a.every(
			( row, i ) =>
				row.element === b[ i ].element && row.item === b[ i ].item
		)
	);
}

export default function useSummaryRows( items: CartItem[] ): Row[] {
	const [ rows, setRows ] = useState< Row[] >( [] );

	useEffect( () => {
		const update = () => {
			const found = findRows( items );

			// Keep the old list when nothing changed, so React does not redraw.
			setRows( ( old ) => ( isSame( old, found ) ? old : found ) );
		};

		update();

		// WooCommerce draws the rows later, so watch the page for them.
		const observer = new MutationObserver( update );
		observer.observe( document.body, { childList: true, subtree: true } );

		return () => observer.disconnect();
	}, [ items ] );

	return rows;
}
