/**
 * Tell the Cart block what to draw where our block sits.
 */
import metadata from '../blocks/free-delivery-meter/block.json';
import Meter from './meter';

type WooWindow = Window & {
	wc: {
		blocksCheckout: {
			registerCheckoutBlock: ( options: {
				metadata: typeof metadata;
				component: () => JSX.Element | null;
			} ) => void;
		};
	};
};

const { registerCheckoutBlock } = ( window as unknown as WooWindow ).wc
	.blocksCheckout;

registerCheckoutBlock( { metadata, component: Meter } );
