<?php
/**
 * The seed: folders, files and photos.
 *
 * Everything the demo shows belongs to one invented company — Harborline
 * Coffee Roasters — so the folder tree reads like a real brand's asset
 * library rather than a bag of sample files. Nothing here refers to a real
 * organisation, and every address generated is @example.com.
 *
 * Sideloading is cached by key: a file already in uploads/pixelvault-demo/
 * is reused, so a rebuild is fast and does not re-download anything. Change
 * a file's content and its key changes with it, which forces a re-import.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

/** Where cached source files live, under wp-content/uploads. */
const PVDEMO_CACHE_DIR = 'pixelvault-demo';

/** The invented company every sample belongs to. */
const PVDEMO_BRAND = 'Harborline Coffee Roasters';

// -----------------------------------------------------------------------------
// The folder tree
// -----------------------------------------------------------------------------

/**
 * Folders, in creation order. A child names its parent by key.
 *
 * Colours come from the site palette so the rail, the block and the Media
 * Library sidebar all agree.
 *
 * @return array<string, array<string, mixed>>
 */
function pvdemo_folder_map(): array {
	return array(
		// Every folder here holds files directly, not only subfolders. A block
		// pointed at a folder whose files all live one level down renders
		// "this folder is empty", which is a poor first impression.
		'brand'     => array( 'name' => 'Brand assets',  'parent' => '',        'color' => '#4f46e5' ),
		'logos'     => array( 'name' => 'Logos',         'parent' => 'brand',   'color' => '#6366f1' ),
		'colour'    => array( 'name' => 'Colour & type', 'parent' => 'brand',   'color' => '#8b5cf6' ),
		'visuals'   => array( 'name' => 'Brand visuals', 'parent' => 'brand',   'color' => '#22d3ee' ),

		'press'     => array( 'name' => 'Press kit',     'parent' => '',        'color' => '#f59e0b' ),

		'product'   => array( 'name' => 'Product',       'parent' => '',        'color' => '#10b981' ),
		'packaging' => array( 'name' => 'Packaging',     'parent' => 'product', 'color' => '#059669' ),
	);
}

/**
 * Create every folder, idempotently, and return key => term_id.
 *
 * ensure_folder() is already idempotent, and update_meta() needs an editing
 * capability — so this must run as an administrator. build.php sets that up.
 *
 * @return array<string, int>
 */
function pvdemo_seed_folders(): array {
	$ids = array();

	foreach ( pvdemo_folder_map() as $key => $folder ) {
		$parent_id = '' === $folder['parent'] ? 0 : ( $ids[ $folder['parent'] ] ?? 0 );

		$term_id = RayetunMediaNest_Folder_Service::ensure_folder( $folder['name'], $parent_id, 'attachment' );
		if ( is_wp_error( $term_id ) ) {
			pvdemo_log( sprintf( 'folder "%s" failed: %s', $folder['name'], $term_id->get_error_message() ) );
			continue;
		}

		$ids[ $key ] = (int) $term_id;

		if ( ! empty( $folder['color'] ) ) {
			RayetunMediaNest_Folder_Service::update_meta( (int) $term_id, array( 'color' => $folder['color'] ) );
		}
	}

	return $ids;
}

// -----------------------------------------------------------------------------
// Sideloading
// -----------------------------------------------------------------------------

/** Absolute path of the cache directory, created on demand. */
function pvdemo_cache_path(): string {
	$uploads = wp_get_upload_dir();
	$dir     = trailingslashit( $uploads['basedir'] ) . PVDEMO_CACHE_DIR;

	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}

	return trailingslashit( $dir );
}

/**
 * Has this key already been imported? Returns the attachment id, or 0.
 *
 * The key is stored on the attachment, so a rebuild reuses the existing
 * attachment instead of making a duplicate every night.
 */
function pvdemo_find_by_key( string $key ): int {
	$found = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_pvdemo_key',
		'meta_value'     => $key,
		'no_found_rows'  => true,
	) );

	return empty( $found ) ? 0 : (int) $found[0];
}

/**
 * Import one file into the Media Library and file it in a folder.
 *
 * @param string $path     Absolute path of the source file.
 * @param string $key      Stable identity. Include a content hash so an edited
 *                         source file re-imports rather than going stale.
 * @param string $title    Attachment title.
 * @param string $alt      Alt text. Required for images.
 * @param int    $folder   Folder term id.
 * @return int Attachment id, or 0 on failure.
 */
function pvdemo_sideload( string $path, string $key, string $title, string $alt, int $folder ): int {
	$existing = pvdemo_find_by_key( $key );
	if ( $existing > 0 ) {
		if ( $folder > 0 ) {
			RayetunMediaNest_Folder_Service::assign_attachment( $existing, array( $folder ) );
		}
		return $existing;
	}

	if ( ! file_exists( $path ) ) {
		pvdemo_log( "missing source file: {$path}" );
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	// Copy into a temp name so media_handle_sideload does not move our cached
	// original out from under the next rebuild.
	$tmp = wp_tempnam( basename( $path ) );
	if ( ! $tmp || ! copy( $path, $tmp ) ) {
		pvdemo_log( "could not stage {$path}" );
		return 0;
	}

	$file = array(
		'name'     => basename( $path ),
		'tmp_name' => $tmp,
	);

	$attachment_id = media_handle_sideload( $file, 0, $title );

	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $tmp );
		pvdemo_log( sprintf( 'sideload "%s" failed: %s', basename( $path ), $attachment_id->get_error_message() ) );
		return 0;
	}

	$attachment_id = (int) $attachment_id;

	update_post_meta( $attachment_id, '_pvdemo_key', $key );

	if ( '' !== $alt ) {
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
	}

	if ( $folder > 0 ) {
		RayetunMediaNest_Folder_Service::assign_attachment( $attachment_id, array( $folder ) );
	}

	return $attachment_id;
}

/**
 * Fetch a remote file into the cache once, then return its local path.
 *
 * Downloads are the slow part of a rebuild, so they happen exactly once per
 * key and survive nightly resets.
 */
function pvdemo_fetch( string $url, string $key, string $ext = 'jpg' ): string {
	$path = pvdemo_cache_path() . $key . '.' . ltrim( $ext, '.' );

	if ( file_exists( $path ) && filesize( $path ) > 0 ) {
		return $path;
	}

	$response = wp_remote_get( $url, array( 'timeout' => 45 ) );

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		pvdemo_log( "download failed: {$url}" );
		return '';
	}

	$body = wp_remote_retrieve_body( $response );
	if ( '' === $body ) {
		return '';
	}

	// Trust nothing we fetched: confirm an image really is one before it
	// becomes an attachment.
	file_put_contents( $path, $body ); // phpcs:ignore WordPress.WP.AlternativeFunctions

	if ( in_array( strtolower( $ext ), array( 'jpg', 'jpeg', 'png', 'webp', 'gif' ), true ) && ! wp_getimagesize( $path ) ) {
		@unlink( $path );
		pvdemo_log( "not a valid image: {$url}" );
		return '';
	}

	return $path;
}

// -----------------------------------------------------------------------------
// Logging
// -----------------------------------------------------------------------------

/** Append a line to the build log shown on the admin screen. */
function pvdemo_log( string $line ) {
	$log = get_option( 'pvdemo_build_log', array() );
	if ( ! is_array( $log ) ) {
		$log = array();
	}

	$log[] = gmdate( 'H:i:s' ) . '  ' . $line;
	update_option( 'pvdemo_build_log', array_slice( $log, -200 ), false );
}

/**
 * How many images sit in a folder, counting its descendants.
 *
 * The rail used to carry hardcoded counts, which went stale the moment the
 * manifest changed. Ask the database instead.
 */
function pvdemo_image_count( string $folder_key ): int {
	static $cache = array();

	if ( isset( $cache[ $folder_key ] ) ) {
		return $cache[ $folder_key ];
	}

	$term_id = pvdemo_folder_id( $folder_key );
	if ( 0 === $term_id ) {
		return 0;
	}

	$ids = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'post_mime_type' => 'image',
		'posts_per_page' => 200,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'tax_query'      => array( array(
			'taxonomy'         => RayetunMediaNest_Taxonomy::TAXONOMY,
			'field'            => 'term_id',
			'terms'            => $term_id,
			'include_children' => true,
		) ),
	) );

	$cache[ $folder_key ] = count( $ids );

	return $cache[ $folder_key ];
}

/** Resolve a folder key to its term id, without rebuilding. */
function pvdemo_folder_id( string $key ): int {
	$map = pvdemo_folder_map();
	if ( ! isset( $map[ $key ] ) ) {
		return 0;
	}

	$parent_id = '' === $map[ $key ]['parent'] ? 0 : pvdemo_folder_id( $map[ $key ]['parent'] );

	return (int) RayetunMediaNest_Folder_Service::find_folder( $map[ $key ]['name'], $parent_id, 'attachment' );
}

/**
 * Resolve a manifest file to its attachment id.
 *
 * The seed key hashes the file's bytes, so it changes whenever the asset is
 * re-exported. Pages need a stable way to point a block at "the primary logo"
 * without caring about that, so look the attachment up by its manifest path.
 *
 * @param string $file Manifest-relative path, e.g. 'brand/hl-logo-primary.png'.
 */
function pvdemo_attachment_id( string $file ): int {
	$path = PVDEMO_DIR . 'assets/' . $file;

	if ( ! file_exists( $path ) ) {
		return 0;
	}

	return pvdemo_find_by_key( 'f-' . md5( $file . '|' . md5_file( $path ) ) );
}
