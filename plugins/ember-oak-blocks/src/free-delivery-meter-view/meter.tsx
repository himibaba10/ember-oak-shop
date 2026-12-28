import { useSelect } from '@wordpress/data';
import { __, sprintf } from '@wordpress/i18n';
import { getDeliveryProgress } from './progress';

// The parts of WooCommerce's cart totals we use. Money is a string of cents.
type Totals = {
	total_items: string;
	total_discount: string;
	currency_code: string;
	currency_minor_unit: number;
};

type CartSelect = {
	getCartData: () => { totals: Totals };
};

// Typed in for now. Step 4 reads it from the shipping settings.
const THRESHOLD = 6000;

export default function Meter() {
	// Runs again, and redraws, whenever the basket changes.
	const totals = useSelect(
		( select ) =>
			( select( 'wc/store/cart' ) as unknown as CartSelect ).getCartData()
				.totals,
		[]
	);

	// What the shopper pays for the candles, after any coupon.
	const amount =
		Number( totals.total_items ) - Number( totals.total_discount );
	const progress = getDeliveryProgress( amount, THRESHOLD );

	if ( ! progress ) {
		return null;
	}

	const left = new Intl.NumberFormat( 'en-US', {
		style: 'currency',
		currency: totals.currency_code,
	} ).format( progress.remaining / 10 ** totals.currency_minor_unit );

	return (
		<div className="wp-block-ember-oak-free-delivery-meter">
			<p>
				{ progress.isFree
					? __( 'You’ve got free delivery.', 'ember-oak' )
					: sprintf(
							/* translators: %s: an amount of money, such as $18.00. */
							__(
								'You’re %s away from free delivery.',
								'ember-oak'
							),
							left
						) }
			</p>
		</div>
	);
}
