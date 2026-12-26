import type { StorePrices } from '../types';

export default function formatPrice( prices: StorePrices ): string {
	const unit = prices.currency_minor_unit;
	const amount = ( Number( prices.price ) / 10 ** unit ).toFixed( unit );

	return `${ prices.currency_prefix }${ amount }${ prices.currency_suffix }`;
}
