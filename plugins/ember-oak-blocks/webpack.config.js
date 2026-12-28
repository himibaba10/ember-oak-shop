/**
 * The default build finds our blocks by itself. This adds the scripts that
 * are not blocks.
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
			'free-delivery-meter-view/index': path.resolve(
				__dirname,
				'src/free-delivery-meter-view/index.tsx'
			),
			'sslcommerz-checkout/index': path.resolve(
				__dirname,
				'src/sslcommerz-checkout/index.tsx'
			),
		} ),
	},
	modules,
];
