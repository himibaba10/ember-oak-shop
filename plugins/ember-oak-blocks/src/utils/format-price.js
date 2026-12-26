export default function formatPrice( prices ) {
	const unit = prices.currency_minor_unit;
	const amount = ( Number( prices.price ) / 10 ** unit ).toFixed( unit );

	return `${ prices.currency_prefix }${ amount }${ prices.currency_suffix }`;
}
