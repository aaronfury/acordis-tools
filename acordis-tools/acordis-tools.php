<?php
	/*
	Plugin Name: Acordis Tools
	Plugin URI:  https://github.com/aaronfury/acordis-tools
	Description: This plugin offers an assortment of lightweight customization options for user experience and site functionality.
	Version: 1.0.20261212
	Requires at least: 6.4
	Requires PHP: 7.2
	Author: Aaron Eff, Acordis
	Author URI: https://acordis.co
	License: CC0-1.0
	License URI: https://creativecommons.org/publicdomain/zero/1.0/
	Text Domain: acordis-tools
	*/

if (!defined('ABSPATH')) {exit;}

// Read from the header above, so the version only needs to be changed in one place. Used to bust browser caches on enqueued assets.
define('ACORDISTOOLS_VERSION', get_file_data(__FILE__, ['Version' => 'Version'])['Version']);

spl_autoload_register('acordistools_autoloader');

function acordistools_autoloader(String $class_name) {
	if (false !== strpos($class_name, 'AcordisTools')) {
		$classes_dir = realpath(plugin_dir_path( __FILE__ )) . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR;
		$class_file = str_replace('\\', DIRECTORY_SEPARATOR, $class_name) . '.php';
		require_once $classes_dir . $class_file;
	}
}

// Start the error handler as early as possible so it also catches errors from plugins and themes that load after this one
$acordistools_options = get_option('acordis_tools', []);
if (!empty($acordistools_options['enable_error_logging']) || !empty($acordistools_options['show_errors_on_frontend'])) {
	new AcordisTools\ErrorHandler(!empty($acordistools_options['enable_error_logging']), !empty($acordistools_options['show_errors_on_frontend']));
}
unset($acordistools_options);

add_action('plugins_loaded', 'acordistools_init');

function acordistools_init() {
	new AcordisTools\Settings(); // The Settings class registers the options, so it should be loaded first
	new AcordisTools\Plugin();
	// Options left by earlier versions, including those from when the plugin was called Furious Tools
	if ( !empty( acordistools_preg_grep_keys( '/^furious_/',wp_load_alloptions() ) ) ) {
		new AcordisTools\Migrator();
	}

	add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'acordistools_add_settings_link');
}

function acordistools_preg_grep_keys(String $pattern, Array $input, Int $flags = 0) {
    return array_intersect_key($input, array_flip(preg_grep($pattern, array_keys($input), $flags)));
}

function acordistools_add_settings_link(Array $links) {
	$settings_link = '<a href="' . admin_url('options-general.php?page=acordis-tools') . '">Settings</a>';
	array_unshift($links, $settings_link);
	return $links;
}

?>