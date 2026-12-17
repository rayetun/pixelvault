<?php
/**
 * What goes where.
 *
 * Every sample file shipped in assets/, the folder it belongs in, and the
 * alt text it carries. Images without alt text would make the demo fail the
 * accessibility bar the plugin itself asks users to meet, so alt is required
 * on every image here and the build warns if one is blank.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

/**
 * The shipped sample files.
 *
 * 'file'   path under assets/
 * 'folder' key from pvdemo_folder_map()
 * 'title'  attachment title, shown as the file name in the Document Library
 * 'alt'    required for images, '' for documents
 *
 * @return array<int, array<string, string>>
 */
function pvdemo_file_manifest(): array {
	return array(

		// ── Brand assets › Logos ────────────────────────────────────────────
		array(
			'file'   => 'brand/hl-logo-primary.png',
			'folder' => 'logos',
			'title'  => 'Harborline logo — primary',
			'alt'    => 'The Harborline wordmark in dark green on a cream background, above the words Coffee Roasters.',
		),
		array(
			'file'   => 'brand/hl-logo-reverse.png',
			'folder' => 'logos',
			'title'  => 'Harborline logo — reversed',
			'alt'    => 'The Harborline wordmark in cream on a deep harbour-green background.',
		),
		array(
			'file'   => 'files/harborline-logo-pack.zip',
			'folder' => 'brand',
			'title'  => 'Harborline logo pack',
			'alt'    => '',
		),

		// ── Brand assets › Colour & type ────────────────────────────────────
		array(
			'file'   => 'brand/hl-palette.png',
			'folder' => 'colour',
			'title'  => 'Colour palette',
			'alt'    => 'Four brand colour swatches labelled Harbour, Teal, Sand and Burnt orange, each with its hex value.',
		),
		array(
			'file'   => 'brand/hl-typography.png',
			'folder' => 'colour',
			'title'  => 'Type specimen',
			'alt'    => 'A type specimen sheet showing the display serif at large size with sample display and body settings.',
		),

		// ── Brand assets › Brand visuals ────────────────────────────────────
		array(
			'file'   => 'brand/hl-poster.png',
			'folder' => 'visuals',
			'title'  => 'Poster — Seed to cup',
			'alt'    => 'A teal poster reading “Seed to cup, and every step in between” with the Harborline name above it.',
		),
		array(
			'file'   => 'brand/hl-pattern.png',
			'folder' => 'visuals',
			'title'  => 'Pattern tile',
			'alt'    => 'A checkerboard pattern of the Harborline cup mark alternating teal and burnt orange.',
		),
		array(
			'file'   => 'brand/hl-stationery.png',
			'folder' => 'visuals',
			'title'  => 'Business cards',
			'alt'    => 'Two overlapping business cards, one dark green with the cup mark and one cream with contact details.',
		),

		// ── Product › Packaging ─────────────────────────────────────────────
		array(
			'file'   => 'brand/hl-packaging-filter.png',
			'folder' => 'packaging',
			'title'  => 'Harbour Filter — 250g bag',
			'alt'    => 'A dark green coffee bag with a cream label reading Harbour Filter, Ethiopia, 250g.',
		),
		array(
			'file'   => 'brand/hl-packaging-espresso.png',
			'folder' => 'packaging',
			'title'  => 'Pier Espresso — 1kg bag',
			'alt'    => 'A burnt orange coffee bag with a cream label reading Pier Espresso, Brazil, 1kg.',
		),

		// ── Product › Spec sheets ───────────────────────────────────────────
		array(
			'file'   => 'files/doc-spec-harbour-filter.pdf',
			'folder' => 'product',
			'title'  => 'Harbour Filter — specification',
			'alt'    => '',
		),
		array(
			'file'   => 'files/wholesale-price-list.csv',
			'folder' => 'product',
			'title'  => 'Wholesale price list',
			'alt'    => '',
		),

		// ── Press kit › Releases ────────────────────────────────────────────
		array(
			'file'   => 'files/doc-press-release.pdf',
			'folder' => 'press',
			'title'  => 'Press release — second roastery',
			'alt'    => '',
		),

		// ── Guidelines ──────────────────────────────────────────────────────
		array(
			'file'   => 'files/doc-brand-guidelines.pdf',
			'folder' => 'brand',
			'title'  => 'Brand guidelines 4.2',
			'alt'    => '',
		),
		array(
			'file'   => 'files/asset-usage-terms.txt',
			'folder' => 'brand',
			'title'  => 'Asset usage terms',
			'alt'    => '',
		),
	);
}

/**
 * Article hero images, by post slug.
 *
 * @return array<string, array<string, string>>
 */
function pvdemo_article_images(): array {
	return array(
		'organise-10000-media-files' => array(
			'file' => 'articles/organise-10000.jpg',
			'alt'  => 'A media library panel listing colour-coded folders with file counts beside each one.',
		),
		'publish-a-client-press-kit' => array(
			'file' => 'articles/press-kit.jpg',
			'alt'  => 'A browser window showing a press kit folder with a ZIP, two PDFs, a spreadsheet and an image.',
		),
		'moving-folders-from-another-plugin' => array(
			'file' => 'articles/migrate.jpg',
			'alt'  => 'An import screen listing four folders found in another plugin, ready to import with nothing moved yet.',
		),
		'content-folders-for-posts-and-pages' => array(
			'file' => 'articles/content-folders.jpg',
			'alt'  => 'A posts screen with a folder tree down the side grouping posts into Editorial, Guides and Archive.',
		),
	);
}
