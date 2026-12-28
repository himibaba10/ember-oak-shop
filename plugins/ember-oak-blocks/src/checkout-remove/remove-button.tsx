/**
 * The X for one item.
 */
import { speak } from '@wordpress/a11y';
import { useDispatch, useSelect } from '@wordpress/data';
import { decodeEntities } from '@wordpress/html-entities';
import { __, sprintf } from '@wordpress/i18n';

import type { CartItem } from './types';

type CartSelectors = { isItemPendingDelete: ( key: string ) => boolean };
type CartActions = { removeItemFromCart: ( key: string ) => Promise< void > };

// WooCommerce redraws the summary a moment later. Wait until the removed row is
// gone and an X has been drawn again, then focus it.
function focusAnotherButton( removedKey: string, triesLeft = 20 ) {
	const stale = document.querySelector( `.eo-item-${ removedKey }` );
	const next =
		document.querySelector< HTMLButtonElement >( '.eo-remove-item' );

	if ( ! stale && next ) {
		next.focus();
		return;
	}

	if ( triesLeft > 0 ) {
		window.setTimeout(
			() => focusAnotherButton( removedKey, triesLeft - 1 ),
			100
		);
	}
}

export default function RemoveButton( { item }: { item: CartItem } ) {
	// True while WooCommerce is asking the server to remove this item.
	const isRemoving = useSelect(
		( select ) =>
			( select( 'wc/store/cart' ) as CartSelectors ).isItemPendingDelete(
				item.key
			),
		[ item.key ]
	);
	const { removeItemFromCart } = useDispatch(
		'wc/store/cart'
	) as unknown as CartActions;
	const name = decodeEntities( item.name );

	const remove = async () => {
		try {
			await removeItemFromCart( item.key );
		} catch {
			// The item stays, and WooCommerce records the error.
			return;
		}

		// Tell screen reader users, who can't see the row disappear.
		speak(
			sprintf(
				/* translators: %s: product name. */
				__( '%s removed.', 'ember-oak' ),
				name
			)
		);

		// The focused button goes with its row, so move on to another one.
		focusAnotherButton( item.key );
	};

	return (
		<button
			type="button"
			className="eo-remove-item"
			disabled={ isRemoving }
			onClick={ remove }
			aria-label={ sprintf(
				/* translators: %s: product name. */
				__( 'Remove %s', 'ember-oak' ),
				name
			) }
		>
			<span aria-hidden="true">×</span>
		</button>
	);
}
