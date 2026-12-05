<?php
/**
 * universityofaberdeen functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package universityofaberdeen
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function universityofaberdeen_setup() {
	load_theme_textdomain( 'universityofaberdeen', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'universityofaberdeen' ),
			'footer' => esc_html__( 'Footer', 'universityofaberdeen' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'universityofaberdeen_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'universityofaberdeen_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * @global int $content_width
 */
function universityofaberdeen_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'universityofaberdeen_content_width', 1200 );
}
add_action( 'after_setup_theme', 'universityofaberdeen_content_width', 0 );

/**
 * Register widget area.
 */
function universityofaberdeen_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'universityofaberdeen' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'universityofaberdeen' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'universityofaberdeen_widgets_init' );

/**
 * Enqueue scripts, styles, and Interactivity API script modules (no jQuery on frontend).
 */
function universityofaberdeen_scripts() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'universityofaberdeen-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'universityofaberdeen-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'universityofaberdeen-style', 'rtl', 'replace' );

	$figma_css = $theme_dir . '/assets/css/figma.css';
	if ( file_exists( $figma_css ) ) {
		wp_enqueue_style(
			'universityofaberdeen-figma',
			$theme_uri . '/assets/css/figma.css',
			array( 'universityofaberdeen-fonts' ),
			(string) filemtime( $figma_css )
		);
	}

	$programs_css = $theme_dir . '/assets/css/programs.css';
	if ( file_exists( $programs_css ) ) {
		wp_enqueue_style(
			'universityofaberdeen-programs',
			$theme_uri . '/assets/css/programs.css',
			array( 'universityofaberdeen-figma' ),
			(string) filemtime( $programs_css )
		);
	}

	$figma_js = $theme_dir . '/assets/js/figma-main.js';
	if ( file_exists( $figma_js ) ) {
		wp_enqueue_script(
			'universityofaberdeen-figma-main',
			$theme_uri . '/assets/js/figma-main.js',
			array(),
			(string) filemtime( $figma_js ),
			true
		);
	}

	$tracker_js    = $theme_dir . '/build/click-tracker/click-tracker.js';
	$tracker_asset = $theme_dir . '/build/click-tracker/click-tracker.asset.php';
	if ( file_exists( $tracker_js ) ) {
		$asset_data = file_exists( $tracker_asset ) ? require $tracker_asset : array(
			'dependencies' => array(),
			'version'      => (string) filemtime( $tracker_js ),
		);

		wp_enqueue_script(
			'universityofaberdeen-click-tracker',
			$theme_uri . '/build/click-tracker/click-tracker.js',
			$asset_data['dependencies'],
			$asset_data['version'],
			true
		);

		wp_localize_script(
			'universityofaberdeen-click-tracker',
			'uoaTrackingConfig',
			array(
				'endpoint' => esc_url_raw( rest_url( 'programs/v1/track' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
			)
		);
	}

	if ( is_post_type_archive( 'program' ) || is_tax( 'program-type' ) ) {
		$filter_js    = $theme_dir . '/build/programs-filter/index.js';
		$filter_asset = $theme_dir . '/build/programs-filter/index.asset.php';
		if ( file_exists( $filter_js ) && function_exists( 'wp_enqueue_script_module' ) ) {
			$module_asset = file_exists( $filter_asset ) ? require $filter_asset : array(
				'dependencies' => array( '@wordpress/interactivity' ),
				'version'      => (string) filemtime( $filter_js ),
			);

			wp_enqueue_script_module(
				'universityofaberdeen-programs-filter',
				$theme_uri . '/build/programs-filter/index.js',
				$module_asset['dependencies'],
				$module_asset['version']
			);
		}
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'universityofaberdeen_scripts' );

/**
 * Add preconnect resource hints for Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function universityofaberdeen_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'universityofaberdeen_resource_hints', 10, 2 );

/**
 * Load Underscores core template helpers.
 */
$universityofaberdeen_core_includes = array(
	'/inc/custom-header.php',
	'/inc/template-tags.php',
	'/inc/template-functions.php',
	'/inc/customizer.php',
);

foreach ( $universityofaberdeen_core_includes as $universityofaberdeen_file ) {
	$universityofaberdeen_path = get_template_directory() . $universityofaberdeen_file;
	if ( file_exists( $universityofaberdeen_path ) ) {
		require_once $universityofaberdeen_path;
	}
}

/**
 * Load Jetpack compatibility file if active.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load custom Programs module files (zero-plugin architecture).
 */
$universityofaberdeen_program_includes = array(
	'/inc/cpt-programs.php',
	'/inc/meta-programs.php',
	'/inc/rewrite-routing.php',
	'/inc/tracking-helper.php',
	'/inc/template-helpers.php',
	'/inc/rest-programs.php',
	'/inc/rest-tracking.php',
	'/inc/seeder.php',
);

foreach ( $universityofaberdeen_program_includes as $universityofaberdeen_file ) {
	$universityofaberdeen_path = get_template_directory() . $universityofaberdeen_file;
	if ( file_exists( $universityofaberdeen_path ) ) {
		require_once $universityofaberdeen_path;
	}
}
