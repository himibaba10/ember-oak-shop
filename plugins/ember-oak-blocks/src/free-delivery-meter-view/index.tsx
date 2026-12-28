/**
 * Tell the Cart block what to draw where our block sits.
 */
import { __ } from '@wordpress/i18n';
import metadata from '../blocks/free-delivery-meter/block.json';

type WooWindow = Window & {
	wc: {
		blocksCheckout: {
			registerCheckoutBlock: ( options: {
				metadata: typeof metadata;
				component: () => JSX.Element;
			} ) => void;
		};
	};
};

const { registerCheckoutBlock } = ( window as unknown as WooWindow ).wc
	.blocksCheckout;

function Meter() {
	return (
		<div className="wp-block-ember-oak-free-delivery-meter">
			<p>{ __( 'Free Delivery Meter', 'ember-oak' ) }</p>
		</div>
	);
}

registerCheckoutBlock( { metadata, component: Meter } );
