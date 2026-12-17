<?php
/**
 * A fragment endpoint for the metadata-search block.
 *
 * The block is server-rendered on a plain GET, which is right: it works with
 * JavaScript off and every result set is a linkable URL. The demo keeps that,
 * and layers a fetch on top so searching does not reload /pro/ and lose your
 * place on a very long page.
 *
 * Fetching /pro/ itself would work, but that page renders nine live blocks —
 * several seconds for a search. This renders the one block and nothing else.
 *
 * Public, read-only, GET: no nonce, exactly like the block's own form.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

const PVDEMO_SEARCH_FRAGMENT = 'pvdemo_search';

/**
 * The attributes the search block is given.
 *
 * One definition, used by the page and by the fragment — if they drift, the
 * fragment quietly returns a differently-shaped result set.
 *
 * @return array<string, mixed>
 */
function pvdemo_search_attrs(): array {
	return array(
		'columns'     => 4,
		'placeholder' => 'Try "Dekker", "espresso" or a licence…',
	);
}

add_action( 'template_redirect', 'pvdemo_search_fragment', 0 );
function pvdemo_search_fragment() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public read-only GET.
	if ( empty( $_GET[ PVDEMO_SEARCH_FRAGMENT ] ) ) {
		return;
	}

	nocache_headers();
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );

	echo do_blocks( pvdemo_pro_block( 'metadata-search', pvdemo_search_attrs() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block render output.
	exit;
}
