/**
 * Put each item's key on its summary row, so we know which row is which.
 */

// What WooCommerce passes to a checkout filter. Only the parts we use.
type FilterArgs = {
	context?: string;
	cartItem?: { key: string };
};

type WooWindow = Window & {
	wc: {
		blocksCheckout: {
			registerCheckoutFilters: (
				namespace: string,
				filters: {
					cartItemClass: (
						classes: string,
						extensions: unknown,
						args: FilterArgs
					) => string;
				}
			) => void;
		};
	};
};

const { registerCheckoutFilters } = ( window as unknown as WooWindow ).wc
	.blocksCheckout;

registerCheckoutFilters( 'ember-oak-remove-item', {
	cartItemClass: ( classes, extensions, args ) => {
		if ( args?.context !== 'summary' || ! args.cartItem ) {
			return classes;
		}

		return `${ classes } eo-item-${ args.cartItem.key }`.trim();
	},
} );
