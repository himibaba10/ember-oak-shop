import { useSelect } from '@wordpress/data';
import { __, sprintf } from '@wordpress/i18n';
import { getQualifyingAmount, type AmountTotals } from './amount';
import { formatMoney } from './format';
import { getDeliveryProgress } from './progress';

// The parts of WooCommerce's cart totals we use. Money is a string of cents.
type Totals = AmountTotals & {
	currency_code: string;
	currency_minor_unit: number;
};

type CartSelect = {
	getCartData: () => { totals: Totals };
};

// What get_script_data() sends from PHP.
type Rule = {
	threshold: number;
	ignoreDiscounts?: boolean;
	includesTax?: boolean;
};

type WooWindow = Window & {
	wc: {
		wcSettings: {
			getSetting: ( name: string, fallback: Rule ) => Rule;
		};
	};
};

// WooCommerce files it under our integration's name, plus "_data".
const { threshold, ignoreDiscounts, includesTax } = (
	window as unknown as WooWindow
 ).wc.wcSettings.getSetting( 'ember-oak-free-delivery-meter_data', {
	threshold: 0,
} );

export default function Meter() {
	// Runs again, and redraws, whenever the basket changes.
	const totals = useSelect(
		( select ) =>
			( select( 'wc/store/cart' ) as unknown as CartSelect ).getCartData()
				.totals,
		[]
	);

	// The same sum WooCommerce uses to decide on free delivery.
	const amount = getQualifyingAmount( totals, {
		ignoreDiscounts,
		includesTax,
	} );
	const progress = getDeliveryProgress( amount, threshold );

	if ( ! progress ) {
		return null;
	}

	const left = formatMoney(
		progress.remaining,
		totals.currency_code,
		totals.currency_minor_unit
	);

	// The basket hasn't arrived yet. This runs again when it does.
	if ( left === null ) {
		return null;
	}

	const message = progress.isFree
		? __( 'You’ve got free delivery.', 'ember-oak' )
		: sprintf(
				/* translators: %s: an amount of money, such as $18.00. */
				__( 'You’re %s away from free delivery.', 'ember-oak' ),
				left
			);

	return (
		<div
			className={ `wp-block-ember-oak-free-delivery-meter${
				progress.isFree ? ' is-free' : ''
			}` }
		>
			{ /* role="status": screen readers read the new message out. */ }
			<p role="status">{ message }</p>
			<progress
				max={ 100 }
				value={ progress.percent }
				aria-label={ __( 'Progress to free delivery', 'ember-oak' ) }
			/>
		</div>
	);
}
