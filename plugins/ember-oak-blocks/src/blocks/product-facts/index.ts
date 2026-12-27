import type { BlockConfiguration } from '@wordpress/blocks';
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';
import './style.scss';

type Attributes = {
	wax: string;
	wick: string;
};

registerBlockType< Attributes >(
	metadata as unknown as BlockConfiguration< Attributes >,
	{ edit: Edit }
);
