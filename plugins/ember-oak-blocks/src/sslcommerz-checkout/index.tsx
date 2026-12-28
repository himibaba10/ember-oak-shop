/**
 * Shows SSLCommerz as a payment option on the Checkout block.
 */

// What get_payment_method_data() sends from PHP.
type PaymentData = {
	title: string;
	description: string;
	supports: string[];
};

type WooWindow = Window & {
	wc: {
		wcSettings: {
			getSetting: (
				name: string,
				fallback: Record< string, PaymentData >
			) => Record< string, PaymentData >;
		};
		wcBlocksRegistry: {
			registerPaymentMethod: ( method: object ) => void;
		};
	};
};

const { wcSettings, wcBlocksRegistry } = ( window as unknown as WooWindow ).wc;
const data = wcSettings.getSetting( 'paymentMethodData', {} ).sslcommerz;

// Shown under the option once the shopper picks it.
function Description() {
	return <p>{ data.description }</p>;
}

if ( data ) {
	wcBlocksRegistry.registerPaymentMethod( {
		name: 'sslcommerz',
		label: <span>{ data.title }</span>,
		ariaLabel: data.title,
		content: <Description />,
		// The editor needs its own copy for the preview.
		edit: <Description />,
		canMakePayment: () => true,
		supports: { features: data.supports },
	} );
}
