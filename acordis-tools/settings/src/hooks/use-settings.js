import apiFetch from '@wordpress/api-fetch';
import { useState, useEffect, useRef } from '@wordpress/element';
import { store as noticesStore } from '@wordpress/notices';
import { useDispatch } from '@wordpress/data';

const useSettings = () => {
	const [cleanupWpCrud, setCleanupWpCrud] = useState(false);
	const [addCustomCrud, setAddCustomCrud] = useState(false);
	const [customCrud, setCustomCrud] = useState('');
	const [removeJqueryMigrate, setRemoveJqueryMigrate] = useState(false);
	const [trackUserLastLogin, setTrackUserLastLogin] = useState(false);
	const [searchSlug, setSearchSlug] = useState(false);
	const [customReadmore, setCustomReadmore] = useState('');
	const [customReadmoreText, setCustomReadmoreText] = useState('');
	const [bypassHttpValidateUrl, setBypassHttpValidateUrl] = useState(false);
	const [removeAttWidth, setRemoveAttWidth] = useState(false);
	const [styleOutboundLinks, setStyleOutboundLinks] = useState(false);
	const [styleOutboundLinksOnlyInContent, setStyleOutboundLinksOnlyInContent] = useState(false);
	const [snapScrolling, setSnapScrolling] = useState(false);
	const [snapScrollingCssMethod, setSnapScrollingCssMethod] = useState(false);
	const [snapScrollingForceFullPages, setSnapScrollingForceFullPages] = useState(false);
	const [snapScrollingOffsetMethod, setSnapScrollingOffsetMethod] = useState('scroll-padding');
	const [smoothScrolling, setSmoothScrolling] = useState(false);
	const [fillOnScroll, setFillOnScroll] = useState(false);
	const [highlightActiveNav, setHighlightActiveNav] = useState(false);
	const [highlightActiveNavDefaultStyle, setHighlightActiveNavDefaultStyle] = useState(true);
	const [skipHomepage, setSkipHomepage] = useState(false);
	const [skipHomepageShowonce, setSkipHomepageShowonce] = useState(false);
	const [skipHomepageTarget, setSkipHomepageTarget] = useState('');
	const [jumpToAnchor, setJumpToAnchor] = useState(false);
	const [jumpToAnchorTarget, setJumpToAnchorTarget] = useState('');
	const [jumpToAnchorOnlySubsequent, setJumpToAnchorOnlySubsequent] = useState(false);
	const [jumpToAnchorAnimate, setJumpToAnchorAnimate] = useState(false);
	const [swapContent, setSwapContent] = useState(false);
	const [hideLoginForm, setHideLoginForm] = useState(false);
	const [hideAdminBar, setHideAdminBar] = useState(false);
	const [hideAdminBarRoles, setHideAdminBarRoles] = useState([]);
	const [randomTagline, setRandomTagline] = useState(false);
	const [randomTaglineBodyOnly, setRandomTaglineBodyOnly] = useState(true);
	const [randomTaglineList, setRandomTaglineList] = useState('');
	const [redirectOnLogin, setRedirectOnLogin] = useState(false);
	const [redirectOnLoginTarget, setRedirectOnLoginTarget] = useState('');
	const [enableErrorLogging, setEnableErrorLogging] = useState(false);
	const [showErrorsOnFrontend, setShowErrorsOnFrontend] = useState(false);

	const [isDirty, setIsDirty] = useState(false);
	const initialSettingsRef = useRef(null);

	const { createErrorNotice, createSuccessNotice } = useDispatch( noticesStore );
	
	useEffect( () => {
		apiFetch( { path: '/wp/v2/settings' } ).then( ( settings ) => {
			setCleanupWpCrud( settings.acordis_tools.cleanup_wp_crud || false );
			setAddCustomCrud( settings.acordis_tools.add_custom_crud || false );
			setCustomCrud( settings.acordis_tools.custom_crud || '' );
			setRemoveJqueryMigrate( settings.acordis_tools.remove_jquery_migrate || false );
			setTrackUserLastLogin( settings.acordis_tools.track_user_last_login || false );
			setSearchSlug( settings.acordis_tools.search_slug || false );
			setCustomReadmore( settings.acordis_tools.custom_readmore || false );
			setCustomReadmoreText( settings.acordis_tools.custom_readmore_text || '' );
			setBypassHttpValidateUrl( settings.acordis_tools.bypass_http_validate_url || false );
			setRemoveAttWidth( settings.acordis_tools.remove_att_width || false );
			setStyleOutboundLinks( settings.acordis_tools.style_outbound_links || false );
			setStyleOutboundLinksOnlyInContent( settings.acordis_tools.style_outbound_links_only_in_content || false );
			setSnapScrolling( settings.acordis_tools.snap_scrolling || false );
			setSnapScrollingCssMethod( settings.acordis_tools.snap_scrolling_css_method || false );
			setSnapScrollingForceFullPages( settings.acordis_tools.snap_scrolling_force_full_pages || false );
			setSnapScrollingOffsetMethod( settings.acordis_tools.snap_scrolling_offset_method || 'scroll-padding' );
			setSmoothScrolling( settings.acordis_tools.smooth_scrolling || false );
			setFillOnScroll( settings.acordis_tools.fill_on_scroll || false );
			setHighlightActiveNav( settings.acordis_tools.highlight_active_nav || false );
			setHighlightActiveNavDefaultStyle( settings.acordis_tools.highlight_active_nav_default_style ?? true );
			setSkipHomepage( settings.acordis_tools.skip_homepage || false );
			setSkipHomepageShowonce( settings.acordis_tools.skip_homepage_showonce || false );
			setSkipHomepageTarget( settings.acordis_tools.skip_homepage_target || '' );
			setJumpToAnchor( settings.acordis_tools.jump_to_anchor || false );
			setJumpToAnchorTarget( settings.acordis_tools.jump_to_anchor_target || '' );
			setJumpToAnchorOnlySubsequent( settings.acordis_tools.jump_to_anchor_only_subsequent || false );
			setJumpToAnchorAnimate( settings.acordis_tools.jump_to_anchor_animate || false );
			setSwapContent( settings.acordis_tools.swap_content || false );
			setHideLoginForm( settings.acordis_tools.hide_login_form || false );
			setHideAdminBar( settings.acordis_tools.hide_admin_bar || false );
			setHideAdminBarRoles( settings.acordis_tools.hide_admin_bar_roles || [] );
			setRandomTagline( settings.acordis_tools.random_tagline || false );
			setRandomTaglineBodyOnly( settings.acordis_tools.random_tagline_body_only ?? true );
			setRandomTaglineList( settings.acordis_tools.random_tagline_list || '' );
			setRedirectOnLogin( settings.acordis_tools.redirect_on_login || false );
			setRedirectOnLoginTarget( settings.acordis_tools.redirect_on_login_target || '' );
			setEnableErrorLogging( settings.acordis_tools.enable_error_logging || false );
			setShowErrorsOnFrontend( settings.acordis_tools.show_errors_on_frontend || false );

			// Capture initial loaded settings for dirty checking
			initialSettingsRef.current = {
				cleanup_wp_crud: settings.acordis_tools.cleanup_wp_crud || false,
				add_custom_crud: settings.acordis_tools.add_custom_crud || false,
				custom_crud: settings.acordis_tools.custom_crud || '',
				remove_jquery_migrate: settings.acordis_tools.remove_jquery_migrate || false,
				track_user_last_login: settings.acordis_tools.track_user_last_login || false,
				search_slug: settings.acordis_tools.search_slug || false,
				custom_readmore: settings.acordis_tools.custom_readmore || false,
				custom_readmore_text: settings.acordis_tools.custom_readmore_text || '',
				bypass_http_validate_url: settings.acordis_tools.bypass_http_validate_url || false,
				remove_att_width: settings.acordis_tools.remove_att_width || false,
				style_outbound_links: settings.acordis_tools.style_outbound_links || false,
				style_outbound_links_only_in_content: settings.acordis_tools.style_outbound_links_only_in_content || false,
				snap_scrolling: settings.acordis_tools.snap_scrolling || false,
				snap_scrolling_css_method: settings.acordis_tools.snap_scrolling_css_method || false,
				snap_scrolling_force_full_pages: settings.acordis_tools.snap_scrolling_force_full_pages || false,
				snap_scrolling_offset_method: settings.acordis_tools.snap_scrolling_offset_method || 'scroll-padding',
				smooth_scrolling: settings.acordis_tools.smooth_scrolling || false,
				fill_on_scroll: settings.acordis_tools.fill_on_scroll || false,
				highlight_active_nav: settings.acordis_tools.highlight_active_nav || false,
				highlight_active_nav_default_style: settings.acordis_tools.highlight_active_nav_default_style ?? true,
				skip_homepage: settings.acordis_tools.skip_homepage || false,
				skip_homepage_showonce: settings.acordis_tools.skip_homepage_showonce || false,
				skip_homepage_target: settings.acordis_tools.skip_homepage_target || '',
				jump_to_anchor: settings.acordis_tools.jump_to_anchor || false,
				jump_to_anchor_target: settings.acordis_tools.jump_to_anchor_target || '',
				jump_to_anchor_only_subsequent: settings.acordis_tools.jump_to_anchor_only_subsequent || false,
				jump_to_anchor_animate: settings.acordis_tools.jump_to_anchor_animate || false,
				swap_content: settings.acordis_tools.swap_content || false,
				hide_login_form: settings.acordis_tools.hide_login_form || false,
				hide_admin_bar: settings.acordis_tools.hide_admin_bar || false,
				hide_admin_bar_roles: settings.acordis_tools.hide_admin_bar_roles || [],
				random_tagline: settings.acordis_tools.random_tagline || false,
				random_tagline_body_only: settings.acordis_tools.random_tagline_body_only ?? true,
				random_tagline_list: settings.acordis_tools.random_tagline_list || '',
				redirect_on_login: settings.acordis_tools.redirect_on_login || false,
				redirect_on_login_target: settings.acordis_tools.redirect_on_login_target || '',
				enable_error_logging: settings.acordis_tools.enable_error_logging || false,
				show_errors_on_frontend: settings.acordis_tools.show_errors_on_frontend || false,
			};
		});
	}, [] );

	// mark dirty when current values differ from initial snapshot
	useEffect( () => {
		if (!initialSettingsRef.current) {
			return;
		}
		const current = {
			cleanup_wp_crud: cleanupWpCrud,
			add_custom_crud: addCustomCrud,
			custom_crud: customCrud,
			remove_jquery_migrate: removeJqueryMigrate,
			track_user_last_login: trackUserLastLogin,
			search_slug: searchSlug,
			custom_readmore: customReadmore,
			custom_readmore_text: customReadmoreText,
			bypass_http_validate_url: bypassHttpValidateUrl,
			remove_att_width: removeAttWidth,
			style_outbound_links: styleOutboundLinks,
			style_outbound_links_only_in_content: styleOutboundLinksOnlyInContent,
			snap_scrolling: snapScrolling,
			snap_scrolling_css_method: snapScrollingCssMethod,
			snap_scrolling_force_full_pages: snapScrollingForceFullPages,
			snap_scrolling_offset_method: snapScrollingOffsetMethod,
			smooth_scrolling: smoothScrolling,
			fill_on_scroll: fillOnScroll,
			highlight_active_nav: highlightActiveNav,
			highlight_active_nav_default_style: highlightActiveNavDefaultStyle,
			skip_homepage: skipHomepage,
			skip_homepage_showonce: skipHomepageShowonce,
			skip_homepage_target: skipHomepageTarget,
			jump_to_anchor: jumpToAnchor,
			jump_to_anchor_target: jumpToAnchorTarget,
			jump_to_anchor_only_subsequent: jumpToAnchorOnlySubsequent,
			jump_to_anchor_animate: jumpToAnchorAnimate,
			swap_content: swapContent,
			hide_login_form: hideLoginForm,
			hide_admin_bar: hideAdminBar,
			hide_admin_bar_roles: hideAdminBarRoles,
			random_tagline: randomTagline,
			random_tagline_body_only: randomTaglineBodyOnly,
			random_tagline_list: randomTaglineList,
			redirect_on_login: redirectOnLogin,
			redirect_on_login_target: redirectOnLoginTarget,
			enable_error_logging: enableErrorLogging,
			show_errors_on_frontend: showErrorsOnFrontend
		};

		// simple shallow comparison via JSON; adequate for primitive values here
		const dirty = JSON.stringify(current) !== JSON.stringify(initialSettingsRef.current);
		setIsDirty(dirty);
	}, [
		cleanupWpCrud,
		addCustomCrud,
		customCrud,
		removeJqueryMigrate,
		trackUserLastLogin,
		searchSlug,
		customReadmore,
		customReadmoreText,
		bypassHttpValidateUrl,
		removeAttWidth,
		styleOutboundLinks,
		styleOutboundLinksOnlyInContent,
		snapScrolling,
		snapScrollingCssMethod,
		snapScrollingForceFullPages,
		snapScrollingOffsetMethod,
		smoothScrolling,
		fillOnScroll,
		highlightActiveNav,
		highlightActiveNavDefaultStyle,
		skipHomepage,
		skipHomepageShowonce,
		skipHomepageTarget,
		jumpToAnchor,
		jumpToAnchorTarget,
		jumpToAnchorOnlySubsequent,
		jumpToAnchorAnimate,
		swapContent,
		hideLoginForm,
		hideAdminBar,
		hideAdminBarRoles,
		randomTagline,
		randomTaglineBodyOnly,
		randomTaglineList,
		redirectOnLogin,
		redirectOnLoginTarget,
		enableErrorLogging,
		showErrorsOnFrontend
	] );

	const saveSettings = () => {
		apiFetch( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: {
				acordis_tools: {
					cleanup_wp_crud: cleanupWpCrud,
					add_custom_crud: addCustomCrud,
					custom_crud: customCrud,
					remove_jquery_migrate: removeJqueryMigrate,
					track_user_last_login: trackUserLastLogin,
					search_slug: searchSlug,
					custom_readmore: customReadmore,
					custom_readmore_text: customReadmoreText,
					bypass_http_validate_url: bypassHttpValidateUrl,
					remove_att_width: removeAttWidth,
					style_outbound_links: styleOutboundLinks,
					style_outbound_links_only_in_content: styleOutboundLinksOnlyInContent,
					snap_scrolling: snapScrolling,
					snap_scrolling_css_method: snapScrollingCssMethod,
					snap_scrolling_force_full_pages: snapScrollingForceFullPages,
					snap_scrolling_offset_method: snapScrollingOffsetMethod,
					smooth_scrolling: smoothScrolling,
					fill_on_scroll: fillOnScroll,
					highlight_active_nav: highlightActiveNav,
					highlight_active_nav_default_style: highlightActiveNavDefaultStyle,
					skip_homepage: skipHomepage,
					skip_homepage_showonce: skipHomepageShowonce,
					skip_homepage_target: skipHomepageTarget,
					jump_to_anchor: jumpToAnchor,
					jump_to_anchor_target: jumpToAnchorTarget,
					jump_to_anchor_only_subsequent: jumpToAnchorOnlySubsequent,
					jump_to_anchor_animate: jumpToAnchorAnimate,
					swap_content: swapContent,
					hide_login_form: hideLoginForm,
					hide_admin_bar: hideAdminBar,
					hide_admin_bar_roles: hideAdminBarRoles,
					random_tagline: randomTagline,
					random_tagline_body_only: randomTaglineBodyOnly,
					random_tagline_list: randomTaglineList,
					redirect_on_login: redirectOnLogin,
					redirect_on_login_target: redirectOnLoginTarget,
					enable_error_logging: enableErrorLogging,
					show_errors_on_frontend: showErrorsOnFrontend
				}
			}
		} ).then( () => {
			if (initialSettingsRef.current) {
				initialSettingsRef.current = JSON.parse( JSON.stringify({
					cleanup_wp_crud: cleanupWpCrud,
					add_custom_crud: addCustomCrud,
					custom_crud: customCrud,
					remove_jquery_migrate: removeJqueryMigrate,
					track_user_last_login: trackUserLastLogin,
					search_slug: searchSlug,
					custom_readmore: customReadmore,
					custom_readmore_text: customReadmoreText,
					bypass_http_validate_url: bypassHttpValidateUrl,
					remove_att_width: removeAttWidth,
					style_outbound_links: styleOutboundLinks,
					style_outbound_links_only_in_content: styleOutboundLinksOnlyInContent,
					snap_scrolling: snapScrolling,
					snap_scrolling_css_method: snapScrollingCssMethod,
					snap_scrolling_force_full_pages: snapScrollingForceFullPages,
					snap_scrolling_offset_method: snapScrollingOffsetMethod,
					smooth_scrolling: smoothScrolling,
					fill_on_scroll: fillOnScroll,
					highlight_active_nav: highlightActiveNav,
					highlight_active_nav_default_style: highlightActiveNavDefaultStyle,
					skip_homepage: skipHomepage,
					skip_homepage_showonce: skipHomepageShowonce,
					skip_homepage_target: skipHomepageTarget,
					jump_to_anchor: jumpToAnchor,
					jump_to_anchor_target: jumpToAnchorTarget,
					jump_to_anchor_only_subsequent: jumpToAnchorOnlySubsequent,
					jump_to_anchor_animate: jumpToAnchorAnimate,
					swap_content: swapContent,
					hide_login_form: hideLoginForm,
					hide_admin_bar: hideAdminBar,
					hide_admin_bar_roles: hideAdminBarRoles,
					random_tagline: randomTagline,
					random_tagline_body_only: randomTaglineBodyOnly,
					random_tagline_list: randomTaglineList,
					redirect_on_login: redirectOnLogin,
					redirect_on_login_target: redirectOnLoginTarget,
					enable_error_logging: enableErrorLogging,
					show_errors_on_frontend: showErrorsOnFrontend
				} ) );
			}
			setIsDirty(false);

			createSuccessNotice( 'Settings saved successfully.', { type: 'snackbar' } );
		} ).catch( (e) => {
			createErrorNotice( `Failed to save settings. ${e}.` );
		} );
	};

	return {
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
		randomTagline,
		setRandomTagline,
		randomTaglineBodyOnly,
		setRandomTaglineBodyOnly,
		randomTaglineList,
		setRandomTaglineList,
		enableErrorLogging,
		setEnableErrorLogging,
		showErrorsOnFrontend,
		setShowErrorsOnFrontend,
		saveSettings,
		isDirty
	};
};

export default useSettings;