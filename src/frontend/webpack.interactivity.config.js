/* eslint-env node */
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

// Extract the moduleConfig when WP_EXPERIMENTAL_MODULES=true, or fall back cleanly.
const baseModuleConfig = Array.isArray( defaultConfig )
	? defaultConfig[ 1 ]
	: defaultConfig;

module.exports = {
	...baseModuleConfig,
	entry: {
		index: path.resolve( __dirname, 'programs-filter.js' ),
	},
	output: {
		...baseModuleConfig.output,
		path: path.resolve( __dirname, '../../build/programs-filter' ),
		filename: '[name].js',
		module: true,
		chunkFormat: 'module',
		environment: {
			...( baseModuleConfig.output?.environment || {} ),
			module: true,
		},
		library: {
			type: 'module',
		},
	},
	experiments: {
		...( baseModuleConfig.experiments || {} ),
		outputModule: true,
	},
};
