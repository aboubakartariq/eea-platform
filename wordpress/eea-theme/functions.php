<?php
/** EEA theme setup. The plugin (EEA Core) provides data, languages and forms; this theme draws the pages. */

defined( 'ABSPATH' ) || exit;

define( 'EEA_THEME_VERSION', '0.1.0' );

if ( ! function_exists( 'eea_t' ) ) {
	// Without the plugin the site can't show anything useful; say so plainly.
	add_action(
		'template_redirect',
		function () {
			wp_die( 'The EEA theme needs the EEA Core plugin. Please activate it under Plugins.', 'EEA', array( 'response' => 503 ) );
		}
	);
	return;
}

require_once __DIR__ . '/inc/components.php';
require_once __DIR__ . '/inc/verify-form.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();
		$ver = EEA_THEME_VERSION . '-' . filemtime( __DIR__ . '/assets/app.css' );
		wp_enqueue_style( 'eea-fonts', "$uri/assets/fonts.css", array(), EEA_THEME_VERSION );
		wp_enqueue_style( 'eea', "$uri/assets/app.css", array( 'eea-fonts' ), $ver );
		wp_enqueue_script( 'eea-site', "$uri/assets/site.js", array(), $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
		if ( 'home' === get_query_var( 'eea_page' ) ) {
			wp_enqueue_script( 'eea-podium', "$uri/assets/podium.js", array(), $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
		// WordPress's block styles are not used by this theme.
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	},
	20
);

add_action(
	'wp_head',
	function () {
		echo '<meta name="theme-color" content="#2e3192">' . "\n";
		echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/eea-seal.svg' ) . '" type="image/svg+xml">' . "\n";
	},
	2
);
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
