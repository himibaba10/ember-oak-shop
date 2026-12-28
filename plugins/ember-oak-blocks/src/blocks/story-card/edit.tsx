import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';

const ALLOWED_BLOCKS = [ 'core/paragraph', 'core/heading', 'core/buttons' ];

export default function Edit() {
	const innerBlocksProps = useInnerBlocksProps( useBlockProps(), {
		allowedBlocks: ALLOWED_BLOCKS,
		// What a new card starts with.
		template: [
			[
				'core/paragraph',
				{
					className: 'is-style-eyebrow',
					placeholder: __( 'Label', 'ember-oak' ),
				},
			],
			[ 'core/heading', { placeholder: __( 'Heading', 'ember-oak' ) } ],
			[
				'core/paragraph',
				{ placeholder: __( 'Tell the story…', 'ember-oak' ) },
			],
			[
				'core/buttons',
				{},
				[
					[
						'core/button',
						{ placeholder: __( 'Button text', 'ember-oak' ) },
					],
				],
			],
		],
	} );

	return <div { ...innerBlocksProps } />;
}
