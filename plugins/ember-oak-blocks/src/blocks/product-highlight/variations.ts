import type { BlockVariation } from '@wordpress/blocks';
import type { ProductHighlightAttributes } from '../../types';
import { __ } from '@wordpress/i18n';

/**
 * Starting content for a newly inserted block.
 *
 * A default variation fills the fields once, at insertion. Defaults in block.json
 * would come back after reload whenever a field was cleared.
 */
const variations: BlockVariation< ProductHighlightAttributes >[] = [
	{
		name: 'candle-of-the-month',
		title: __( 'Product Highlight', 'ember-oak' ),
		isDefault: true,
		scope: [ 'inserter' ],
		attributes: {
			eyebrow: __( 'Candle of the month', 'ember-oak' ),
			buttonText: __( 'Add to basket', 'ember-oak' ),
		},
	},
];

export default variations;
