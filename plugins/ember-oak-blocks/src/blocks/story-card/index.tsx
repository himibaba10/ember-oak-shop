import { InnerBlocks } from '@wordpress/block-editor';
import type { BlockConfiguration } from '@wordpress/blocks';
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit, { type Attributes } from './edit';
import './style.scss';
import transforms from './transforms';

registerBlockType< Attributes >(
	metadata as unknown as BlockConfiguration< Attributes >,
	{
		edit: Edit,
		transforms,
		// Only the blocks inside are saved. render.php draws the rest.
		save: () => <InnerBlocks.Content />,
	}
);
