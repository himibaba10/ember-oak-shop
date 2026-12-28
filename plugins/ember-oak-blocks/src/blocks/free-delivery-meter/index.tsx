import { useBlockProps } from '@wordpress/block-editor';
import type { BlockConfiguration } from '@wordpress/blocks';
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';
import './style.scss';

registerBlockType( metadata as unknown as BlockConfiguration, {
	edit: Edit,
	// An empty box that marks the spot. The cart page draws into it with React.
	save: () => <div { ...useBlockProps.save() } />,
} );
