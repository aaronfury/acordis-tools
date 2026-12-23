# Acordis Tools
_Formerly Furious Tools._ Website: [acordis.co](https://acordis.co)

A WordPress Plugin to add some light functionality and customization to WordPress. There is no particular rhyme or reason to the features offered, except that they are things that I have wanted/needed over the years, and I felt that they might be useful to others.

> **__IMPORTANT__**: I believe that newer is always better. Therefore, this plugin utilizes some functions and syntax that may only be compatible with PHP 7.2 or newer. Or even newer, I don't know because I am always __running the latest version__.

## Features
- __Style external links__ - Option to append a small icon after text that is linked to another site/domain, so users know they are leaving your site.
- __Skip the home page__ - Options to show the home page only once (or never), and redirect to a different page on subsequent visits. Requires Javascript to work best (i.e. if the user clicks a link to the homepage somewhere on the site, JS removes the cookie so that they won't automatically be redirected on that click.)
- __Jump to anchor__ - Automatically scroll to the element with a specific ID when a page loads, either on every visit or only on subsequent visits to that page.
- __Swap content on subsequent visits__ - Show different content on the first visit to a page than on later visits. See below for more details.
- __Redirect on login__ - Option to redirect users to a page other than the WordPress Dashboard upon login
- __Hide login form__ - Hide the username/password fields on the WordPress login page to reduce confusion when using a third-party SSO plugin. When enabled, can be overridden by appending '?showloginform' to the wp-login.php URL.
- __Hide admin bar__ - Hide the WordPress Admin Bar for specific roles.
- __Randomized tagline__ - Specify a list of taglines, and a random one will be displayed each time `get_bloginfo('description')` is called
- __Cleanup WordPress Page Header__ - Remove some irrelevant `<head>` content from most pages, like wp-emoji styling. But also removes RSS feed info, sooooo...
- __Add Custom Page Header__ - Ability to add `<head>` content to all pages
- __Track Last User Login__ - Record the last login timestamp for each user and display it in the Users list
- __Show search results under a slug__ - The search results page will be shown at "site.com/_search_/terms
- __Custom text for "Read more..." link__ - Specify custom content to display at the end of excerpts for linking to the full post
- __Bypass HTTP URL Validation__ - Disables the built-in check that HTTP requests are not originating from the local server.
- __Remove hard-coded max width on images__ - Allow images in the post body to be displayed at the full width of the page/container
- __Additional shortcode__: `[acordis_childposts]` prints or returns a list of child posts for the current post or a specific post
- __Smooth Scrolling__ - Enables CSS smooth scrolling so that clicking on a link to a an achor on the page (like #Heading1) will scroll the page instead of jumping directly to it
- __Snap Scrolling__ - The browser window "snaps" into position as the user scrolls. See below for more details.
- __Fill on Scroll__ - Sets an item's `background-color` and `box-shadow` values transparent initially, then fills them as the page scrolls. Enable the option and then add the `.fill-on-scroll` class to the desired object. This is mostly meant for sticky header bars on web pages that can be transparent over a hero graphic, then opaque once the page scrolls.
- __Error Logging and Display__ - Options to log PHP warnings/notices to the server's PHP error log, and/or to show them to administrators in a panel at the bottom of each page. Neither option changes PHP's runtime configuration, and visitors never see the panel.

## acordis_childposts shortcode options
The `[acordis_childposts]` shortcode supports the following options:
- __showheader__ - _(true/false)_ Whether to print a header above the list. Default is _false_
- __headername__ - Text to display above the list if **showheader** is _true_. Default is _Pages_
- __showparent__ - _(true/false)_ Show the parent page (or current page) at the top of the list. Default is _false_
- __posttype__ - A post type (_post_, _page_, or custom post type) to retrieve. Default is _page_
- __wrapinul__ - _(true/false)_ Render the child objects as an unordered list (`<ul>`) rather than a list of `<div>` objects. Default is _false_
- __postid__ - A specific Post ID whose children to retrieve. Default is the current post ID where the shortcode is inserted
- __showauthor__ - Whether to show the author info. Default is _false_
- __exclude__ - An array of post IDs to exclude from the list
- __render__ - Whether to print the list to the rendered page. Why wouldn't you do this with a shortcode? Who knows! But this plugin gives you options, baby.

## Swap content
Enable the option, then add these classes:
- Group (with extra class `.swap-container`)
	- Any block (with extra class `.swap-first-time`) - shown on the first visit to the page
	- Any block (with extra class `.swap-other-times`) - shown on every later visit
	- Other blocks - always shown

The swapped elements must be direct children of the container. Visits are tracked separately for each page with a cookie that is set by Javascript, so the feature works with page caching. The cookie lasts 30 days from the last visit (Safari limits it to 7).

## Snap Scrolling
Snap scrolling uses native CSS tools with a small Javascript to create a simple snapping effect; as the user scrolls the page, the scrolling will automatically advance to the next "snap" point. In some cases, this feature works well; other times, it's very finicky. Some advanced themes like Elementor offer more robust implementations of this. This plugin also only supports vertical snap scrolling, not horizontal.

The feature offers two modes:
- Snap to `<section>` tags
- Snap to `.snap-section` classed objects inside a `.snap-container` object

If you choose `<section>` tags, you can create top-level Group blocks in the Gutenberg editor and set them to use `<section>` tags in their advanced settings. These blocks should be contiguous, with nothing else in between them, so:
- Group (as `<section>`)
	- Heading
	- Paragraph
- Group (as `<section>`)
	- Heading
	- Other blocks
- Etc.

If you choose the CSS class-based approach, you can (theoretically) assign the classes to any parent/child objects, like a `<ul>` and `<li>`, or a parent Group block and child Group blocks. So:
- Group (with extra class `.snap-container`)
	- Group (with extra class `.snap-section`)
		- Additional content
	- Group (with extra class `.snap-section`)
	- Etc.

**The `<section>` method generally works better**, and it works best when there is no parent block. You can still have a sticky header, but everything should be at the root of the page template:
- Group (optional, sticky header)
- Group (as `<section>`)
- Group (as `<section>`)
- Group (optional, footer)

### Snap offset
The snap scrolling supports a few methods of defining an offset to compensate for a sticky header:
- __None__ - There is no offset. Snap scrolling will scroll each snap section to the very top of the viewport
- __Scroll padding on the container__ - Sets an offset equal to the height of an object with the '.snap-offset' or '.is-position-sticky' class; the forner is a manual class and the latter is added by WordPress when you set the position as sticky in the FSE. _Make sure to only have a single object with either class_, otherwise who knows what'll happen. At any rate, this is the preferred method for handling offset in most cases.
- __Top padding to each section__ - This alternative is useful if your sticky container is transparent. The "scroll padding" method leaves the bottom of the previous section visible behind the sticky; this method adds padding to the current section to push down the content and prevent it from being obscured by the sticky.