<?php
/**
 * Smartcare Admin Enhancements & ACF Tab Controller
 *
 * Provides:
 * 1. Automatic sync of ACF Local JSON field groups into the database so they appear
 *    under "Custom Fields > Field Groups" without requiring manual sync clicks.
 * 2. Tab consolidation engine that unifies split ACF tabs into a single clean top bar
 *    on both the Theme Settings page and the Homepage post edit screen.
 * 3. Robust field visibility controller ensuring clicking any tab shows ONLY that
 *    tab's fields and cleanly hides all other sections.
 * 4. Crisp, native admin styling for ACF tab navigation.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Auto-Sync ACF Local JSON Field Groups into Database
 *
 * Ensures all JSON field groups in /acf-json/ are imported into the database automatically
 * so admins can view and edit them directly in Custom Fields > Field Groups (All).
 */
add_action( 'admin_init', 'smartcare_auto_sync_acf_json_groups' );
function smartcare_auto_sync_acf_json_groups() {
	if ( ! function_exists( 'acf_get_field_groups' ) || ! function_exists( 'acf_import_field_group' ) ) {
		return;
	}

	$json_dir = defined( 'SMARTCARE_DIR' ) ? SMARTCARE_DIR . '/acf-json' : get_template_directory() . '/acf-json';
	if ( ! is_dir( $json_dir ) ) {
		return;
	}

	$json_files = glob( $json_dir . '/*.json' );
	if ( empty( $json_files ) ) {
		return;
	}

	$existing_groups = function_exists( 'acf_get_raw_field_groups' ) ? acf_get_raw_field_groups() : acf_get_field_groups();
	$existing_keys   = array();
	$existing_mods   = array();

	foreach ( $existing_groups as $group ) {
		if ( ! empty( $group['key'] ) ) {
			$existing_keys[ $group['key'] ] = ! empty( $group['ID'] ) ? (int) $group['ID'] : 0;
			$existing_mods[ $group['key'] ] = ! empty( $group['modified'] ) ? (int) $group['modified'] : 0;
		}
	}

	foreach ( $json_files as $file ) {
		$json_content = file_get_contents( $file );
		if ( empty( $json_content ) ) {
			continue;
		}

		// Strip UTF-8 BOM if present so json_decode never fails
		if ( substr( $json_content, 0, 3 ) === "\xEF\xBB\xBF" ) {
			$json_content = substr( $json_content, 3 );
		}

		$group_data = json_decode( $json_content, true );
		if ( empty( $group_data ) || ! is_array( $group_data ) || empty( $group_data['key'] ) ) {
			continue;
		}

		$key        = $group_data['key'];
		$file_mtime = filemtime( $file );
		$json_mod   = ! empty( $group_data['modified'] ) ? (int) $group_data['modified'] : $file_mtime;
		$db_id      = isset( $existing_keys[ $key ] ) ? (int) $existing_keys[ $key ] : 0;
		$db_mod     = isset( $existing_mods[ $key ] ) ? (int) $existing_mods[ $key ] : 0;

		// Import if group does not exist in database yet, or if JSON file was modified
		if ( ! $db_id || ( $json_mod && $json_mod > $db_mod ) ) {
			if ( $db_id ) {
				$group_data['ID'] = $db_id;
			}
			acf_import_field_group( $group_data );
		}
	}
}

/**
 * 2. Enqueue Admin CSS for ACF Tabs & Theme Settings
 */
add_action( 'admin_head', 'smartcare_admin_tab_styles' );
function smartcare_admin_tab_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && ( 'acf-field-group' === $screen->post_type || false !== strpos( $screen->id, 'acf-field-group' ) || false !== strpos( $screen->id, 'acf-tools' ) ) ) {
		return;
	}
	?>
	<style type="text/css">
		/* Instantly hide any redundant/split tab wraps down the page to prevent jump */
		.acf-fields > .acf-tab-wrap ~ .acf-tab-wrap {
			display: none !important;
		}

		/* Styling the primary ACF Tab Navigation Bar */
		.acf-tab-wrap {
			margin: -1px -1px 20px -1px !important;
			background: #f0f0f1;
			border-bottom: 1px solid #c3c4c7;
			padding: 10px 12px 0 12px !important;
		}

		.acf-tab-group {
			display: flex !important;
			flex-wrap: wrap !important;
			gap: 4px !important;
			margin: 0 !important;
			padding: 0 !important;
			border-bottom: none !important;
			list-style: none !important;
		}

		.acf-tab-group li {
			margin: 0 !important;
			padding: 0 !important;
			display: inline-block !important;
		}

		.acf-tab-group li a.acf-tab-button {
			display: inline-block !important;
			padding: 8px 14px !important;
			font-size: 13px !important;
			font-weight: 500 !important;
			line-height: 1.4 !important;
			color: #3c434a !important;
			background: #e2e4e7 !important;
			border: 1px solid #c3c4c7 !important;
			border-bottom: 1px solid #c3c4c7 !important;
			border-radius: 4px 4px 0 0 !important;
			text-decoration: none !important;
			transition: all 0.15s ease-in-out !important;
			box-shadow: none !important;
			outline: none !important;
		}

		.acf-tab-group li a.acf-tab-button:hover {
			background: #ffffff !important;
			color: #135e96 !important;
			border-color: #8c8f94 !important;
		}

		.acf-tab-group li.active a.acf-tab-button {
			background: #ffffff !important;
			color: #1d2327 !important;
			font-weight: 600 !important;
			border-color: #c3c4c7 !important;
			border-bottom-color: #ffffff !important;
			border-top: 3px solid #2271b1 !important;
			padding-top: 6px !important;
			margin-bottom: -1px !important;
		}

		/* Theme Settings Options Page Layout Polish */
		.toplevel_page_smartcare-theme-settings #poststuff {
			padding-top: 10px;
		}

		.toplevel_page_smartcare-theme-settings .acf-postbox {
			border: 1px solid #c3c4c7;
			box-shadow: 0 1px 2px rgba(0,0,0,0.05);
			background: #fff;
		}

		.toplevel_page_smartcare-theme-settings .acf-postbox > .postbox-header {
			background: #f6f7f7;
			border-bottom: 1px solid #c3c4c7;
			padding: 12px 16px;
		}

		.toplevel_page_smartcare-theme-settings .acf-postbox > .postbox-header h2 {
			font-size: 15px;
			font-weight: 600;
			margin: 0;
			color: #1d2327;
		}

		/* Prevent browser scroll anchoring from jumping to top when toggling tall ACF tabs */
		body.wp-admin,
		#poststuff,
		.interface-interface-skeleton__content,
		.acf-postbox,
		.acf-fields,
		.acf-field {
			overflow-anchor: none !important;
		}

		/* Fix WordPress Admin & ACF Select Dropdown Option Text Visibility */
		select,
		select:focus,
		.acf-field select,
		.acf-field select:focus {
			color: #2c3338 !important;
			background-color: #ffffff !important;
		}

		select option,
		.acf-field select option {
			color: #2c3338 !important;
			background-color: #ffffff !important;
		}

		select option:hover,
		select option:focus,
		select option:checked,
		.acf-field select option:hover,
		.acf-field select option:focus,
		.acf-field select option:checked {
			color: #ffffff !important;
			background-color: #2271b1 !important;
		}

		/* Select2 Dropdown Styling & Highlighting Fix */
		.select2-container--default .select2-selection--single {
			background-color: #ffffff !important;
			border-color: #8c8f94 !important;
		}

		.select2-container--default .select2-selection--single .select2-selection__rendered {
			color: #2c3338 !important;
			line-height: 28px !important;
		}

		.select2-container--default .select2-results__option {
			color: #2c3338 !important;
			background-color: #ffffff !important;
		}

		.select2-container--default .select2-results__option--highlighted,
		.select2-container--default .select2-results__option--highlighted[aria-selected] {
			background-color: #2271b1 !important;
			color: #ffffff !important;
		}

		.select2-container--default .select2-results__option[aria-selected="true"] {
			background-color: #f0f0f1 !important;
			color: #2c3338 !important;
		}
	</style>
	<?php
}

/**
 * 3. Enqueue Admin JS for ACF Tab Consolidation & Control
 */
add_action( 'admin_footer', 'smartcare_admin_tab_script', 50 );
function smartcare_admin_tab_script() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && ( 'acf-field-group' === $screen->post_type || false !== strpos( $screen->id, 'acf-field-group' ) || false !== strpos( $screen->id, 'acf-tools' ) ) ) {
		return;
	}
	?>
	<script type="text/javascript">
	(function($) {
		'use strict';

		// Failsafe: Never execute on ACF Field Group Builder or ACF Tools
		if ($('body').hasClass('post-type-acf-field-group') || $('#acf-field-group-fields').length || $('.acf-field-list-wrap').length) {
			return;
		}

		/**
		 * Preserve scroll position across ACF native tab switch without blocking ACF handlers.
		 * Temporarily pinning container min-height prevents browser scroll clamping when
		 * ACF hides the outgoing tab before showing the incoming tab.
		 */
		var pendingScrollLockTimer = null;
		function lockScrollAcrossTabSwitch(btnEl) {
			var savedWinY = window.pageYOffset || document.documentElement.scrollTop || 0;
			var $editorScrollEl = $('.interface-interface-skeleton__content').first();
			var savedEditorY = $editorScrollEl.length ? $editorScrollEl.scrollTop() : 0;
			var postbox = btnEl.closest ? btnEl.closest('.acf-postbox, .postbox') : null;
			var wpBody = document.getElementById('wpbody-content');

			if (postbox) {
				postbox.style.minHeight = postbox.offsetHeight + 'px';
			}
			if (wpBody) {
				wpBody.style.minHeight = wpBody.offsetHeight + 'px';
			}

			var apply = function() {
				if ($editorScrollEl && $editorScrollEl.length) {
					var maxEdScroll = Math.max(0, $editorScrollEl[0].scrollHeight - $editorScrollEl[0].clientHeight);
					var targetEdY = Math.min(savedEditorY, maxEdScroll);
					if (Math.abs($editorScrollEl.scrollTop() - targetEdY) > 2) {
						$editorScrollEl.scrollTop(targetEdY);
					}
				}
				var curWinY = window.pageYOffset || document.documentElement.scrollTop || 0;
				var maxWinScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
				var targetWinY = Math.min(savedWinY, maxWinScroll);
				if (Math.abs(curWinY - targetWinY) > 2) {
					window.scrollTo(0, targetWinY);
				}
			};

			if (window.requestAnimationFrame) {
				window.requestAnimationFrame(apply);
			}
			setTimeout(apply, 0);
			setTimeout(apply, 50);

			if (pendingScrollLockTimer) {
				clearTimeout(pendingScrollLockTimer);
			}
			pendingScrollLockTimer = setTimeout(function() {
				if (postbox) postbox.style.minHeight = '';
				if (wpBody) wpBody.style.minHeight = '';
				apply();
			}, 120);
		}

		// Capture scroll & height right before ACF handles the click (never stop propagation)
		document.addEventListener('click', function(e) {
			var btnEl = e.target && e.target.closest ? e.target.closest('.acf-tab-wrap .acf-tab-button') : null;
			if (!btnEl) return;
			lockScrollAcrossTabSwitch(btnEl);
		}, true);

		/**
		 * Only consolidate if a single .acf-fields container actually has split tab bars.
		 * Single-bar groups (such as Product Specifications) stay 100% under native ACF control.
		 */
		function consolidateSplitTabs() {
			$('.acf-postbox > .inside, .acf-fields.-top, .acf-fields.-left, .acf-form-fields > .acf-fields').each(function() {
				var $container = $(this);
				var $tabWraps  = $container.children('.acf-tab-wrap');
				if ($tabWraps.length <= 1) {
					return;
				}
				var $primaryWrap  = $tabWraps.first();
				var $primaryGroup = $primaryWrap.find('.acf-tab-group');
				$tabWraps.not($primaryWrap).each(function() {
					var $extraWrap = $(this);
					$extraWrap.find('.acf-tab-group li').appendTo($primaryGroup);
					$extraWrap.remove();
				});
			});
		}

		// Live toggle for 3D Model Viewer fields without page reload
		function sync3DViewerFields(instant) {
			var $toggleWrap = $('.acf-field[data-name="enable_3d_viewer"]');
			var $toggle = $toggleWrap.find('input[type="checkbox"]');
			if ($toggle.length && !$toggleWrap.hasClass('acf-hidden')) {
				var isChecked = $toggle.is(':checked');
				var $dependentFields = $('.acf-field[data-name="product_3d_model_file"], .acf-field[data-name="product_3d_model_file_white"], .acf-field[data-name="product_3d_poster"]');
				if (isChecked) {
					$dependentFields.removeClass('acf-hidden');
					if (instant) { $dependentFields.show(); } else { $dependentFields.slideDown(150); }
				} else {
					if (instant) { $dependentFields.hide(); } else { $dependentFields.slideUp(150); }
				}
			}
		}

		$(document).on('change', '.acf-field[data-name="enable_3d_viewer"] input[type="checkbox"]', function() {
			sync3DViewerFields(false);
		});

		if (typeof acf !== 'undefined') {
			acf.add_action('ready', function() {
				consolidateSplitTabs();
				sync3DViewerFields(true);
			});
			acf.add_action('show_field', function(field) {
				if (field && field.get && field.get('name') === 'enable_3d_viewer') {
					sync3DViewerFields(true);
				}
			});
		}

		$(window).on('load', function() {
			consolidateSplitTabs();
			sync3DViewerFields(true);
		});

	})(jQuery);
	</script>
	<?php
}

/**
 * 4. ACF Location Rule Matching for WooCommerce Shop Page & Custom Slugs
 */
add_filter( 'acf/location/rule_match/page', 'smartcare_acf_location_match_shop_page', 10, 4 );
function smartcare_acf_location_match_shop_page( $match, $rule, $options, $field_group ) {
	$post_id = ! empty( $options['post_id'] ) ? (int) $options['post_id'] : 0;
	if ( ! $post_id ) {
		return $match;
	}

	if ( in_array( $rule['value'], array( 'shop', 'products' ), true ) ) {
		$shop_page_id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
		if ( $shop_page_id && $post_id === $shop_page_id ) {
			return ( $rule['operator'] === '==' );
		}
		$post = get_post( $post_id );
		if ( $post && in_array( $post->post_name, array( 'shop', 'products' ), true ) ) {
			return ( $rule['operator'] === '==' );
		}
	}

	if ( in_array( $rule['value'], array( 'comparison', 'compare-models' ), true ) ) {
		$post = get_post( $post_id );
		if ( $post && in_array( $post->post_name, array( 'comparison', 'compare-models' ), true ) ) {
			return ( $rule['operator'] === '==' );
		}
	}

	return $match;
}
