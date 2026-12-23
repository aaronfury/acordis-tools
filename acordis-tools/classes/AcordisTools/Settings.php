<?php
namespace AcordisTools;

if (!defined('ABSPATH')) {exit;}

class Settings {
	public static $defaults = [
		'cleanup_wp_crud' => false,
		'add_custom_crud' => false,
		'custom_crud' => '',
		'remove_jquery_migrate' => false,
		'track_user_last_login' => false,
		'search_slug' => false,
		'custom_readmore' => false,
		'custom_readmore_text' => '',
		'bypass_http_validate_url' => false,
		'remove_att_width' => false,
		'style_outbound_links' => false,
		'style_outbound_links_only_in_content' => false,
		'snap_scrolling' => false,
		'snap_scrolling_css_method' => false,
		'snap_scrolling_force_full_pages' => false,
		'snap_scrolling_offset_method' => 'scroll-padding',
		'smooth_scrolling' => false,
		'fill_on_scroll' => false,
		'highlight_active_nav' => false,
		'highlight_active_nav_default_style' => true,
		'skip_homepage' => false,
		'skip_homepage_showonce' => false,
		'skip_homepage_target' => '',
		'jump_to_anchor' => false,
		'jump_to_anchor_target' => '',
		'jump_to_anchor_only_subsequent' => false,
		'jump_to_anchor_animate' => false,
		'swap_content' => false,
		'random_tagline' => false,
		'random_tagline_body_only' => true,
		'random_tagline_list' => '',
		'hide_login_form' => false,
		'hide_admin_bar' => false,
		'hide_admin_bar_roles' => [],
		'redirect_on_login' => false,
		'redirect_on_login_target' => '',
		'enable_error_logging' => false,
		'show_errors_on_frontend' => false,
	];

	public function __construct() {
		add_action('init', [$this, 'register_settings']);
		add_action('admin_menu', [$this, 'add_plugin_page']);
		add_action('admin_enqueue_scripts', [$this, 'enqueue_scripts']);
	}

	public function register_settings() {
		$schema = [
			'type' => 'object',
			'properties' => [
				'cleanup_wp_crud' => ['type' => 'boolean'],
				'add_custom_crud' => ['type' => 'boolean'],
				'custom_crud' => ['type' => 'string'],
				'remove_jquery_migrate' => ['type' => 'boolean'],
				'track_user_last_login' => ['type' => 'boolean'],
				'search_slug' => ['type' => 'boolean'],
				'custom_readmore' => ['type' => 'boolean'],
				'custom_readmore_text' => ['type' => 'string'],
				'bypass_http_validate_url' => ['type' => 'boolean'],
				'remove_att_width' => ['type' => 'boolean'],
				'style_outbound_links' => ['type' => 'boolean'],
				'style_outbound_links_only_in_content' => ['type' => 'boolean'],
				'snap_scrolling' => ['type' => 'boolean'],
				'snap_scrolling_css_method' => ['type' => 'boolean'],
				'snap_scrolling_force_full_pages' => ['type' => 'boolean'],
				'snap_scrolling_offset_method' => ['type' => 'string', 'enum' => ['none', 'scroll-padding', 'section-padding']],
				'smooth_scrolling' => ['type' => 'boolean'],
				'fill_on_scroll' => ['type' => 'boolean'],
				'highlight_active_nav' => ['type' => 'boolean'],
				'highlight_active_nav_default_style' => ['type' => 'boolean'],
				'skip_homepage' => ['type' => 'boolean'],
				'skip_homepage_showonce' => ['type' => 'boolean'],
				'skip_homepage_target' => ['type' => 'string'],
				'jump_to_anchor' => ['type' => 'boolean'],
				'jump_to_anchor_target' => ['type' => 'string'],
				'jump_to_anchor_only_subsequent' => ['type' => 'boolean'],
				'jump_to_anchor_animate' => ['type' => 'boolean'],
				'swap_content' => ['type' => 'boolean'],
				'random_tagline' => ['type' => 'boolean'],
				'random_tagline_body_only' => ['type' => 'boolean'],
				'random_tagline_list' => ['type' => 'string'],
				'hide_login_form' => ['type' => 'boolean'],
				'hide_admin_bar' => ['type' => 'boolean'],
				'hide_admin_bar_roles' => ['type' => 'array', 'items' => ['type' => 'string']],
				'redirect_on_login' => ['type' => 'boolean'],
				'redirect_on_login_target' => ['type' => 'string'],
				'enable_error_logging' => ['type' => 'boolean'],
				'show_errors_on_frontend' => ['type' => 'boolean']
			],
		];
		
		register_setting(
			'options',
			'acordis_tools',
			[
				'type' => 'object',
				'default' => $this::$defaults,
				'sanitize_callback' => [$this, 'sanitize'],
				'show_in_rest' => ['schema' => $schema],
			]
		);
	}

	// Tags allowed in the custom <head> content, both when it is saved and when it is output
	public static $head_content_allowed_html = [
		'script' => [
			'type' => true,
			'src' => true,
			'async' => true,
			'defer' => true,
		],
		'style' => [
			'type' => true,
		],
		'link' => [
			'rel' => true,
			'href' => true,
		],
		'meta' => [
			'name' => true,
			'content' => true,
		],
		'noscript' => [],
		'span' => [],
	];

	/**
	 * Sanitizes the whole settings object: unknown keys are dropped, missing keys get their defaults,
	 * and each value is cleaned according to its type.
	 */
	public function sanitize($input) {
		$input = is_array($input) ? $input : [];
		$clean = [];

		foreach (self::$defaults as $key => $default) {
			$value = array_key_exists($key, $input) ? $input[$key] : $default;

			switch ($key) {
				case 'custom_crud':
					$clean[$key] = wp_kses((string) $value, self::$head_content_allowed_html);
					break;
				case 'custom_readmore_text':
				case 'random_tagline_list':
					$clean[$key] = wp_kses_post((string) $value);
					break;
				case 'redirect_on_login_target':
					$clean[$key] = esc_url_raw(trim((string) $value));
					break;
				case 'skip_homepage_target':
					// May be a full URL or a path relative to the site
					$clean[$key] = sanitize_text_field((string) $value);
					break;
				case 'jump_to_anchor_target':
					// An element ID; accept it with or without the leading "#"
					$clean[$key] = ltrim(sanitize_text_field((string) $value), '# ');
					break;
				case 'snap_scrolling_offset_method':
					$clean[$key] = in_array($value, ['none', 'scroll-padding', 'section-padding'], true) ? $value : $default;
					break;
				case 'hide_admin_bar_roles':
					$clean[$key] = array_values(array_filter(array_map('sanitize_key', (array) $value)));
					break;
				default:
					$clean[$key] = is_bool($default) ? rest_sanitize_boolean($value) : sanitize_text_field((string) $value);
			}
		}

		return $clean;
	}

	public function add_plugin_page() {
		add_options_page(
			'Acordis Tools', // page_title
			'Acordis Tools', // menu_title
			'manage_options', // capability
			'acordis-tools', // menu_slug
			[$this, 'create_admin_page'], // function
			99 // position
		);
	}

	public function create_admin_page() {
		echo '<div id="acordis-tools-settings-root"></div>';
	}

	public function enqueue_scripts($admin_page) {
		if ('settings_page_acordis-tools' !== $admin_page) {
			return;
		}

		$asset_file = include(plugin_dir_path(__FILE__) . '../../settings/build/index.asset.php');

		wp_enqueue_script(
			'acordis-tools-settings-script',
			plugins_url('../../settings/build/index.js', __FILE__),
			$asset_file['dependencies'],
			$asset_file['version'],
			true
		);

		// Pass the plugin version and the site's roles (for the "Hide admin bar" role list) to the settings page
		$roles = [];
		foreach (wp_roles()->get_names() as $slug => $name) {
			$roles[] = ['value' => $slug, 'label' => translate_user_role($name)];
		}
		wp_add_inline_script(
			'acordis-tools-settings-script',
			'window.acordisToolsSettings = ' . wp_json_encode(['version' => ACORDISTOOLS_VERSION, 'roles' => $roles]) . ';',
			'before'
		);

		wp_enqueue_style(
			'acordis-tools-settings-style',
			plugins_url('../../settings/build/index.css', __FILE__),
			array_filter(
				$asset_file['dependencies'],
				function ($style) {
					return wp_style_is($style, 'registered');
				}
			),
			$asset_file['version']
		);
	}
}

?>