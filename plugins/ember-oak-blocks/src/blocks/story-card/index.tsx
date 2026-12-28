import { InnerBlocks } from '@wordpress/block-editor';
import type { BlockConfiguration } from '@wordpress/blocks';
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit, { type Attributes } from './edit';
import './style.scss';

registerBlockType< Attributes >(
	metadata as unknown as BlockConfiguration< Attributes >,
	{
		edit: Edit,
		// Only the blocks inside are saved. render.php draws the rest.
		save: () => <InnerBlocks.Content />,
	}
);
