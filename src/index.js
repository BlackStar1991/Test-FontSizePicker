import { registerBlockType } from '@wordpress/blocks';
import json from '../block.json';
import Edit from './edit';
import Save from './save';

registerBlockType(json.name, {
	title: 'Test',
	icon: 'smiley',
	category: 'text',
	edit: Edit,
	save: Save
});
