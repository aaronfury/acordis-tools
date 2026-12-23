=== Acordis Tools ===
Contributors: aaroneff
Tags: redirect, login, scrolling, tagline, shortcode
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0.20261223
License: CC0-1.0
License URI: https://creativecommons.org/publicdomain/zero/1.0/

An assortment of lightweight customization options for user experience and site functionality.

== Description ==

Acordis Tools is a collection of small tweaks and features for WordPress, gathered by the Acordis team over the years. Every feature is off by default, so you can turn on only what you need from **Settings → Acordis Tools**.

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
* Jump to a specific element when a page loads, either always or only on subsequent visits
* Swap content on subsequent visits: show one version of a section the first time someone visits a page, and another version after that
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

* `[acordis_childposts]` lists the child pages (or child posts of any post type) of the current page. Options: `showheader`, `headername`, `showparent`, `posttype`, `wrapinul`, `postid`, `showauthor`, `exclude`, `render`

== Installation ==

1. Install the plugin from **Plugins → Add New**, or upload the `acordis-tools` folder to `/wp-content/plugins/`.
2. Activate the plugin.
3. Go to **Settings → Acordis Tools** and turn on the features you want.

== Frequently Asked Questions ==

= Where are PHP errors logged? =

To the server's PHP error log, wherever PHP's `error_log` setting points. If PHP is already set up to log errors, the plugin doesn't add duplicate entries. To use WordPress's own `wp-content/debug.log` instead, set `WP_DEBUG_LOG` in `wp-config.php`.

= Does "Show PHP errors to administrators" show fatal errors? =

No. Fatal errors stop the page before the panel can be drawn. WordPress's built-in recovery mode handles those and emails the site administrator.

= How do I set up swapped content? =

Turn on "Swap Content on Subsequent Visits", then add the class `swap-container` to a parent element, such as a Group block. Directly inside it, add `swap-first-time` to the content for first visits and `swap-other-times` to the content for later visits. Anything else in the container is always shown.

= How are subsequent visits tracked? =

"Jump to Anchor" and "Swap Content" remember each page separately, using a cookie set in the visitor's browser. Any later load of the same page counts as a subsequent visit, including a refresh. The cookie lasts 30 days from the most recent visit, but Safari limits it to 7 days. Both features work with page caching. If an optimization plugin delays JavaScript, exclude `acordistools-visits` and `acordistools-jump-to-anchor` from the delay.

== Screenshots ==

1. The Acordis Tools settings page.

== Changelog ==

= 1.0.20261223 =
* Added "Jump to Anchor", which scrolls to a specific element when a page loads, on every visit or only on subsequent visits.
* Added "Swap Content on Subsequent Visits", which shows different content on a visitor's first and later visits to a page.
* Fixed "Remove jQuery Migrate", which had no effect.

= 1.0.20261212 =
* Updated internal functions to align with WordPress standards and requirements.

= 1.0.20261210 =
* Renamed the plugin from Furious Tools to Acordis Tools and prepared it for the WordPress Plugin Directory. The plugin folder and slug are now `acordis-tools`. Settings saved by Furious Tools are carried over automatically.
* Renamed the `[childposts]` shortcode to `[acordis_childposts]`.
* Removed the `[nonce]` shortcode.
* Removed the "Use latest jQuery" option. Plugins in the directory can't load scripts from outside CDNs or replace WordPress's bundled jQuery.
* Error display now shows warnings and notices only to administrators, in a panel at the bottom of the page, instead of turning on PHP's `display_errors` for everyone.
* Error logging now writes to the PHP error log without changing PHP's settings.
* Fixed "Hide admin bar", which never worked, and added it to the settings page.
* Escaped all output from the `[acordis_childposts]` shortcode.
* Fixes for the "random tagline" feature.

== Upgrade Notice ==

= 1.0.20261210 =
Furious Tools is now Acordis Tools: install it in place of the old plugin and your settings carry over. [childposts] is now [acordis_childposts] and [nonce] was removed; update any pages that use them.
