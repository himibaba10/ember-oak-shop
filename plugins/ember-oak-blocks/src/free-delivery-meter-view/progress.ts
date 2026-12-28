/**
 * How close a basket is to free delivery.
 *
 * Money is in the smallest unit (cents for dollars), as the Store API sends it,
 * so there are no rounding surprises.
 *
 * @param amount    What counts towards free delivery.
 * @param threshold What the basket must reach.
 */
export function getDeliveryProgress( amount: number, threshold: number ) {
	// No free delivery rule, so there is nothing to show.
	if ( threshold <= 0 ) {
		return null;
	}

	const remaining = Math.max( threshold - amount, 0 );

	return {
		remaining,
		percent: Math.min( Math.floor( ( amount / threshold ) * 100 ), 100 ),
		isFree: remaining === 0,
	};
}
