import { Button, Card, CardBody, CardHeader, CheckboxControl, __experimentalDivider as Divider, SelectControl, __experimentalSpacer as Spacer, __experimentalText as Text, TextControl, TextareaControl, __experimentalVStack as VStack, __experimentalHStack as HStack } from '@wordpress/components';
import { useEffect } from '@wordpress/element';
import { useSettings } from '../hooks';
import { Notices, ErrorList } from './notices';

const SaveButton = ( { onClick, disabled } ) => (
	<Button variant="primary" type="submit" onClick={ onClick } disabled={ disabled } __next40pxDefaultSize>
		Save Settings
	</Button>
);

// Passed in from PHP (Settings::enqueue_scripts): the plugin version from its header, and the roles available on this site
const version = window.acordisToolsSettings?.version ?? '';
const roles = window.acordisToolsSettings?.roles ?? [];

const SettingsPage = () => {
	const {
		cleanupWpCrud,
		setCleanupWpCrud,
		addCustomCrud,
		setAddCustomCrud,
		customCrud,
		setCustomCrud,
		removeJqueryMigrate,
		setRemoveJqueryMigrate,
		trackUserLastLogin,
		setTrackUserLastLogin,
		searchSlug,
		setSearchSlug,
		customReadmore,
		setCustomReadmore,
		customReadmoreText,
		setCustomReadmoreText,
		bypassHttpValidateUrl,
		setBypassHttpValidateUrl,
		removeAttWidth,
		setRemoveAttWidth,
		styleOutboundLinks,
		setStyleOutboundLinks,
		styleOutboundLinksOnlyInContent,
		setStyleOutboundLinksOnlyInContent,
		snapScrolling,
		setSnapScrolling,
		snapScrollingCssMethod,
		setSnapScrollingCssMethod,
		snapScrollingForceFullPages,
		setSnapScrollingForceFullPages,
		snapScrollingOffsetMethod,
		setSnapScrollingOffsetMethod,
		smoothScrolling,
		setSmoothScrolling,
		fillOnScroll,
		setFillOnScroll,
		highlightActiveNav,
		setHighlightActiveNav,
		highlightActiveNavDefaultStyle,
		setHighlightActiveNavDefaultStyle,
		randomTagline,
		setRandomTagline,
		randomTaglineBodyOnly,
		setRandomTaglineBodyOnly,
		randomTaglineList,
		setRandomTaglineList,
		skipHomepage,
		setSkipHomepage,
		skipHomepageShowonce,
		setSkipHomepageShowonce,
		skipHomepageTarget,
		setSkipHomepageTarget,
		jumpToAnchor,
		setJumpToAnchor,
		jumpToAnchorTarget,
		setJumpToAnchorTarget,
		jumpToAnchorOnlySubsequent,
		setJumpToAnchorOnlySubsequent,
		jumpToAnchorAnimate,
		setJumpToAnchorAnimate,
		swapContent,
		setSwapContent,
		redirectOnLogin,
		setRedirectOnLogin,
		redirectOnLoginTarget,
		setRedirectOnLoginTarget,
		hideLoginForm,
		setHideLoginForm,
		hideAdminBar,
		setHideAdminBar,
		hideAdminBarRoles,
		setHideAdminBarRoles,
		saveSettings,
		isDirty,
		enableErrorLogging,
		setEnableErrorLogging,
		showErrorsOnFrontend,
		setShowErrorsOnFrontend,
	} = useSettings();
	
	useEffect(() => {
        const handler = (e) => {
            if (!isDirty) return;
            const message = 'You have unsaved changes. Are you sure you want to leave?';
            e.preventDefault();
            e.returnValue = message;
            return message;
        };
        window.addEventListener('beforeunload', handler);
        return () => window.removeEventListener('beforeunload', handler);
    }, [isDirty]);

	return (
		<div>
			<h1>Acordis Tools Settings</h1>
			<VStack gap={ 4 }>
				<Card>
					<CardHeader>Headers and Libraries</CardHeader>
					<CardBody>
						<CheckboxControl
							label="Cleanup legacy wp_head() content"
							checked={ cleanupWpCrud }
							onChange={ ( value ) => setCleanupWpCrud( value ) }
							help="This option removes some unnecessary things from the wp_head() function, mostly around WP Emoji and some metadata."
						/>
						<CheckboxControl
							label="Add custom wp_head() content"
							checked={ addCustomCrud }
							onChange={ ( value ) => setAddCustomCrud( value ) }
							help="Add your own data to the <code>&lt;head&gt;</code> section. Useful for like Graph metadata or other things your theme doesn't provide. Use with caution!"
						/>
						{ addCustomCrud && (
							<TextareaControl
								label="Custom content to add"
								value={ customCrud }
								onChange={ ( value ) => setCustomCrud( value ) }
								help="This text will be inserted directly into the <code>&lt;head&gt;</code> section of every page. Don't break nuffin'"
								__next40pxDefaultSize
								className='left-indent'
							/>
						) }
						<CheckboxControl
							label="Remove jQuery Migrate"
							checked={ removeJqueryMigrate }
							onChange={ ( value ) => setRemoveJqueryMigrate( value ) }
							help="Some glorious day, WordPress will eventually remove this legacy script. Until then, this option removes the jQuery Migrate script that is loaded by default."
						/>
					</CardBody>
				</Card>
				<Card>
					<CardHeader>Miscellaneous Settings</CardHeader>
					<CardBody>
						<CheckboxControl
							label="Track User Last Login"
							checked={ trackUserLastLogin }
							onChange={ ( value ) => setTrackUserLastLogin( value ) }
							help="Enable this option to track the last time a user logged in. This information is displayed in the Users list, and can also be accessed using `get_user_meta($user_id, 'last_login', true)`"
						/>
						<CheckboxControl
							label="Hide Login Form"
							checked={ hideLoginForm }
							onChange={ ( value ) => setHideLoginForm( value ) }
							help="Hides the default WordPress login form located at /wp-login.php. Useful if you are using a custom login page or plugin. When enabled, can be overridden by appending '?showloginform' to the wp-login.php URL."
						/>
						<CheckboxControl
							label="Hide Admin Bar"
							checked={ hideAdminBar }
							onChange={ ( value ) => setHideAdminBar( value ) }
							help="Hides the admin bar on the frontend of the site for users with the selected roles. The admin bar is always shown in the dashboard."
							__nextHasNoMarginBottom={ hideAdminBar }
						/>
						{ hideAdminBar && (
							<div className="components-base-control left-indent">
								{ roles.map( ( role ) => (
									<CheckboxControl
										key={ role.value }
										label={ role.label }
										checked={ hideAdminBarRoles.includes( role.value ) }
										onChange={ ( checked ) =>
											setHideAdminBarRoles(
												checked
													? [ ...hideAdminBarRoles, role.value ]
													: hideAdminBarRoles.filter( ( r ) => r !== role.value )
											)
										}
										__nextHasNoMarginBottom
									/>
								) ) }
							</div>
						) }
						<CheckboxControl
							label="Include /search slug in search URLs"
							checked={ searchSlug }
							onChange={ ( value ) => setSearchSlug( value ) }
							help="If enabled, search URLs will include '/search' slug (e.g., example.com/search/query). If disabled, it will be example.com/?s=query."
						/>
						<CheckboxControl
							label="Custom 'Read more' Text (classic themes only)"
							checked={ customReadmore }
							onChange={ ( value ) => setCustomReadmore( value ) }
							help="Enable this option to replace the default 'Read more..' text at the end of excerpts with your own custom text. This only works for classic themes; modern block-based themes typically handle this differently and may not be affected by this setting, but you also can generally change the text in the FSE editor."
						/>
						{ customReadmore && (
							<TextControl
								label="Custom 'Read more' Text"
								value={ customReadmoreText }
								onChange={ ( value ) => setCustomReadmoreText( value ) }
								help="Replace the 'Read more..' at the end of excerpts with the custom text you provide. Leave blank to use the default text."
								__next40pxDefaultSize
								className='left-indent'
							/>
						) }
						<CheckboxControl
							label="Bypass HTTP URL Validation"
							checked={ bypassHttpValidateUrl }
							onChange={ ( value ) => setBypassHttpValidateUrl( value ) }
							help="Disables the built-in check that a request is not coming from the localhost. This is a useful security feature and should only be temporarily bypassed for specific situations, such as same-host site import/export."
						/>
						<CheckboxControl
							label="Remove Image Width/Height Attributes"
							checked={ removeAttWidth }
							onChange={ ( value ) => setRemoveAttWidth( value ) }
							help="For images and other blocks added in the editor, WordPress automatically sets a fixed-with value on the item in the DOM. This will remove that value."
						/>
						<CheckboxControl
							label="Log PHP Errors"
							checked={ enableErrorLogging }
							onChange={ ( value ) => setEnableErrorLogging( value ) }
							help="Writes PHP warnings and notices to the server's PHP error log (wherever the server's 'error_log' setting points). Has no effect if PHP is already configured to log errors. For WordPress's own debug.log, set WP_DEBUG_LOG in wp-config.php instead."
						/>
						<CheckboxControl
							label="Show PHP Errors to Administrators"
							checked={ showErrorsOnFrontend }
							onChange={ ( value ) => setShowErrorsOnFrontend( value ) }
							help="Collects PHP warnings and notices raised while a page loads and lists them in a panel at the bottom of the page. Only users who can manage options see the panel; visitors never do. Fatal errors are handled by WordPress's recovery mode instead."
						/>
						</CardBody>
				</Card>
				<Card>
					<CardHeader>Frontend Enhancements</CardHeader>
					<CardBody>
						<CheckboxControl
							label="Redirect on Login"
							checked={ redirectOnLogin }
							onChange={ ( value ) => setRedirectOnLogin( value ) }
							help="Redirect users to a specific URL after they log in."
						/>
						{ redirectOnLogin && (
							<TextControl
								label="Redirect on Login Target URL"
								value={ redirectOnLoginTarget }
								onChange={ ( value ) => setRedirectOnLoginTarget( value ) }
								help="The URL to which users will be redirected after logging in."
								__next40pxDefaultSize
								className='left-indent'
							/>
						) }
						<CheckboxControl
							label="Style Outbound Links"
							checked={ styleOutboundLinks }
							onChange={ ( value ) => setStyleOutboundLinks( value ) }
							help="If a link (&lt;a&gt;) has an 'href' value that links to an external website, apply specific styling to it."
						/>
						{ styleOutboundLinks && (
							<div class="components-base-control left-indent">
								<CheckboxControl
									label="Only Style Outbound Links in Content"
									checked={ styleOutboundLinksOnlyInContent }
									onChange={ ( value ) => setStyleOutboundLinksOnlyInContent( value ) }
									help="If enabled, only links within the post/page content will be styled as outbound links. Links in widgets, menus, and other areas will not be affected."
									__nextHasNoMarginBottom
								/>
								<div class="components-base-control">
									<Text variant="muted" size="small" as="p">
										<strong>NOTE:</strong> You can add the <code>.no-outbound-style</code> CSS class to DOM elements (or their parent) to prevent them from being styled as outbound links.
									</Text>
								</div>
							</div>
						) }
						<CheckboxControl
							label="Enable Snap Scrolling"
							checked={ snapScrolling }
							onChange={ ( value ) => setSnapScrolling( value ) }
							help="Enables snap scrolling behavior, where the viewport snaps to the nearest section when scrolling."
							__nextHasNoMarginBottom
						/>
						{ snapScrolling && (
							<CheckboxControl
								label="Use CSS for Snap Scrolling"
								checked={ snapScrollingCssMethod }
								onChange={ ( value ) => setSnapScrollingCssMethod( value ) }
								help={
									snapScrollingCssMethod
										? 'Use ".snap-container" and ".snap-section" CSS classes for snap scrolling behavior.'
										: 'Use Group blocks configured as <section> tags for snap scrolling behavior.'
								}
								__nextHasNoMarginBottom
								className='left-indent'
							/>
						) }
						{ snapScrolling && (
							<CheckboxControl
								label="Force Full Page Snaps"
								checked={ snapScrollingForceFullPages }
								onChange={ ( value ) => setSnapScrollingForceFullPages( value ) }
								help="When enabled, the snap scrolling will always snap to full page sections, even if the content is shorter than the viewport height."
								className='left-indent'
							/>
						) }
						{ snapScrolling && (
							<SelectControl
								label="Snap Offset Method"
								value={ snapScrollingOffsetMethod }
								onChange={ ( value ) => setSnapScrollingOffsetMethod( value ) }
								options={ [
									{ label: 'Disabled (no offset)', value: 'none' },
									{ label: 'Scroll padding on the container', value: 'scroll-padding' },
									{ label: 'Top padding on each section', value: 'section-padding' },
								] }
								help="How to keep snapped sections clear of a sticky header (any '.is-position-sticky' or '.snap-offset' element inside the container). 'Scroll padding' offsets where each section stops; 'Top padding' adds the header's height to each section's own top padding, preserving any spacing preset already set on it."
								__next40pxDefaultSize
								className='left-indent'
							/>
						) }
						<CheckboxControl
							label="Enable Smooth Scrolling"
							checked={ smoothScrolling }
							onChange={ ( value ) => setSmoothScrolling( value ) }
							help="Enables smooth scrolling behavior for anchor links and general page scrolling."
						/>
						<CheckboxControl
							label="Fill Elements on Scroll"
							checked={ fillOnScroll }
							onChange={ ( value ) => setFillOnScroll( value ) }
							help="Elements with the '.fill-on-scroll' class have their background and box shadow hidden until the page scrolls past them by their own height (or 100px, whichever is greater), at which point the assigned values transition in. Useful for a sticky header that should sit transparently over a hero graphic and become opaque once the page scrolls. Scrolling back up hides them again."
						/>
						<CheckboxControl
							label="Highlight Active Navigation Link"
							checked={ highlightActiveNav }
							onChange={ ( value ) => setHighlightActiveNav( value ) }
							help="On single-page sites, adds the '.active-nav-link' CSS class to the navigation link whose anchor target is currently being viewed."
							__nextHasNoMarginBottom
						/>
						{ highlightActiveNav && (
							<CheckboxControl
								label="Use Default Active Link Styling"
								checked={ highlightActiveNavDefaultStyle }
								onChange={ ( value ) => setHighlightActiveNavDefaultStyle( value ) }
								help="Applies a built-in animated underline to the active navigation link. Disable this to style the '.active-nav-link' class yourself."
								className='left-indent'
							/>
						) }
						<CheckboxControl
							label="Enable Random Tagline"
							checked={ randomTagline }
							onChange={ ( value ) => setRandomTagline( value ) }
							help="Replaces the default site tagline with a random tagline from your custom list on each page load."
						/>
						{ randomTagline && (
							<CheckboxControl
								label="Random Tagline in HTML Body Only"
								checked={ randomTaglineBodyOnly }
								onChange={ ( value ) => setRandomTaglineBodyOnly( value ) }
								help="Only replace the tagline in the body of the site, not in the <head> section. It is recommended to enable this to avoid SEO issues."
								className='left-indent'
							/>
						) }
						{ randomTagline && (
							<TextareaControl
								label="Random Tagline List"
								value={ randomTaglineList }
								onChange={ ( value ) => setRandomTaglineList( value ) }
								help="Enter one tagline per line. These will be randomly selected and displayed as the site tagline."
								__next40pxDefaultSize
								className='left-indent'
							/>
						) }
					</CardBody>
				</Card>
				<Card>
					<CardHeader>Skip Homepage Settings</CardHeader>
					<CardBody>
						<CheckboxControl
							label="Enable Skip Homepage"
							checked={ skipHomepage }
							onChange={ ( value ) => setSkipHomepage( value ) }
							help="Uses a small cookie and Javascript to skip the home page and automatically redirect the visitor to a different page"
						/>
						{ skipHomepage && (
							<>
								<CheckboxControl
									label="Show Homepage Only Once"
									checked={ skipHomepageShowonce }
									onChange={ ( value ) => setSkipHomepageShowonce( value ) }
									help="Enabling this will show the front page once, then skip on subsequent visits. If this setting is disabled, the front page will never be shown. This setting uses a client-side cookie; if the user has disabled cookies or clears their browser cache, the front page will be shown again."
									className='left-indent'
									/>
								<TextControl
									label="Skip Homepage Target URL"
									value={ skipHomepageTarget }
									onChange={ ( value ) => setSkipHomepageTarget( value ) }
									help="The URL to which visitors will be redirected when skipping the homepage."
									__next40pxDefaultSize
									className='left-indent'
								/>
							</>
						) }
					</CardBody>
				</Card>
				<Card>
					<CardHeader>Jump to Anchor Settings</CardHeader>
					<CardBody>
						<CheckboxControl
							label="Enable Jump to Anchor"
							checked={ jumpToAnchor }
							onChange={ ( value ) => setJumpToAnchor( value ) }
							help="Automatically scrolls to a specific element when a page loads. Applies to every page that contains the element, unless the URL already points to another anchor."
						/>
						{ jumpToAnchor && (
							<>
								<TextControl
									label="Element ID"
									value={ jumpToAnchorTarget }
									onChange={ ( value ) => setJumpToAnchorTarget( value ) }
									help="The ID of the element to scroll to, such as 'main-content'. In the block editor, this is the 'HTML anchor' in a block's Advanced settings."
									__next40pxDefaultSize
									className='left-indent'
								/>
								<CheckboxControl
									label="Only on Subsequent Visits"
									checked={ jumpToAnchorOnlySubsequent }
									onChange={ ( value ) => setJumpToAnchorOnlySubsequent( value ) }
									help="Shows the page from the top on the first visit, then jumps each time after that. Visits are tracked separately for each page with a cookie that lasts up to 30 days (7 days in Safari)."
									className='left-indent'
								/>
								<CheckboxControl
									label="Animate the Scroll"
									checked={ jumpToAnchorAnimate }
									onChange={ ( value ) => setJumpToAnchorAnimate( value ) }
									help="Scrolls smoothly to the element instead of jumping straight to it. Visitors who prefer reduced motion always get the jump."
									className='left-indent'
								/>
							</>
						) }
					</CardBody>
				</Card>
				<Card>
					<CardHeader>Swap Content Settings</CardHeader>
					<CardBody>
						<CheckboxControl
							label="Swap Content on Subsequent Visits"
							checked={ swapContent }
							onChange={ ( value ) => setSwapContent( value ) }
							help="Inside an element with the '.swap-container' class, direct children with the '.swap-first-time' class are shown on a visitor's first visit to the page, and those with the '.swap-other-times' class are shown on later visits. Other children are always shown. Visits are tracked separately for each page with a cookie that lasts up to 30 days (7 days in Safari)."
						/>
					</CardBody>
				</Card>
			</VStack>
			<Spacer />
			<HStack justify="flex-start" gap={ 1 }>
				<SaveButton onClick={ saveSettings } disabled={ !isDirty } />
				<Notices />
			</HStack>
			<Spacer marginY={2}>
				<ErrorList />
			</Spacer>
			<Spacer marginY={20}/>
			<VStack gap={ 1 } align="stretch">
				<Divider />
				<small>Version { version }</small>
				<small>Website: <a href="https://acordis.co" target="_blank" rel="noreferrer">acordis.co</a></small>
			</VStack>
		</div>
	);
};

export { SettingsPage };