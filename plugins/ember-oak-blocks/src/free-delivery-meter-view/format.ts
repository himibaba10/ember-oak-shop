/**
 * Turn an amount in cents into text, such as $18.00.
 *
 * The cart store starts with an empty currency code until its data arrives,
 * and Intl.NumberFormat throws on that, so return null for "not ready yet".
 *
 * @param amount    In the currency's smallest unit.
 * @param currency  Currency code, such as USD.
 * @param minorUnit How many decimal places the currency has.
 */
export function formatMoney(
	amount: number,
	currency: string,
	minorUnit: number
) {
	if ( ! currency ) {
		return null;
	}

	return new Intl.NumberFormat( 'en-US', {
		style: 'currency',
		currency,
	} ).format( amount / 10 ** minorUnit );
}
