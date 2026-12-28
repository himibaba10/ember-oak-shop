import { InnerBlocks } from '@wordpress/block-editor';
import type { BlockConfiguration } from '@wordpress/blocks';
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';

registerBlockType( metadata as unknown as BlockConfiguration, {
	edit: Edit,
	// Only the blocks inside are saved. render.php draws the wrapper.
	save: () => <InnerBlocks.Content />,
} );
