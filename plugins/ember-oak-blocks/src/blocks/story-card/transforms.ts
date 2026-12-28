import { createBlock } from '@wordpress/blocks';
import { ALLOWED_BLOCKS } from './constants';

// @wordpress/blocks doesn't export a type for a block, so take it from createBlock.
type Block = ReturnType< typeof createBlock >;

type ImageAttributes = { id?: number };

const transforms = {
	from: [
		{
			type: 'block' as const,
			blocks: [ 'core/image' ],
			// An image linked from another website has no library ID.
			isMatch: ( { id }: ImageAttributes ) => !! id,
			transform: ( { id }: ImageAttributes ) =>
				createBlock( 'ember-oak/story-card', { mediaId: id } ),
		},
		{
			type: 'block' as const,
			blocks: [ 'core/group' ],
			// Offer it only when nothing inside would be turned away.
			isMatch: ( _attributes: object, block: Block ) =>
				block.innerBlocks.length > 0 &&
				block.innerBlocks.every( ( { name } ) =>
					ALLOWED_BLOCKS.includes( name )
				),
			transform: ( _attributes: object, innerBlocks: Block[] ) =>
				createBlock( 'ember-oak/story-card', {}, innerBlocks ),
		},
	],
};

export default transforms;
