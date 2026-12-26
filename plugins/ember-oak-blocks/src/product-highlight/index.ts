import type { BlockConfiguration } from '@wordpress/blocks';
import { registerBlockType } from '@wordpress/blocks';
import type { ProductHighlightAttributes } from '../types';
import metadata from './block.json';
import Edit from './edit';
import save from './save';
import './style.scss';
import variations from './variations';

// TypeScript reads JSON values as plain strings, so say what the file is.
registerBlockType(
	metadata as BlockConfiguration< ProductHighlightAttributes >,
	{
		edit: Edit,
		save,
		variations,
	}
);
