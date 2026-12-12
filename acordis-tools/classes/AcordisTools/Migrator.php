<?php
namespace AcordisTools;

if (!defined('ABSPATH')) {exit;}

class Migrator {
	// The single option used when the plugin was called Furious Tools
	const FORMER_OPTION = 'furious_tools';

	private $old_options;
	private $new_options;
	private $options_map = [
		'furious_add_custom_crud' => 'add_custom_crud',
		'furious_bypass_http_validate_url' => 'bypass_http_validate_url',
		'furious_cleanup_wp_crud' => 'cleanup_wp_crud',
		'furious_custom_crud' => 'custom_crud',
		'furious_custom_readmore_text' => 'custom_readmore_text',
		'furious_custom_readmore_enabled' => 'custom_readmore',
		'furious_hide_admin_bar' => 'hide_admin_bar_roles',
		'furious_hide_login_form' => 'hide_login_form',
		'furious_random_tagline_enabled' => 'random_tagline',
		'furious_random_tagline_list' => 'random_tagline_list',
		'furious_redirect_on_login_target' => 'redirect_on_login_target',
		'furious_redirect_on_login' => 'redirect_on_login',
		'furious_remove_att_width' => 'remove_att_width',
		'furious_remove_jquery_migrate' => 'remove_jquery_migrate',
		'furious_search_slug' => 'search_slug',
		'furious_skip_homepage_enabled' => 'skip_homepage',
		'furious_skip_homepage_showonce' => 'skip_homepage_showonce',
		'furious_skip_homepage_target' => 'skip_homepage_target',
		'furious_style_outbound_links' => 'style_outbound_links',
		'furious_track_user_last_login' => 'track_user_last_login',
	];

	function __construct() {
		$this->old_options = get_options([
			'furious_add_custom_crud',
			'furious_bypass_http_validate_url',
			'furious_cleanup_wp_crud',
			'furious_custom_crud',
			'furious_custom_readmore_text',
			'furious_custom_readmore_enabled',
			'furious_hide_admin_bar',
			'furious_hide_login_form',
			'furious_random_tagline_enabled',
			'furious_random_tagline_list',
			'furious_redirect_on_login_target',
			'furious_redirect_on_login',
			'furious_remove_att_width',
			'furious_remove_jquery_migrate',
			'furious_search_slug',
			'furious_skip_homepage_enabled',
			'furious_skip_homepage_showonce',
			'furious_skip_homepage_target',
			'furious_style_outbound_links',
			'furious_track_user_last_login',
		]);

		// Carry over settings saved under the plugin's former name; anything already saved under the current name wins
		$this->new_options = array_merge(
			Settings::$defaults,
			(array) get_option(self::FORMER_OPTION, []),
			(array) get_option('acordis_tools', [])
		);

		add_action('init', [$this, 'migrate_options']);
	}

	// Legacy options for features that no longer exist; these are deleted without being migrated
	private $obsolete_options = [
		'furious_latest_jquery',
	];

	public function migrate_options() {
		foreach ($this->options_map as $old_key => $new_key) {
			if (isset($this->old_options[$old_key]) && (!empty($this->old_options[$old_key]))) {
				$this->new_options[$new_key] = $this->old_options[$old_key];
			}
		}

		// Earlier versions held the list of roles directly in 'hide_admin_bar'; the current settings split it into an enable flag + role list
		if (is_array($this->new_options['hide_admin_bar'])) {
			$this->new_options['hide_admin_bar_roles'] = $this->new_options['hide_admin_bar'];
			$this->new_options['hide_admin_bar'] = true;
		}
		$this->new_options['hide_admin_bar_roles'] = array_values((array) $this->new_options['hide_admin_bar_roles']);
		if (!empty($this->old_options['furious_hide_admin_bar'])) {
			$this->new_options['hide_admin_bar'] = !empty($this->new_options['hide_admin_bar_roles']);
		}

		update_option('acordis_tools', $this->new_options);

		$this->cleanup_old_options();
	}

	private function cleanup_old_options() {
		foreach (array_merge(array_keys($this->options_map), $this->obsolete_options, [self::FORMER_OPTION]) as $old_key) {
			delete_option($old_key);
		}
	}
}

?>