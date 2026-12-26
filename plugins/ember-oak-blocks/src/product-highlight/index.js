import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import variations from './variations';
import Edit from './edit';
import save from './save';
import './style.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save,

	variations,
} );
