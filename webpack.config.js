const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const CopyPlugin = require( 'copy-webpack-plugin' );
const RemoveEmptyScriptsPlugin = require( 'webpack-remove-empty-scripts' );
const path = require( 'path' );

const srcDir     = path.resolve( __dirname, 'src' );
const buildDir   = path.resolve( __dirname, 'build' );
const adminDir   = path.join( srcDir, 'admin' );
const frontendDir = path.join( srcDir, 'frontend' );
const vendorDir  = path.join( srcDir, 'vendor' );

const adminImagesDir    = path.join( adminDir, 'images' );
const frontendImagesDir = path.join( frontendDir, 'images' );

const publicPath = '/wp-content/plugins/responsive-owl-carousel-elementor/build/';

module.exports = {
	...defaultConfig,
	entry: {
		...defaultConfig.entry(),

		// Admin JS
		'admin/js/editor': path.resolve( adminDir, 'js/editor' ),

		// Admin CSS
		// 'admin/css/index': path.resolve( adminDir, 'scss/index.scss' ),

		// Frontend JS
		'frontend/js/index':   path.resolve( frontendDir, 'js/index.js' ),

		// Frontend CSS
		'frontend/css/index': path.resolve( frontendDir, 'scss/index.scss' ),

		'frontend/css/basic/index': path.resolve( frontendDir, 'scss/parts/basic/index.scss' ),
		'frontend/css/image/index': path.resolve( frontendDir, 'scss/parts/image/index.scss' ),
		'frontend/css/team/index': path.resolve( frontendDir, 'scss/parts/team/index.scss' ),
		'frontend/css/team/one': path.resolve( frontendDir, 'scss/parts/team/one.scss' ),
		'frontend/css/team/two': path.resolve( frontendDir, 'scss/parts/team/two.scss' ),
		'frontend/css/testimonial/index': path.resolve( frontendDir, 'scss/parts/testimonial/index.scss' ),
		'frontend/css/testimonial/two': path.resolve( frontendDir, 'scss/parts/testimonial/two.scss' ),
		'frontend/css/testimonial/three': path.resolve( frontendDir, 'scss/parts/testimonial/three.scss' ),
		'frontend/css/testimonial/four': path.resolve( frontendDir, 'scss/parts/testimonial/four.scss' ),
	},
	output: {
		...defaultConfig.output,
		path: buildDir,
		publicPath: publicPath,
		filename: ( pathData ) => {
			if (
				pathData.chunk?.name?.startsWith( 'blocks/' ) &&
				typeof defaultConfig.output.filename === 'function'
			) {
				return defaultConfig.output.filename( pathData );
			}
			return '[name].js';
		},
	},
	module: {
		...defaultConfig.module,
		rules: [
			...( defaultConfig.module.rules || [] ),
			{
				test: /\.(png|jpe?g|gif|svg|webp|ico)$/i,
				include: [
					path.resolve( adminDir, 'images' ),
					path.resolve( frontendDir, 'images' ),
				],
				type: 'asset/resource',
				generator: {
					filename: 'images/[name][ext]',
				},
			},
		],
	},
	plugins: [
		...( defaultConfig.plugins || [] ),

		new RemoveEmptyScriptsPlugin( {
			stage: RemoveEmptyScriptsPlugin.STAGE_AFTER_PROCESS_PLUGINS,
		} ),

		new CopyPlugin( {
			patterns: [
				// Images
				{
					from: adminImagesDir,
					to: path.join( buildDir, 'images' ),
					noErrorOnMissing: true,
				},
				{
					from: frontendImagesDir,
					to: path.join( buildDir, 'images' ),
					noErrorOnMissing: true,
				},

				// Vendor — copies src/vendor/** → build/vendor/**
				// e.g. src/vendor/owl-carousel/owl.carousel.min.js
				//   → build/vendor/owl-carousel/owl.carousel.min.js
				{
					from: vendorDir,
					to: path.join( buildDir, 'vendor' ),
					noErrorOnMissing: true,
				},
			],
		} ),
	],
	performance: {
		hints: false,
	},
};