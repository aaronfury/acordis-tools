<?php
namespace AcordisTools;

if (!defined('ABSPATH')) {exit;}

class Plugin {
	private $custom_readmore_text;
	private $_in_body = false;
	private $options;

	public function __construct() {
		add_shortcode('acordis_childposts', [$this, 'get_child_posts']);

		$this->options = get_option( 'acordis_tools', Settings::$defaults );

		// Earlier versions stored the role list directly in 'hide_admin_bar'; convert it to the current enable flag + role list
		if ( is_array( $this->options['hide_admin_bar'] ?? null ) ) {
			$this->options['hide_admin_bar_roles'] = array_values( $this->options['hide_admin_bar'] );
			$this->options['hide_admin_bar'] = ! empty( $this->options['hide_admin_bar_roles'] );
			update_option( 'acordis_tools', $this->options );
		}

		// Error logging/display is handled by the ErrorHandler class, which is started from the main plugin file

		if ($this->options['cleanup_wp_crud']) {
			add_action('init', [$this, 'cleanup_wp_crud']);
		}

		// Add custom <head> content
		if ($this->options['add_custom_crud']) {
			add_action('wp_head', [$this, 'add_head_content']);
		}

		if ($this->options['search_slug']) add_action('template_redirect', [$this, 'search_url_rewrite_rule']);

		if ($this->options['custom_readmore']) {
			$this->custom_readmore_text = $this->options['custom_readmore_text'] ?? '&ellip;';
			add_filter('excerpt_more', [$this, 'new_excerpt_more']);
		}

		// Enqueue the actions on the home page only
		if ($this->options['skip_homepage']) {
			add_action('template_redirect', [$this, 'load_skiphomepage']);
		}

		if ($this->options['style_outbound_links']) add_action('wp_enqueue_scripts', [$this, 'style_outbound_links']);

		if ( ! empty( $this->options['hide_admin_bar'] ) && ! empty( $this->options['hide_admin_bar_roles'] ) ) {
			add_filter( 'show_admin_bar', [$this, 'hide_admin_bar'] );
		}
		
		if ($this->options['bypass_http_validate_url']) { // No callback really needed for this setting, we'll just set it directly
			add_filter('http_request_host_is_external', '__return_true');
		}

		if ($this->options['remove_jquery_migrate']) {
			add_action('wp_default_scripts', [$this, 'remove_jquery_migrate']);
		}

		if ($this->options['track_user_last_login']) {
			new TrackLogins();
		}

		if ($this->options['remove_att_width']) {
			add_filter('img_caption_shortcode_width', [$this, 'img_caption_shortcode_width'], 10, 3);
		}

		if ($this->options['random_tagline']) {
			add_action('wp_head', function() {
				$this->_in_body = true;
			});
			add_action('wp_footer', function() {
				$this->_in_body = false;
			});
			add_filter('bloginfo', [$this, 'get_random_tagline'], 10, 2);
			add_filter('render_block_core/site-tagline', [$this, 'render_tagline_block']);
		}

		if ($this->options['redirect_on_login']) {
			add_filter('login_redirect', [$this, 'custom_login_redirect']);
		}

		if (is_login() && $this->options['hide_login_form']) {
			add_action('login_enqueue_scripts', [$this, 'hide_login_form']);
		}

		if ( $this->options['smooth_scrolling'] ) {
			add_action( 'wp_enqueue_scripts', function() {
				wp_enqueue_style( 'acordistools-smooth-scrolling', plugins_url( '../../css/smooth-scrolling.css', __FILE__ ), [], ACORDISTOOLS_VERSION );
			} );
		}

		if ( $this->options['snap_scrolling'] ) {
			add_action( 'wp_enqueue_scripts', function() {
				wp_enqueue_script( 'acordistools-snap-scrolling', plugins_url( '../../js/snap-scrolling.js', __FILE__ ), [], ACORDISTOOLS_VERSION, true );
				wp_localize_script( 'acordistools-snap-scrolling', 'acordisTools', [
					"settings" => [
						"snapScrollingForceFullPages" => ( $this->options['snap_scrolling_force_full_pages'] ?? false ),
						"snapScrollingCssMethod" => ( $this->options['snap_scrolling_css_method'] ?? false ),
						"snapScrollingOffsetMethod" => ( $this->options['snap_scrolling_offset_method'] ?? 'scroll-padding'),
					]
				]);
				wp_enqueue_style( 'acordistools-snap-scrolling', plugins_url( '../../css/snap-scrolling.css', __FILE__ ), [], ACORDISTOOLS_VERSION );
			} );
		}

		if ( $this->options['fill_on_scroll'] ?? false ) {
			add_action( 'wp_enqueue_scripts', function() {
				wp_enqueue_script( 'acordistools-fill-on-scroll', plugins_url( '../../js/fill-on-scroll.js', __FILE__ ), [], ACORDISTOOLS_VERSION, true );
				wp_enqueue_style( 'acordistools-fill-on-scroll', plugins_url( '../../css/fill-on-scroll.css', __FILE__ ), [], ACORDISTOOLS_VERSION );
			} );
		}

		if ( $this->options['highlight_active_nav'] ?? false ) {
			add_action( 'wp_enqueue_scripts', function() {
				wp_enqueue_script( 'acordistools-highlight-active-nav', plugins_url( '../../js/highlight-active-nav.js', __FILE__ ), [], ACORDISTOOLS_VERSION, true );

				if ( $this->options['highlight_active_nav_default_style'] ?? false ) {
					wp_enqueue_style( 'acordistools-highlight-active-nav', plugins_url( '../../css/highlight-active-nav.css', __FILE__ ), [], ACORDISTOOLS_VERSION );
				}
			} );
		}

		// Added after snap scrolling, which has to set up its container before anything can be scrolled into view
		if ( ! empty( $this->options['swap_content'] ) || $this->get_jump_target() ) {
			add_action( 'wp_enqueue_scripts', [$this, 'enqueue_visit_features'] );
		}
	}

	private function get_jump_target() {
		return empty( $this->options['jump_to_anchor'] ) ? '' : ( $this->options['jump_to_anchor_target'] ?? '' );
	}

	// "Jump to anchor" and "Swap content". Everything that depends on the visitor happens in the browser, so pages stay cacheable.
	function enqueue_visit_features() {
		// Keep all content visible and in place while it is being edited. Only checks for presence; no data is processed.
		if ( is_customize_preview() || isset( $_GET['elementor-preview'] ) ) return; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$swap = ! empty( $this->options['swap_content'] );
		$anchor = $this->get_jump_target();
		$only_subsequent = ! empty( $this->options['jump_to_anchor_only_subsequent'] );

		if ( $swap || $only_subsequent ) {
			$this->enqueue_visits( $swap, $only_subsequent ? $anchor : '' );
		}

		if ( $swap ) {
			wp_enqueue_style( 'acordistools-swap-content', plugins_url( '../../css/swap-content.css', __FILE__ ), [], ACORDISTOOLS_VERSION );
		}

		if ( $anchor ) {
			wp_enqueue_script( 'acordistools-jump-to-anchor', plugins_url( '../../js/jump-to-anchor.js', __FILE__ ), [], ACORDISTOOLS_VERSION, true );
			wp_add_inline_script( 'acordistools-jump-to-anchor', 'window.acordisToolsJump = ' . wp_json_encode( [
				'anchor' => $anchor,
				'onlySubsequent' => $only_subsequent,
				'animate' => ! empty( $this->options['jump_to_anchor_animate'] ),
			] ) . ';', 'before' );
		}
	}

	// Tells first visits to a page from later ones. Printed inline in the <head>, on a script handle with no file of its own,
	// so the result is known before the page is drawn and swapped content doesn't flash.
	private function enqueue_visits( $swap, $anchor ) {
		// Pages are told apart by their path, but with plain permalinks ("/?page_id=5") they all share one
		$cookie_name = 'acordistools_seen' . ( get_option( 'permalink_structure' ) ? '' : '_' . get_queried_object_id() );

		wp_register_script( 'acordistools-visits', false, [], ACORDISTOOLS_VERSION, false );
		wp_enqueue_script( 'acordistools-visits' );
		wp_add_inline_script( 'acordistools-visits', 'window.acordisToolsVisits = ' . wp_json_encode( [
			'cookieName' => $cookie_name,
			'swap' => $swap,
			'anchor' => $anchor,
		] ) . ';' );
		wp_add_inline_script( 'acordistools-visits', file_get_contents( __DIR__ . '/../../js/visits.js' ) );
	}

	function get_random_tagline($output, $show = null) {
		if ('description' !== $show) {
			return $output;
		}
		if (!$this->options['random_tagline_body_only'] || $this->_in_body) {
			$tagline = $this->pick_random_tagline();
			if (null !== $tagline) {
				// This runs after core's own esc_html on 'bloginfo', and the value is also used in attributes, so escape it here
				return esc_html(wp_strip_all_tags($tagline));
			}
		}
		return $output;
	}

	/**
	 * Swaps the text inside the Site Tagline block's element, keeping the element and its attributes.
	 */
	function render_tagline_block($block_content) {
		$tagline = $this->pick_random_tagline();
		if (null === $tagline) {
			return $block_content;
		}
		$tagline = wp_kses_post($tagline);

		// The block renders nothing when the site has no tagline set, so build the element ourselves
		if ('' === trim($block_content)) {
			return '<p class="wp-block-site-tagline">' . $tagline . '</p>';
		}

		return preg_replace_callback(
			'/^(\s*<[^>]+>).*(<\/[a-z0-9]+>\s*)$/is',
			function($m) use ($tagline) {
				return $m[1] . $tagline . $m[2];
			},
			$block_content,
			1
		) ?? $block_content;
	}

	/**
	 * Picks one tagline per request, so every place it appears on a page shows the same one.
	 */
	private function pick_random_tagline() {
		static $tagline = false;
		if (false === $tagline) {
			$taglines = array_values(array_filter(array_map('trim', preg_split('/\R/', $this->options['random_tagline_list'] ?? ''))));
			$tagline = $taglines ? $taglines[array_rand($taglines)] : null;
		}
		return $tagline;
	}

	function custom_login_redirect() {
		$target = $this->options['redirect_on_login_target'];
		if ($target) {
			return esc_url_raw($target);
		} else {
			return home_url();
		}
	}

	function hide_login_form() {
		// Override hiding the login form by including the 'showloginform' parameter in the request. Only checks for presence; no data is processed.
		if (!isset($_GET["showloginform"])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_enqueue_style('acordistools-hide-login-form', plugins_url('../../css/hide-login-form.css', __FILE__), [], ACORDISTOOLS_VERSION);
		}
	}

	// Hide the frontend admin bar for users who have any of the selected roles
	function hide_admin_bar( $show ) {
		if ( ! $show || ! is_user_logged_in() ) return $show;

		$user = wp_get_current_user();
		return array_intersect( (array) $user->roles, (array) $this->options['hide_admin_bar_roles'] ) ? false : $show;
	}

	function load_skiphomepage() {
		if ( ! is_front_page() || is_customize_preview() ) return;

		$target = $this->get_skiphomepage_target();
		if ( ! $target ) return;

		// The response depends on per-visitor state (cookie/referer), so the homepage must never be
		// served from a full-page cache, or this code never runs and the cookie is never set/read
		$this->prevent_page_caching();

		if ( $this->options['skip_homepage_showonce'] ) {
			$seen_before = isset( $_COOKIE['skiphomepage'] );
			setcookie( 'skiphomepage', '1', time() + 30 * DAY_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );

			// Show the homepage on the first visit, or when navigating to it from elsewhere on this site
			if ( ! $seen_before || wp_get_referer() ) return;
		}

		// The target may be on another domain, so allow that one host (and only that one) for this redirect
		$target_host = wp_parse_url( $target, PHP_URL_HOST );
		add_filter( 'allowed_redirect_hosts', function( $hosts ) use ( $target_host ) {
			return $target_host ? array_merge( $hosts, [ $target_host ] ) : $hosts;
		} );

		wp_safe_redirect( $target, 302, 'Acordis Tools' );
		exit;
	}

	private function prevent_page_caching() {
		// These names are defined by the caching plugins themselves, so they can't carry this plugin's prefix.
		// Honored by WP-Optimize, WP Super Cache, W3 Total Cache, WP Rocket, and others
		if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound
		// LiteSpeed Cache
		do_action( 'litespeed_control_set_nocache', 'Acordis Tools: skip homepage' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
		nocache_headers();
	}

	private function get_skiphomepage_target() {
		$target = trim( $this->options['skip_homepage_target'] ?? '' );
		if ( '' === $target ) return '';

		$parts = wp_parse_url( $target );
		$url = isset( $parts['host'] ) ? $target : home_url( $target );

		// Prevent a redirect loop if the target is the homepage itself
		if ( untrailingslashit( $url ) === untrailingslashit( home_url() ) ) return '';

		return $url;
	}
	
	function cleanup_wp_crud() {
		// Remove the WP Emoji stuff
		$crud_items = [
			'wp_head' => [
				'print_emoji_detection_script',
				'rsd_link',
				'wlwmanifest_link',
				'wp_generator',
				'wp_shortlink_wp_head',
				'feed_links',
				'feed_links_extra'
			],
			'admin_print_scripts' => [
				'print_emoji_detection_script'
			],
			'wp_print_styles' => [
				'print_emoji_styles'
			],
			'admin_print_styles' => [
				'print_emoji_styles'
			],
			'the_content_feed' => [
				'wp_staticize_emoji'
			],
			'comment_text_rss' => [
				'wp_staticize_emoji'
			],
			'wp_mail' => [
				'wp_staticize_emoji_for_email'
			]
		];

		foreach ($crud_items as $hook => $functions) {
			foreach ($functions as $function) {
				$priority = has_action($hook, $function) ?? null;
				remove_action($hook, $function, $priority);
			}
		}
	}

	function add_head_content() {
		$head_content = $this->options['custom_crud'];
		if ($head_content) {
			echo "\r" . wp_kses($head_content, Settings::$head_content_allowed_html) . "\r";
		}
	}

	// Remove jQuery Migrate
	function remove_jquery_migrate(&$scripts) {
		if (! is_admin() && isset($scripts->registered['jquery'])) {
			$script = $scripts->registered['jquery'];
			if ($script->deps) { 
				$script->deps = array_diff($script->deps, ['jquery-migrate']);
			}
		}
	}

	// Style outbound links with an inline style attached to a style handle with no file of its own.
	// The selector depends on the site URL, so it can't live in a static stylesheet.
	function style_outbound_links() {
		$content_only_selector = $this->options['style_outbound_links_only_in_content'] ? ', header *, footer *, .no-outbound-style *' : '';
		$site_url = esc_url(get_site_url());

		$css = 'a[href]:not('
			. '[href^="#"],'
			. '[href^="javascript:"],'
			. '[href^="mailto:"],'
			. '[href^="tel:"],'
			. '[href^="/"]:not([href^="//"]),'
			. '[href*="' . $site_url . '"]'
			. $content_only_selector
			. ')::after {'
			. 'display: inline-block;'
			. 'width: 0.75em;'
			. 'padding-left: 0.1em;'
			. "content: url('data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz48c3ZnIGlkPSJhIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA4MDAgODAwIj48ZyBpZD0iYiI+PHBhdGggZD0iTTUyNi44LDY2Ni43aC0yNTMuNWMtNDEuMiwwLTYzLjksMC04NS4zLTEwLjktMTguOS05LjYtMzQtMjQuOC00My43LTQzLjctMTAuOS0yMS40LTEwLjktNDQuMS0xMC45LTg1LjR2LTI1My4zYzAtNDEuMywwLTY0LDEwLjktODUuNCw5LjYtMTguOSwyNC44LTM0LDQzLjctNDMuNywyMS40LTEwLjksNDQuMS0xMC45LDg1LjQtMTAuOWg2MGMxOC40LDAsMzMuMywxNC45LDMzLjMsMzMuM3MtMTQuOSwzMy4zLTMzLjMsMzMuM2gtNjBjLTI4LjksMC00OCwwLTU1LjEsMy42LTYuMywzLjItMTEuMyw4LjItMTQuNiwxNC42LTMuNiw3LjEtMy42LDI2LjItMy42LDU1LjF2MjUzLjNjMCwyOC45LDAsNDgsMy42LDU1LjEsMy4yLDYuMyw4LjMsMTEuNCwxNC42LDE0LjYsNy4xLDMuNiwyNi4yLDMuNiw1NSwzLjZoMjUzLjVjMjguOCwwLDQ3LjksMCw1NS0zLjYsNi4yLTMuMiwxMS40LTguNCwxNC42LTE0LjYsMy42LTcuMSwzLjYtMjYuMiwzLjYtNTV2LTYwLjFjMC0xOC40LDE0LjktMzMuMywzMy4zLTMzLjNzMzMuMywxNC45LDMzLjMsMzMuM3Y2MC4xYzAsNDEuMiwwLDYzLjktMTAuOSw4NS4zLTkuNywxOC45LTI0LjgsMzQuMS00My43LDQzLjctMjEuNCwxMC45LTQ0LjEsMTAuOS04NS4zLDEwLjlsLjEuMVpNMzk5LjksNDMzLjNjLTguNSwwLTE3LjEtMy4zLTIzLjYtOS44LTEzLTEzLTEzLTM0LjEsMC00Ny4xbDE3Ni40LTE3Ni40aC04NS41Yy0xOCwwLTMzLjYtMTQuNy0zNC0zMi42LS40LTE4LjcsMTQuNy0zNCwzMy4zLTM0aDE4My4xYzkuNCwwLDE3LDcuNywxNywxNy4xdjE4Mi4zYzAsMTgtMTQuNywzMy42LTMyLjYsMzRzLTM0LTE0LjctMzQtMzMuM3YtODYuMmwtMTc2LjQsMTc2LjRjLTYuNSw2LjUtMTUsOS44LTIzLjYsOS44bC0uMS0uMloiLz48L2c+PC9zdmc+');"
			. '}';

		wp_register_style('acordistools-outbound-links', false, [], ACORDISTOOLS_VERSION);
		wp_enqueue_style('acordistools-outbound-links');
		wp_add_inline_style('acordistools-outbound-links', $css);
	}

	// Makes the search results show under a "Search" slug
	function search_url_rewrite_rule() {
		// Only redirect "?s=" searches; requests already at /search/... have no "s" in the query string, so this doesn't loop.
		// Only checks for presence; the search term itself is read through get_query_var().
		if (is_search() && !empty($_GET['s'])) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect(home_url("/search/") . urlencode(get_query_var('s')));
			exit();
		endif;
	}

	// Change the "Read More" behavior on excerpts
	function new_excerpt_more($more) {
		return wp_kses_post($this->custom_readmore_text);
	}
	
	// Remove the hard-coded width on attachment containers
	function img_caption_shortcode_width($width, $atts, $content) {
		return 0;
	}

	// For content (announcements, statements, etc.) that may be very short (less than 200 words), echoes " shortpost ". Useful to call this when populating the CSS class of the parent container and styling it appropriately.
	function style_short_posts() {
		global $post;
		$content = get_post_field('post_content', $post->ID);
		$wordcount = str_word_count(wp_strip_all_tags($content));
		if ($wordcount <= 200) :
			echo " shortpost ";
		endif;
	}

	// Create a shortcode to list child pages (or CPTs)
	function get_child_posts($atts = []) {
		// normalize attribute keys, lowercase
		$atts = array_change_key_case((array)$atts, CASE_LOWER);

		// Use default values if parameters not passed
		$atts = shortcode_atts(
			[
				'showheader' => true,
				'showparent' => false,
				'headername' => 'Pages',
				'posttype' => 'page',
				'wrapinul' => true,
				'postid' => get_the_ID(),
				'showauthor' => false,
				'exclude' => null,
				'render' => true
			],
			$atts
		);
		$atts['showheader'] = filter_var($atts['showheader'], FILTER_VALIDATE_BOOLEAN);
		$atts['wrapinul'] = filter_var($atts['wrapinul'], FILTER_VALIDATE_BOOLEAN);
		$atts['postid'] = absint($atts['postid']);
		$atts['posttype'] = sanitize_key($atts['posttype']);
		if ($atts['exclude'] && !is_array($atts['exclude'])) :
			$atts['exclude'] = [ $atts['exclude'] ];
		endif;
		if ($atts['exclude']) :
			$atts['exclude'] = array_map('absint', $atts['exclude']);
		endif;
		
		$return = '';

		if ($atts['posttype'] == 'page') :

			if ($atts['showauthor']) :
				$qrychildren = get_pages([
					'child_of' => $atts['postid'],
					'sort_column' => 'menu_order',
					'exclude' => $atts['exclude']
				]);

				if (! $atts['render']) :
					return ($qrychildren ? true : false);
				endif;

				$return .= '<div class="childpages">';

				if ($atts['showparent']) :
					$return .= $this->render_parent_post($atts['postid']);
				endif;

				foreach ($qrychildren as $child) :
					$author = get_user_by('id', $child->post_author);

					$return .= '<div class="childpage"><div><span class="title"><a href="' . esc_url(get_page_link($child->ID)) . '">' . esc_html(get_the_title($child)) . '</a></span></div><div class="byline">' . esc_html($child->post_date) . '</div><div class="subheading">' . esc_html($author ? $author->display_name : '') . '</div></div>';
				endforeach;

				$return .= '</div>';

				return $return;
			else :
				$qrychildren = wp_list_pages(array(
					'child_of' => $atts['postid'],
					'echo' => false,
					'title_li' => ($atts['showheader'] ? esc_html($atts['headername']) : '')
				));

				return ($atts['wrapinul'] ? '<ul>' : '') . ($atts['showparent'] ? '<li><a href="' . esc_url(get_the_permalink($atts['postid'])) . '">' . esc_html(get_the_title($atts['postid'])) . '</a>' : '') . $qrychildren . ($atts['wrapinul'] ? '</ul>' : '');
			endif;
		else :
			$qrychildren = get_posts([
				'post_parent' => $atts['postid'],
				'post_type' => $atts['posttype'],
				'order' => 'ASC',
				'orderby' => 'menu_order',
				'post__not_in' => $atts['exclude'],
				'posts_per_page' => -1
			]);

			if (! $atts['render']) :
				return ($qrychildren ? true : false);
			endif;

			$return .= '<div class="childpages">';

			if ($atts['showparent']) :
				$return .= $this->render_parent_post($atts['postid']);
			endif;

			foreach ($qrychildren as $child) :
				$subheading = get_post_meta($child->ID, '_content_subheading', true);

				$return .= '<div class="childpage"><div><span class="title"><a href="' . esc_url(get_permalink($child)) . '">' . esc_html(get_the_title($child)) . '</a></span></div><div class="byline">' . esc_html($child->post_date) . '</div>' . ($subheading ? '<div class="subheading">' . esc_html($subheading) . '</div>' : '') . '</div>';
			endforeach;

			$return .= '</div>';

			return $return;
		endif;
	}

	private function render_parent_post($post_id) {
		return '<div class="parentpage"><div><span class="title"><a href="' . esc_url(get_the_permalink($post_id)) . '">' . esc_html(get_the_title($post_id)) . '</a></span></div></div>';
	}
}
?>