/**
 * The default build finds our blocks by itself. This adds the one script that
 * is not a block.
 */
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

// With --experimental-modules there are two builds: scripts, then modules.
const [ scripts, modules ] = defaultConfig;

module.exports = [
	{
		...scripts,
		entry: () => ( {
			...scripts.entry(),
			'checkout-remove/index': path.resolve(
				__dirname,
				'src/checkout-remove/index.tsx'
			),
		} ),
	},
	modules,
];
