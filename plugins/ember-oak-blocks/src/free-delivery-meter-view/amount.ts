// The parts of WooCommerce's cart totals that count. Money is a string of cents.
export type AmountTotals = {
	total_items: string;
	total_items_tax: string;
	total_discount: string;
	total_discount_tax: string;
};

/**
 * The amount WooCommerce compares with the free shipping minimum, in cents.
 *
 * @param totals                   The cart's totals.
 * @param settings                 How the shop counts.
 * @param settings.ignoreDiscounts Coupons don't lower the amount.
 * @param settings.includesTax     The cart shows prices with tax.
 */
export function getQualifyingAmount(
	totals: AmountTotals,
	{
		ignoreDiscounts,
		includesTax,
	}: { ignoreDiscounts?: boolean; includesTax?: boolean }
) {
	const tax = ( value: string ) => ( includesTax ? Number( value ) : 0 );

	const items = Number( totals.total_items ) + tax( totals.total_items_tax );
	const discount =
		Number( totals.total_discount ) + tax( totals.total_discount_tax );

	return ignoreDiscounts ? items : items - discount;
}
