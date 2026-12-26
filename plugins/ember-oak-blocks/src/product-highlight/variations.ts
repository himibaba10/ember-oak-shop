import type { BlockVariation } from '@wordpress/blocks';
import type { ProductHighlightAttributes } from '../types';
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
			title: __( 'Cedar Hearth', 'ember-oak' ),
			description: __(
				'Soy wax, a cotton wick and the smell of a log fire on a cold evening. Burns for about 45 hours.',
				'ember-oak'
			),
			notes: [
				{ text: __( 'Cedar', 'ember-oak' ) },
				{ text: __( 'Smoke', 'ember-oak' ) },
				{ text: __( 'Vanilla', 'ember-oak' ) },
			],
			price: '$28.00',
			buttonText: __( 'Add to basket', 'ember-oak' ),
		},
	},
];

export default variations;
