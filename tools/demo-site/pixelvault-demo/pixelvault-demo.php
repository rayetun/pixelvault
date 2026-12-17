<?php
/**
 * Plugin Name:       PixelVault Demo Site
 * Plugin URI:        https://pixelvault.rayetun.com/
 * Description:       Builds and guards the public PixelVault demo at pixelvault.rayetun.com. Seeds folders and files, assembles the pages from the plugin's own blocks, holds outbound mail, and resets the site nightly. Not for distribution.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            RayEtun
 * Author URI:        https://rayetun.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pixelvault-demo
 *
 * This plugin is NOT shipped to WordPress.org. It lives in /tools, which is
 * listed in .distignore, and it stays active on the demo site as a guard.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

define( 'PVDEMO_VERSION', '1.0.0' );
define( 'PVDEMO_FILE', __FILE__ );
define( 'PVDEMO_DIR', plugin_dir_path( __FILE__ ) );
define( 'PVDEMO_URL', plugin_dir_url( __FILE__ ) );

/** The site this demo is built for. Used for canonical and OG URLs. */
define( 'PVDEMO_HOST', 'pixelvault.rayetun.com' );

/** Where the free plugin lives. */
define( 'PVDEMO_WPORG', 'https://wordpress.org/plugins/pixelvault/' );

/**
 * The WordPress Playground sandbox.
 *
 * The blueprint is the one WordPress.org already serves for the plugin's own
 * Live Preview button, so there is one definition of the preview and not two.
 * It boots a throwaway WordPress, installs the published free plugin, seeds a
 * coloured folder tree and lands on the Media Library — the half of PixelVault
 * this demo site cannot show, because it is admin, not front end.
 *
 * It must be the wp-json route, not the raw asset at ps.w.org. Both serve the
 * same file, but only this one sends an Access-Control-Allow-Origin header for
 * playground.wordpress.net; fetched from the asset host, Playground fails with
 * "Blueprint could not be downloaded".
 */
define( 'PVDEMO_PLAYGROUND', 'https://playground.wordpress.net/?blueprint-url=https://wordpress.org/plugins/wp-json/plugins/v1/plugin/pixelvault/blueprint.json' );

/**
 * Freemius checkout. Tier is selected with ?licenses=N.
 *
 * Prices live in pvdemo_plans() and NOWHERE else — never repeat a price in
 * page copy. A price change is then a one-line edit here.
 */
define( 'PVDEMO_FS_CHECKOUT', 'https://checkout.freemius.com/plugin/39343/' );

require_once PVDEMO_DIR . 'inc/guard.php';
require_once PVDEMO_DIR . 'inc/plans.php';
require_once PVDEMO_DIR . 'inc/blocks.php';
require_once PVDEMO_DIR . 'inc/chrome.php';
require_once PVDEMO_DIR . 'inc/media.php';
require_once PVDEMO_DIR . 'inc/manifest.php';
require_once PVDEMO_DIR . 'inc/pro-data.php';
require_once PVDEMO_DIR . 'inc/build.php';
require_once PVDEMO_DIR . 'inc/pages.php';
require_once PVDEMO_DIR . 'inc/search-fragment.php';
require_once PVDEMO_DIR . 'inc/docs.php';
require_once PVDEMO_DIR . 'inc/articles.php';
require_once PVDEMO_DIR . 'inc/admin.php';

/**
 * Is the free plugin we are demoing actually here?
 *
 * Everything the demo builds depends on it, so the admin screen says so
 * plainly rather than letting a rebuild fail halfway.
 */
function pvdemo_plugin_ready(): bool {
	return class_exists( 'RayetunMediaNest_Folder_Service' )
		&& class_exists( 'RayetunMediaNest_Taxonomy' );
}

/** Is PixelVault Pro active and licensed? The Pro pages need it. */
function pvdemo_pro_ready(): bool {
	return defined( 'PIXELVAULT_PRO_VERSION' ) || class_exists( 'PixelVault_Pro' );
}

/**
 * A checkout link for a tier.
 *
 * @param int $licenses Site count: 1, 5 or 20.
 */
function pvdemo_checkout_url( int $licenses = 1 ): string {
	return add_query_arg( 'licenses', max( 1, $licenses ), PVDEMO_FS_CHECKOUT );
}

register_activation_hook( __FILE__, 'pvdemo_activate' );
register_deactivation_hook( __FILE__, 'pvdemo_deactivate' );

function pvdemo_activate() {
	if ( ! wp_next_scheduled( 'pvdemo_nightly_reset' ) ) {
		// 03:10 site time, i.e. the quietest hour for a demo nobody is reading.
		wp_schedule_event( strtotime( 'tomorrow 03:10' ), 'daily', 'pvdemo_nightly_reset' );
	}
}

function pvdemo_deactivate() {
	wp_clear_scheduled_hook( 'pvdemo_nightly_reset' );
}
