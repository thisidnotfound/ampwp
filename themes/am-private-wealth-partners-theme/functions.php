<?php
/* =================================================================

	Global Settings

 ================================================================= */

/* Misc Settings
=================================== */

/* WordPress by default, creates attachment pages for all media attached
to posts. They tend to be pointless, and no one one knows why they exist.
(That's a FACT.) Often, attachment pages are neglected and unstyled, and
look ugly. These pages will now be turned off by default. To turn them
back on, for whatever dumb reason, change this value to false. */
define("KILL_ATTACHMENT_PAGE", true); //(true/false)


/* Fixes bug in 4.7.2 that breaks mime types. Was supposed to be fixed
in 4.7.3 ...but that doesn't seem to be the case, so this has been added
to jb-core for the moment. */
define("DISABLE_REAL_MIME_CHECK", true); //(true/false)


/* Disable Ability For "Anyone can register" On Settings General Page */
update_option('users_can_register', 0);



/* =================================================================

	Theme Supports

================================================================= */

add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('html5', array('gallery', 'caption'));



/* =================================================================

	Required Files

	It's best to avoid editing these files directly! If you need
	to adjust something, do it in this functions.php file.

================================================================= */

/* Functions that require no configuration and are worth being in every WordPress theme. Also includes Mobile_Detect */
require_once('inc/core.php');

// Useful WordPress specific Functions created by JB
require_once('inc/jb-functions.php');

// Custom Posts Setup
// require_once( 'inc/customposts.php' );

// Custom Taxonomy Setup
// require_once( 'inc/customtax.php' );

// ACF Specific functions & template tags
// if (class_exists('acf'))
// 	require_once( 'inc/acf.php' );

// Gravity forms specific functions
if (class_exists('GFForms'))
	require_once('inc/gravity.php');



/* ==========================================================================

	Htpasswd Settings

========================================================================= */

// define('HTA_USER', 'replace');
// define('HTA_PWD', 'replace');



/* ==========================================================================

	Mobile & Tablet Detection

========================================================================= */

if (!class_exists('Mobile_Detect')) {
	require_once(get_template_directory() . '/inc/Mobile_Detect.php');
}
global $deviceType;
$detect = new Mobile_Detect;

$deviceType = ($detect->isMobile() ? ($detect->isTablet() ? 'tablet' : 'phone') : 'computer');



/* ==========================================================================

	Get Customizer info

========================================================================== */

include(get_stylesheet_directory() . '/customizer/customizer-setup.php');




/* ==========================================================================

	Admin Simplification.

========================================================================== */

add_action('admin_menu', function () {
	remove_meta_box('commentsdiv', array('page', 'post'), 'normal'); 		// Comments meta box
	remove_meta_box('authordiv', array('page', 'post'), 'normal'); 			// Author meta box
	remove_meta_box('tagsdiv-post_tag', array('page', 'post'), 'side'); 		// Post tags meta box
	// remove_meta_box( 'categorydiv', array('page', 'post'), 'side' ); 		// Category meta box
	// remove_meta_box( 'postexcerpt', array('page', 'post'), 'normal' ); 		// Excerpt meta box
	remove_meta_box('trackbacksdiv', array('page', 'post'), 'normal'); 		// Trackbacks meta box
	// remove_meta_box( 'postcustom', array('page', 'post'), 'normal' ); 		// Custom fields meta box
	remove_meta_box('commentstatusdiv', array('page', 'post'), 'normal'); 	// Comment status meta box
	// remove_meta_box( 'postimagediv', array('page', 'post'), 'side' ); 		// Featured image meta box
	// remove_meta_box( 'pageparentdiv', array('page', 'post'), 'side' ); 		// Page attributes meta box
	// remove_menu_page('index.php'); 							// Dashboard
	// remove_menu_page('edit.php'); 							// Posts
	// remove_menu_page('upload.php');							// Media
	remove_menu_page('link-manager.php'); 						// Links
	// remove_menu_page('edit.php?post_type=page'); 			// Pages
	remove_menu_page('edit-comments.php'); 						// Comments
	// remove_menu_page('themes.php'); 							// Appearance
	// remove_menu_page('plugins.php'); 						// Plugins
	// remove_menu_page('users.php'); 							// Users
	// remove_menu_page('tools.php'); 							// Tools
	// remove_menu_page('options-general.php'); 				// Settings
});


/* Remove Meta Boxes */
// add_action( 'add_meta_boxes', function() {
// remove_meta_box( 'tagsdiv-post_tag', 'post', 'side' ); // remove the Tags box
// remove_meta_box( 'formatdiv', 'post', 'side' ); // remove the Format box
// remove_meta_box( 'categorydiv', 'post', 'side' ); // remove the Categories box
// });


/* Create Custom User Role: PulsePowered */
add_action('init', function () {
	// Get administrator role capabilities
	$admin_role = get_role('administrator');

	if ($admin_role && !get_role('pulsepowered')) {
		// Create the pulsepowered role with all admin capabilities
		add_role('pulsepowered', 'Pulse Powered', $admin_role->capabilities);

		// Add WP Activity Log specific capabilities
		$role = get_role('pulsepowered');
		if ($role) {
			$role->add_cap('view_audit_log');
			$role->add_cap('edit_audit_log');
			$role->add_cap('manage_wsal');
		}
	}
});

/* =================================================================

	Auto-provision Trust, Estate & Foundation landing page

   Creates the page (if missing) and sets:
   - parent: "What We Do" (slug: what-we-do)
   - template: templates/page-trust-estate-foundation.php
   - slug: trust-estate-foundation

   Runs once and then no-ops.

================================================================= */

add_action('init', function () {
	$option_key = 'ampwp_seed_trust_estate_foundation_page_v1';
	if (get_option($option_key)) {
		return;
	}

	$slug = 'trust-estate-foundation';
	$parent = get_page_by_path('what-we-do', OBJECT, 'page');
	$parent_id = $parent ? (int) $parent->ID : 0;

	$existing = get_page_by_path('what-we-do/' . $slug, OBJECT, 'page');
	if ($existing) {
		// Ensure the correct template is applied.
		update_post_meta($existing->ID, '_wp_page_template', 'templates/page-trust-estate-foundation.php');
		update_option($option_key, (int) $existing->ID);
		return;
	}

	$page_id = wp_insert_post([
		'post_title' => 'Trust, Estate, & Foundation Services',
		'post_name' => $slug,
		'post_status' => 'publish',
		'post_type' => 'page',
		'post_parent' => $parent_id,
		'menu_order' => 0,
	]);

	if (!is_wp_error($page_id) && $page_id) {
		update_post_meta($page_id, '_wp_page_template', 'templates/page-trust-estate-foundation.php');
		update_option($option_key, (int) $page_id);
	}
}, 20);

/* Hide PulsePowered role unless user already has it */
add_filter('editable_roles', function ($roles) {
	// Get the user being edited
	$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

	if ($user_id) {
		$user = get_userdata($user_id);
		// Only show PulsePowered if this user already has it
		if ($user && !in_array('pulsepowered', $user->roles)) {
			unset($roles['pulsepowered']);
		}
	} else {
		// Hide on add new user page
		unset($roles['pulsepowered']);
	}

	return $roles;
});

/* Protect specific admin users from being edited/deleted by other admins */
add_filter('map_meta_cap', function ($caps, $cap, $user_id, $args) {
	// Protected users (your team)
	$protected_users = array('jpoulos', 'mcagalingan', 'uhfjni', 'azeem-pulse-admin');

	// Check if trying to edit or delete a user
	if (($cap === 'edit_user' || $cap === 'delete_user') && isset($args[0])) {
		$target_user_id = $args[0];
		$current_user = get_userdata($user_id);
		$target_user = get_userdata($target_user_id);

		// If target is in protected list
		if ($target_user && in_array($target_user->user_login, $protected_users)) {
			// Check if current user is also in protected list
			if ($current_user && !in_array($current_user->user_login, $protected_users)) {
				// Non-protected user trying to edit protected user - block it
				$caps[] = 'do_not_allow';
			}
		}
	}

	return $caps;
}, 10, 4);



/* =================================================================

	Menus & Image Size

	Adds a 'primary' & 'footer' navigation by default.
	Specify any additional navigation menus and image sizes you
	may need for this build here.

================================================================= */
add_filter('intermediate_image_sizes_advanced', 'jb_remove_default_image_sizes');

function jb_remove_default_image_sizes($sizes)
{
	// unset( $sizes['thumbnail']); // 150px
	unset($sizes['medium']); // 300px
	unset($sizes['medium_large']); // 768px
	unset($sizes['large']); // 1024px
	return $sizes;
}

add_action('after_setup_theme', function () {
	register_nav_menus(array('header' => 'Header Navigation'));
	register_nav_menus(array('footer' => 'Footer Navigation'));
	register_nav_menus(array('legal' => 'Legal Navigation'));

	// add_image_size( 'post-thumbnail', 600, 400, true );
}, 15);



/* =================================================================

	Scripts & Styles

	Make adjustments / additions as necessary. If you are using
	Google Fonts, add them in here in the 'google-fonts' section.

================================================================= */

add_action('wp_enqueue_scripts', function () {

	/* filetime() portion is important! It will automatically flush out the old css or js file when you make a new change to said file! */

	wp_enqueue_script('splide-js', get_stylesheet_directory_uri() . '/js/vendors/splide.min.js', array('jquery'), filemtime(get_stylesheet_directory() . '/js/vendors/splide.min.js'), false);

	wp_enqueue_script('site-js', get_stylesheet_directory_uri() . '/js/site.js', array('jquery'), filemtime(get_stylesheet_directory() . '/js/site.js'), true);

	// wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&display=swap', array(), false, 'all');

	wp_enqueue_style('splide-css', get_stylesheet_directory_uri() . '/css/vendors/splide.min.css', array(), filemtime(get_stylesheet_directory() . '/css/vendors/splide.min.css'), 'all');

	wp_enqueue_style('theme-css', get_stylesheet_directory_uri() . '/css/theme.css', array(), filemtime(get_stylesheet_directory() . '/css/theme.css'), 'all');

	wp_enqueue_style('style', get_stylesheet_directory_uri() . '/style.css', array('theme-css'), filemtime(get_stylesheet_directory() . '/style.css'), 'all');

	wp_enqueue_script('waypointsJquery', get_template_directory_uri() . '/js/jquery.waypoints.min.js', array('jquery'), '1.0', true);
});





// function to quickly build link fields
if (class_exists('acf')) {
	function jb_link($ID = '', $sub_field = false, $wrapper = ['start', 'end'], $link_title_override = '', $link_icon = '')
	{

		if ('' != $ID) {
			$ID = $ID;
		} else {
			$ID = empty($ID);
		}

		// Is it a Field or Sub Field
		if (false == $sub_field)
			$link_fields = get_field('link', $ID);
		else $link_fields = get_sub_field('link', $ID);

		if ($link_fields) {
			// Get fields from array
			$link_title = $link_fields['title'];
			$link = $link_fields['url'];
			$link_target = $link_fields['target'];

			if ('' == $link_title_override) {
				if ('' != $link_title)
					$link_title = $link_title;
				else $link_title = $link;
			} else {
				$link_title = $link_title_override;
			}

			if (true == $link_target)
				$link_target = ' target="' . $link_target . '"';
			else $link_target = '';

			// Link Icon
			if ('' != $link_icon)
				$link_icon = '<img src="' . get_stylesheet_directory_uri() . $link_icon . '">';
			else $link_icon = '';

			// Generate Link
			if ($link_fields)
				$link = $wrapper[0] . '<a href="' . esc_url($link) . '"' . $link_target . '><span>' . wp_kses_post($link_title) . esc_url($link_icon) . '</span></a>' . $wrapper[1];
			else
				$link = '';

			return $link;
		} else {
			return '';
		}
	}
}
// only on staging
// Add a Rewrite Rule: Add a rewrite rule to handle the /bio/post-slug/ URL structure.
function add_bio_rewrite_rule()
{
	add_rewrite_rule(
		'^bio/([^/]+)/?$',
		'index.php?bio_slug=$matches[1]',
		'top'
	);
}
add_action('init', 'add_bio_rewrite_rule');

function add_bio_query_var($vars)
{
	$vars[] = 'bio_slug';
	return $vars;
}
add_filter('query_vars', 'add_bio_query_var');

// Handle the Redirect: Use the template_redirect action hook to perform the redirect.
function bio_template_redirect()
{
	$bio_slug = get_query_var('bio_slug');
	if ($bio_slug) {
		$redirect_url = home_url('/who-we-are/our-team/?team-bio=' . $bio_slug);
		wp_redirect($redirect_url, 301);
		exit;
	}
}
add_action('template_redirect', 'bio_template_redirect');


add_action('admin_bar_menu', function ($wp_admin_bar) {
	if (
		current_user_can('manage_options') &&
		strpos($_SERVER['REQUEST_URI'], '/staging/') === false &&
		strpos($_SERVER['HTTP_HOST'], '.local') === false
	) {
		$wp_admin_bar->add_node([
			'id' => 'sucuri-clear-cache',
			'title' => 'Clear Firewall Cache',
			'href' => 'https://waf.sucuri.net/api?k=e61268df0b43c73b3c293e3f8a98ca13&s=6ea96b52d4de9603e54727324fa56895&a=clearcache',
			'meta' => [
				'title' => 'Clear Sucuri Cache',
				'target' => '_blank',
				'class' => 'sucuri-clear-cache-link'
			]
		]);
	}
}, 100);

add_action('acf/init', function () {
	if (function_exists('acf_add_options_page')) {

		acf_add_options_page(array(
			'page_title'    => 'Theme General Settings',
			'menu_title'    => 'Theme Settings',
			'menu_slug'     => 'theme-general-settings',
			'capability'    => 'edit_posts',
			'redirect'      => false
		));
	}
});
