<?php
/**
 * Seed the data PixelVault Pro's blocks need in order to show anything.
 *
 * Several Pro blocks are shells around real data: the credit badge reads the
 * metadata store, metadata search queries it, the client portal reads a share
 * link, and the QR block needs a URL to encode. With none of that seeded the
 * blocks render their "nothing configured" hint, which on a feature-tour site
 * reads as a broken page.
 *
 * Everything written here is fictional Harborline sample data.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

const PVDEMO_SHARE_OPT = 'pvdemo_share_token';

/**
 * Credit and rights metadata, keyed by manifest file key.
 *
 * These are the built-in Pro field keys. 'license' is a select, so its value
 * must be one of the schema's option keys, not a label.
 *
 * @return array<string, array<string, string>>
 */
function pvdemo_meta_map(): array {
	$terms = 'Free to use in Harborline-approved contexts. Do not recolour the mark, stretch the lockup, or place it on a background below 4.5:1 contrast. Questions: brand@example.com';

	return array(
		'hl-logo-primary.png' => array(
			'photographer' => 'Juno Dekker',
			'credit'       => 'Harborline Coffee Roasters',
			'campaign'     => 'Brand refresh 2026',
			'usage_terms'  => $terms,
			'notes'        => 'Primary lockup. Use this one unless the background is darker than the mark.',
		),
		'hl-logo-reverse.png' => array(
			'photographer' => 'Juno Dekker',
			'credit'       => 'Harborline Coffee Roasters',
			'campaign'     => 'Brand refresh 2026',
			'usage_terms'  => $terms,
			'notes'        => 'Reverse lockup, for dark backgrounds only.',
		),
		'hl-palette.png' => array(
			'photographer' => 'Juno Dekker',
			'credit'       => 'Harborline Coffee Roasters',
			'campaign'     => 'Brand refresh 2026',
			'usage_terms'  => $terms,
		),
		'hl-typography.png' => array(
			'photographer' => 'Juno Dekker',
			'credit'       => 'Harborline Coffee Roasters',
			'campaign'     => 'Brand refresh 2026',
			'usage_terms'  => $terms,
		),
		'hl-poster.png' => array(
			'photographer' => 'Mira Oyelaran',
			'credit'       => 'Mira Oyelaran for Harborline',
			'campaign'     => 'Harbour Filter launch',
			'usage_terms'  => 'Cleared for press and social use until 31 December 2027. Not cleared for paid advertising.',
		),
		'hl-pattern.png' => array(
			'photographer' => 'Mira Oyelaran',
			'credit'       => 'Mira Oyelaran for Harborline',
			'campaign'     => 'Harbour Filter launch',
			'usage_terms'  => 'Background use only. Do not place type directly on the pattern.',
		),
		'hl-stationery.png' => array(
			'photographer' => 'Juno Dekker',
			'credit'       => 'Harborline Coffee Roasters',
			'campaign'     => 'Brand refresh 2026',
			'usage_terms'  => $terms,
		),
		'hl-packaging-filter.png' => array(
			'photographer' => 'Sora Lindqvist',
			'credit'       => 'Sora Lindqvist / Harborline',
			'campaign'     => 'Harbour Filter launch',
			'usage_terms'  => 'Cleared for press, retail listings and social. Crop freely; do not recolour the pack.',
		),
		'hl-packaging-espresso.png' => array(
			'photographer' => 'Sora Lindqvist',
			'credit'       => 'Sora Lindqvist / Harborline',
			'campaign'     => 'Nightwatch Espresso',
			'usage_terms'  => 'Cleared for press, retail listings and social. Crop freely; do not recolour the pack.',
		),
	);
}

/** The licence option key the Pro schema actually stores, or '' if none fits. */
function pvdemo_license_key(): string {
	if ( ! class_exists( 'PixelVault_Pro_Metadata' ) ) {
		return '';
	}

	$def = PixelVault_Pro_Metadata::field_def( 'license' );
	if ( empty( $def['options'] ) || ! is_array( $def['options'] ) ) {
		return '';
	}

	// Prefer an "all rights reserved" style option — correct for a brand kit —
	// and otherwise take whatever the schema offers first.
	foreach ( array_keys( $def['options'] ) as $key ) {
		if ( false !== stripos( (string) $key, 'reserved' ) || false !== stripos( (string) $key, 'all-rights' ) ) {
			return (string) $key;
		}
	}

	return (string) array_key_first( $def['options'] );
}

/**
 * Write the sample metadata onto the seeded attachments.
 *
 * @param array<string, int> $media file key => attachment id.
 * @return int Number of attachments given metadata.
 */
function pvdemo_seed_metadata( array $media ): int {
	if ( ! class_exists( 'PixelVault_Pro_Metadata_DB' ) ) {
		return 0;
	}

	$license = pvdemo_license_key();
	$done    = 0;

	foreach ( pvdemo_meta_map() as $file => $fields ) {
		$id = 0;
		foreach ( $media as $path => $attachment_id ) {
			if ( basename( (string) $path ) === $file ) {
				$id = (int) $attachment_id;
				break;
			}
		}

		if ( ! $id ) {
			continue;
		}

		if ( '' !== $license ) {
			$fields['license'] = $license;
		}
		$fields['source_url'] = home_url( '/document-library/' );

		foreach ( $fields as $key => $value ) {
			PixelVault_Pro_Metadata_DB::set( $id, (string) $key, (string) $value );
		}
		++$done;
	}

	return $done;
}

/** Brand the client portal as Harborline rather than leaving it as the site name. */
function pvdemo_seed_portal() {
	if ( ! class_exists( 'PixelVault_Pro_Portal' ) ) {
		return;
	}

	update_option( 'pixelvault_pro_portal', array(
		'brand_name' => PVDEMO_BRAND,
		'logo_url'   => '',
		'accent'     => '#0f6f5c',
		'welcome'    => __( 'Welcome — this is the Harborline press area. Everything here is cleared for editorial use. Download what you need; the link stays live for 30 days.', 'pixelvault-demo' ),
	) );
}

/**
 * Make sure a live share link exists for the press kit, and return its URL.
 *
 * The client portal and the QR block are both meaningless without a real link,
 * so the demo creates one and reuses it. The token is kept in an option so a
 * rebuild does not pile up a new row every night.
 */
function pvdemo_share_url(): string {
	if ( ! class_exists( 'PixelVault_Pro_Share_DB' ) || ! class_exists( 'PixelVault_Pro_Portal' ) ) {
		return '';
	}

	$token = (string) get_option( PVDEMO_SHARE_OPT, '' );

	if ( '' !== $token ) {
		foreach ( (array) PixelVault_Pro_Share_DB::all() as $row ) {
			if ( isset( $row->token ) && (string) $row->token === $token ) {
				return PixelVault_Pro_Portal::portal_url( $token );
			}
		}
	}

	$folder = pvdemo_folder_id( 'press' );
	if ( ! $folder ) {
		return '';
	}

	$token = bin2hex( random_bytes( 24 ) );
	$id    = PixelVault_Pro_Share_DB::insert( array(
		'token'      => $token,
		'folder_id'  => $folder,
		// No expiry: a demo link that dies after 30 days is a dead demo.
		'expires_at' => null,
	) );

	if ( ! $id ) {
		return '';
	}

	update_option( PVDEMO_SHARE_OPT, $token );

	return PixelVault_Pro_Portal::portal_url( $token );
}

/**
 * Seed everything Pro needs. Called from the build.
 *
 * @param array<string, int> $media file key => attachment id.
 */
function pvdemo_seed_pro_data( array $media ) {
	if ( ! pvdemo_pro_ready() ) {
		pvdemo_log( 'Pro not active — skipped Pro sample data' );
		return;
	}

	$meta = pvdemo_seed_metadata( $media );
	pvdemo_seed_portal();
	$share = pvdemo_share_url();

	pvdemo_log( sprintf(
		'%d files given credit metadata, portal branded, share link %s',
		$meta,
		'' !== $share ? 'ready' : 'UNAVAILABLE'
	) );
}
