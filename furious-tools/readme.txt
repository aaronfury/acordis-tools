=== Furious Tools ===
Contributors: aaroneff
Tags: redirect, login, scrolling, tagline, shortcode
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0.20261210
License: CC0-1.0
License URI: https://creativecommons.org/publicdomain/zero/1.0/

An assortment of lightweight customization options for user experience and site functionality.

== Description ==

Furious Tools is a collection of small tweaks and features for WordPress, gathered by the Furious Studios team over the years. Every feature is off by default, so you can turn on only what you need from **Settings → Furious Tools**.

**Redirects and login**

* Skip the home page and redirect visitors to another page, either always or after they've seen it once
* Redirect users to a specific URL after they log in
* Hide the username/password fields on the login page (useful with SSO plugins); add `?showloginform` to the login URL to show them again
* Hide the frontend admin bar for selected roles
* Record each user's last login time and show it in the Users list

**Frontend enhancements**

* Add a small icon after links that point to other sites
* Smooth scrolling for anchor links
* Snap scrolling between page sections
* "Fill on scroll": fade in the background and shadow of an element (such as a sticky header over a hero image) as the page scrolls
* Highlight the navigation link for the section currently in view on single-page sites
* Show a random tagline from your own list on each page load
* Custom "Read more" text for excerpts (classic themes)
* Show search results under a `/search/` URL

**Head and scripts**

* Remove legacy content from `wp_head()`, such as emoji scripts and generator tags
* Add your own content to the `<head>` of every page
* Remove jQuery Migrate from the frontend

**Debugging**

* Log PHP warnings and notices to the server's PHP error log
* Show PHP warnings and notices to administrators in a panel at the bottom of each page (visitors never see it)

**Shortcode**

* `[furious_childposts]` lists the child pages (or child posts of any post type) of the current page. Options: `showheader`, `headername`, `showparent`, `posttype`, `wrapinul`, `postid`, `showauthor`, `exclude`, `render`

== Installation ==

1. Install the plugin from **Plugins → Add New**, or upload the `furious-tools` folder to `/wp-content/plugins/`.
2. Activate the plugin.
3. Go to **Settings → Furious Tools** and turn on the features you want.

== Frequently Asked Questions ==

= Where are PHP errors logged? =

To the server's PHP error log, wherever PHP's `error_log` setting points. If PHP is already set up to log errors, the plugin doesn't add duplicate entries. To use WordPress's own `wp-content/debug.log` instead, set `WP_DEBUG_LOG` in `wp-config.php`.

= Does "Show PHP errors to administrators" show fatal errors? =

No. Fatal errors stop the page before the panel can be drawn. WordPress's built-in recovery mode handles those and emails the site administrator.

== Screenshots ==

1. The Furious Tools settings page.

== Changelog ==

= 1.0.20261210 =
* Prepared for the WordPress Plugin Directory. The plugin folder and slug are now `furious-tools`.
* Renamed the `[childposts]` shortcode to `[furious_childposts]`.
* Removed the `[nonce]` shortcode.
* Removed the "Use latest jQuery" option. Plugins in the directory can't load scripts from outside CDNs or replace WordPress's bundled jQuery.
* Error display now shows warnings and notices only to administrators, in a panel at the bottom of the page, instead of turning on PHP's `display_errors` for everyone.
* Error logging now writes to the PHP error log without changing PHP's settings.
* Fixed "Hide admin bar", which never worked, and added it to the settings page.
* Escaped all output from the `[furious_childposts]` shortcode.
* Fixes for the "random tagline" feature.

== Upgrade Notice ==

= 1.0.20261210 =
The [childposts] shortcode was renamed to [furious_childposts], and the [nonce] shortcode was removed. Update any pages that use them.
