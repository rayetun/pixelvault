<?php
/**
 * The build: folders, files, then pages.
 *
 * Idempotent from end to end. Running it twice changes nothing the second
 * time, which is what makes the nightly reset safe and what lets "rebuild
 * pages only" skip the slow half.
 *
 * Pages are matched by slug and UPDATED, never duplicated — so a rebuild
 * keeps each page's id, and any link to it survives.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

/** Option holding slug => post_id for everything the build owns. */
const PVDEMO_INDEX = 'pvdemo_index';

/**
 * Run the whole build.
 *
 * @param array $args 'pages_only' => bool, 'reason' => string.
 */
function pvdemo_build_all( array $args = array() ) {
	$args = wp_parse_args( $args, array(
		'pages_only' => false,
		'reason'     => 'manual',
	) );

	if ( ! pvdemo_plugin_ready() ) {
		pvdemo_log( 'ABORT: PixelVault is not active.' );
		return false;
	}

	// Folder meta and attachment assignment both check capabilities, and cron
	// runs as nobody. Act as the site's first administrator for the build.
	$restore = get_current_user_id();
	$admin   = pvdemo_build_user();
	if ( $admin > 0 ) {
		wp_set_current_user( $admin );
	}

	// Photo and PDF imports are slow on a cold cache.
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	update_option( 'pvdemo_build_log', array(), false );
	pvdemo_log( sprintf( 'build start (%s)%s', $args['reason'], $args['pages_only'] ? ', pages only' : '' ) );

	$folders = pvdemo_seed_folders();
	pvdemo_log( sprintf( '%d folders ready', count( $folders ) ) );

	$media = array();
	if ( ! $args['pages_only'] ) {
		$media = pvdemo_seed_files( $folders );
		pvdemo_log( sprintf( '%d files in the library', count( $media ) ) );

		// Only after the files have been re-filed: a folder that just lost its
		// last file must look empty here, or it survives a rebuild it should
		// not have.
		pvdemo_prune_folders( $folders );

		// Pro's blocks are shells around real data — seed it or they render
		// their "nothing configured" hint on a page meant to show them working.
		pvdemo_seed_pro_data( $media );
	}

	pvdemo_build_pages( $folders );
	pvdemo_build_articles();

	pvdemo_configure_site();

	update_option( 'pvdemo_last_build', time(), false );
	pvdemo_log( 'build done' );

	wp_set_current_user( $restore );

	return true;
}

/** The administrator the build acts as. */
function pvdemo_build_user(): int {
	$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID' ) );
	return empty( $admins ) ? 0 : (int) $admins[0];
}

// -----------------------------------------------------------------------------
// Files
// -----------------------------------------------------------------------------

/**
 * Import every shipped sample file into its folder.
 *
 * The key carries an md5 of the file, so replacing a PDF or a PNG in assets/
 * makes the next rebuild re-import it instead of serving the stale one.
 *
 * @param array<string,int> $folders key => term_id
 * @return array<string,int> file path => attachment id
 */
function pvdemo_seed_files( array $folders ): array {
	$out = array();

	foreach ( pvdemo_file_manifest() as $item ) {
		$path = PVDEMO_DIR . 'assets/' . $item['file'];

		if ( ! file_exists( $path ) ) {
			pvdemo_log( 'missing asset: ' . $item['file'] );
			continue;
		}

		$is_image = (bool) preg_match( '/\.(png|jpe?g|gif|webp)$/i', $item['file'] );
		if ( $is_image && '' === trim( $item['alt'] ) ) {
			pvdemo_log( 'WARNING: no alt text for ' . $item['file'] );
		}

		$folder_id = $folders[ $item['folder'] ] ?? 0;
		if ( 0 === $folder_id ) {
			pvdemo_log( sprintf( 'unknown folder "%s" for %s', $item['folder'], $item['file'] ) );
			continue;
		}

		$key = 'f-' . md5( $item['file'] . '|' . md5_file( $path ) );

		$id = pvdemo_sideload( $path, $key, $item['title'], $item['alt'], $folder_id );
		if ( $id > 0 ) {
			$out[ $item['file'] ] = $id;
		}
	}

	return $out;
}

// -----------------------------------------------------------------------------
// Pages
// -----------------------------------------------------------------------------

/**
 * Create or update one page.
 *
 * Matching is by slug, so the page keeps its id across rebuilds and any
 * bookmark or internal link stays valid.
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Serialised blocks.
 * @param array  $args    'parent' => slug, 'type' => post|page, 'excerpt', 'date'.
 * @return int Post id, or 0.
 */
function pvdemo_upsert( string $slug, string $title, string $content, array $args = array() ): int {
	$args = wp_parse_args( $args, array(
		'parent'  => '',
		'type'    => 'page',
		'excerpt' => '',
		'date'    => '',
		'thumb'   => 0,
	) );

	$index   = get_option( PVDEMO_INDEX, array() );
	$post_id = isset( $index[ $slug ] ) ? (int) $index[ $slug ] : 0;

	// The index can go stale if a page is deleted by hand in wp-admin.
	if ( $post_id > 0 && ! get_post( $post_id ) ) {
		$post_id = 0;
	}
	if ( 0 === $post_id ) {
		$existing = get_page_by_path( $slug, OBJECT, $args['type'] );
		$post_id  = $existing ? (int) $existing->ID : 0;
	}

	$parent_id = 0;
	if ( '' !== $args['parent'] ) {
		$parent_id = isset( $index[ $args['parent'] ] ) ? (int) $index[ $args['parent'] ] : 0;
	}

	$data = array(
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => $content,
		'post_excerpt' => $args['excerpt'],
		'post_status'  => 'publish',
		'post_type'    => $args['type'],
		'post_parent'  => $parent_id,
		'post_author'  => pvdemo_build_user(),
	);

	if ( '' !== $args['date'] ) {
		$data['post_date']     = $args['date'];
		$data['post_date_gmt'] = get_gmt_from_date( $args['date'] );
	}

	if ( $post_id > 0 ) {
		$data['ID'] = $post_id;
		$result     = wp_update_post( wp_slash( $data ), true );
	} else {
		$result = wp_insert_post( wp_slash( $data ), true );
	}

	if ( is_wp_error( $result ) ) {
		pvdemo_log( sprintf( 'page "%s" failed: %s', $slug, $result->get_error_message() ) );
		return 0;
	}

	$post_id = (int) $result;

	if ( $args['thumb'] > 0 ) {
		set_post_thumbnail( $post_id, $args['thumb'] );
	}

	$index[ $slug ] = $post_id;
	update_option( PVDEMO_INDEX, $index, false );

	return $post_id;
}

/** A permalink for a page the build owns. */
function pvdemo_link( string $slug ): string {
	$index = get_option( PVDEMO_INDEX, array() );
	$id    = isset( $index[ $slug ] ) ? (int) $index[ $slug ] : 0;

	return $id > 0 ? (string) get_permalink( $id ) : home_url( '/' . $slug . '/' );
}

// -----------------------------------------------------------------------------
// Site settings
// -----------------------------------------------------------------------------

/**
 * Point the site at the pages we built.
 *
 * A bare WordPress shows the blog on the front page and keeps "Just another
 * WordPress site" as its tagline; both would undercut the demo.
 */
function pvdemo_configure_site() {
	$index = get_option( PVDEMO_INDEX, array() );

	update_option( 'blogname', 'PixelVault' );
	update_option( 'blogdescription', 'Folders for your WordPress media library' );

	if ( ! empty( $index['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $index['home'] );
	}
	if ( ! empty( $index['blog'] ) ) {
		update_option( 'page_for_posts', (int) $index['blog'] );
	}

	// Postname permalinks, not just "not plain".
	//
	// The articles are evergreen how-tos and the demo links between them by
	// slug; a date-based structure buries the topic in the URL and makes every
	// internal link take a redirect hop. This is the demo's own site, so it is
	// ours to set.
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		// Must go through $wp_rewrite, not update_option. The option alone
		// leaves $wp_rewrite->permalink_structure holding the old value, so
		// the flush that follows regenerates the OLD rules and every post
		// 404s. set_permalink_structure() updates both, then flush hard so
		// the rules are actually rewritten.
		global $wp_rewrite;

		if ( $wp_rewrite instanceof WP_Rewrite ) {
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			$wp_rewrite->flush_rules( true );
			pvdemo_log( 'permalinks set to /%postname%/' );
		}
	}

	update_option( 'default_ping_status', 'closed' );
	update_option( 'default_comment_status', 'closed' );
}

/**
 * Clear the stock content a fresh WordPress ships with.
 *
 * "Hello world!" and the sample page would otherwise sit in the article list
 * next to the real ones.
 *
 * Trashed, not destroyed. The trash does the job — the posts leave the front
 * end immediately — and leaves a way back if this runs on the wrong site.
 */
function pvdemo_remove_stock_content() {
	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
		$post = get_page_by_path( $slug, OBJECT, $type );

		if ( ! $post || 'trash' === $post->post_status ) {
			continue;
		}

		if ( wp_trash_post( $post->ID ) ) {
			pvdemo_log( "trashed stock {$type}: {$slug}" );
		} else {
			pvdemo_log( "could not trash stock {$type}: {$slug}" );
		}
	}
}

/**
 * Remove folders that have dropped out of the manifest.
 *
 * ensure_folder() only ever creates, so a folder renamed or retired in
 * pvdemo_folder_map() would otherwise linger forever as an empty entry in
 * the tree — which is exactly the kind of thing a demo must not show.
 *
 * Only ever deletes a folder that is BOTH absent from the map AND holds no
 * attachments, so a folder someone added by hand with files in it survives.
 *
 * @param array<string,int> $keep key => term_id of folders the map defines.
 */
function pvdemo_prune_folders( array $keep ) {
	$wanted = array_map( 'intval', array_values( $keep ) );

	$terms = get_terms( array(
		'taxonomy'   => RayetunMediaNest_Taxonomy::TAXONOMY,
		'hide_empty' => false,
	) );

	if ( is_wp_error( $terms ) ) {
		return;
	}

	foreach ( $terms as $term ) {
		if ( in_array( (int) $term->term_id, $wanted, true ) ) {
			continue;
		}

		$in_folder = get_objects_in_term( (int) $term->term_id, RayetunMediaNest_Taxonomy::TAXONOMY );
		if ( is_wp_error( $in_folder ) || ! empty( $in_folder ) ) {
			pvdemo_log( sprintf( 'kept unmapped folder "%s" — it still holds files', $term->name ) );
			continue;
		}

		$result = RayetunMediaNest_Folder_Service::delete( (int) $term->term_id );
		if ( is_wp_error( $result ) ) {
			pvdemo_log( sprintf( 'could not remove "%s": %s', $term->name, $result->get_error_message() ) );
			continue;
		}

		pvdemo_log( sprintf( 'removed retired folder "%s"', $term->name ) );
	}
}
