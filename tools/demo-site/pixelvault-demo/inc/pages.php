<?php
/**
 * The pages.
 *
 * Design chrome is core/html carrying .pvd- markup; anything that demonstrates
 * the plugin is a real block. That split matters: the blocks on these pages are
 * the product running, not pictures of it.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

// -----------------------------------------------------------------------------
// Small builders for the site's own chrome
// -----------------------------------------------------------------------------

/** A section opener: breadcrumb, heading, standfirst. */
function pvdemo_sec_head( string $crumb, string $heading, string $lede = '' ): string {
	$out = '<p class="pvd-crumb"><span>workspace</span> <span>/</span> <b>' . esc_html( $crumb ) . '</b></p>'
		. '<h2 class="pvd-h2">' . wp_kses_post( $heading ) . '</h2>';

	if ( '' !== $lede ) {
		$out .= '<p class="pvd-lede">' . wp_kses_post( $lede ) . '</p>';
	}

	return $out;
}

/** The "try it" hint above a live block. One flex child, so spacing stays sane. */
function pvdemo_try( string $text ): string {
	return '<p class="pvd-try"><svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">'
		. '<path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 12H9v-2h2v2zm0-3H9V6h2v5z"/></svg>'
		. '<span>' . wp_kses_post( $text ) . '</span></p>';
}

/**
 * Window chrome. $tag is the little label at the right of the bar.
 *
 * The body is padded by default, because most blocks draw right up to their own
 * edge and looked wedged into the frame. Pass $flush for a block that frames
 * itself — the Document Library does, and padding it twice reads as a mistake.
 */
function pvdemo_win_open( string $path, string $tag = '', bool $pro = false, bool $flush = false ): string {
	$out = '<div class="pvd-win"><div class="pvd-win__bar">'
		. '<span class="pvd-win__dots" aria-hidden="true"><i></i><i></i><i></i></span>'
		. '<span class="pvd-win__path">' . esc_html( $path ) . '</span>';

	if ( '' !== $tag ) {
		$out .= '<span class="pvd-win__tag' . ( $pro ? ' pvd-win__tag--pro' : '' ) . '">' . esc_html( $tag ) . '</span>';
	}

	return $out . '</div><div class="pvd-win__body' . ( $flush ? ' pvd-win__body--flush' : '' ) . '">';
}

function pvdemo_win_close(): string {
	return '</div></div>';
}

/** One feature card. */
function pvdemo_card( string $icon, string $title, string $body, bool $pro = false ): string {
	return '<div class="pvd-card' . ( $pro ? ' pvd-card--pro' : '' ) . '">'
		. ( $pro ? '<span class="pvd-pro-tag">Pro</span>' : '' )
		. '<span class="pvd-card__ico">' . $icon . '</span>'
		. '<h3 class="pvd-h3">' . esc_html( $title ) . '</h3>'
		. '<p>' . wp_kses_post( $body ) . '</p></div>';
}

/** Inline SVGs used by the cards. Static markup, safe to echo. */
function pvdemo_icon( string $key ): string {
	$icons = array(
		'folder'  => '<path d="M2 5a2 2 0 012-2h4l2 2h6a2 2 0 012 2v7a2 2 0 01-2 2H4a2 2 0 01-2-2V5z"/>',
		'search'  => '<path d="M9 3a6 6 0 104.2 10.2l3.3 3.3a1 1 0 001.4-1.4l-3.3-3.3A6 6 0 009 3zm0 2a4 4 0 110 8 4 4 0 010-8z"/>',
		'import'  => '<path d="M10 2a1 1 0 011 1v7.6l2.3-2.3a1 1 0 011.4 1.4l-4 4a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L9 10.6V3a1 1 0 011-1zM3 15h14v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"/>',
		'lock'    => '<path d="M6 8V6a4 4 0 118 0v2h1v8H5V8h1zm2 0h4V6a2 2 0 10-4 0v2z"/>',
		'cart'    => '<path d="M3 4h2l2 9h8l2-6H6"/><circle cx="8" cy="17" r="1.4"/><circle cx="15" cy="17" r="1.4"/>',
		'tag'     => '<path d="M3 3h7l7 7-7 7-7-7V3zm3 2.5a1.5 1.5 0 100 3 1.5 1.5 0 000-3z"/>',
		'chart'   => '<path d="M3 16h2V8H3v8zm6 0h2V4H9v12zm6 0h2v-6h-2v6z"/>',
		'grid'    => '<path d="M3 3h6v6H3V3zm8 0h6v6h-6V3zM3 11h6v6H3v-6zm8 0h6v6h-6v-6z"/>',
		'doc'     => '<path d="M5 2h7l3 3v13H5V2zm7 0v3h3"/>',
		'people'  => '<path d="M7 9a3 3 0 100-6 3 3 0 000 6zm7 1a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM2 17a5 5 0 0110 0H2zm11 0a4 4 0 015-3.9V17h-5z"/>',
	);

	$path = $icons[ $key ] ?? $icons['folder'];

	return '<svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">' . $path . '</svg>';
}

/** A section wrapper. */
function pvdemo_section( string $inner, string $id = '', string $mod = '' ): string {
	return pvdemo_html(
		'<section class="pvd-sec' . ( '' !== $mod ? ' pvd-sec--' . $mod : '' ) . '"'
		. ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' )
		. '><div class="pvd-sec__in">' . $inner . '</div></section>'
	);
}

// -----------------------------------------------------------------------------
// Pricing
// -----------------------------------------------------------------------------

/**
 * The plan table.
 *
 * Prices come from pvdemo_plans(); nothing here hard-codes a figure.
 */
function pvdemo_pricing_markup(): string {
	$free = pvdemo_free_plan();

	$out = '<div class="pvd-plans"><div class="pvd-plan">'
		. '<p class="pvd-plan__name">' . esc_html( $free['name'] ) . '</p>'
		. '<p class="pvd-plan__price">' . esc_html( $free['price'] ) . '</p>'
		. '<p class="pvd-plan__blurb">' . esc_html( $free['blurb'] ) . '</p>'
		. '<a class="pvd-btn pvd-btn--ghost" href="' . esc_url( $free['url'] ) . '">'
		. esc_html__( 'Get it on WordPress.org', 'pixelvault-demo' ) . '</a></div>';

	foreach ( pvdemo_plans() as $plan ) {
		$out .= '<div class="pvd-plan' . ( $plan['best'] ? ' pvd-plan--best' : '' ) . '">'
			. '<p class="pvd-plan__name">' . esc_html( $plan['name'] ) . '</p>'
			. '<p class="pvd-plan__price">' . esc_html( $plan['price'] )
			. '<span>/' . esc_html( $plan['period'] ) . '</span></p>'
			. '<p class="pvd-plan__blurb">' . esc_html( $plan['blurb'] ) . '</p>'
			. '<a class="pvd-btn pvd-btn--primary" href="' . esc_url( pvdemo_checkout_url( $plan['licenses'] ) ) . '"'
			. ' rel="noopener">' . esc_html__( 'Choose this tier', 'pixelvault-demo' ) . '</a></div>';
	}

	$out .= '</div><ul class="pvd-plan-notes">';
	foreach ( pvdemo_plan_notes() as $note ) {
		$out .= '<li>' . esc_html( $note ) . '</li>';
	}

	return $out . '</ul>';
}

// -----------------------------------------------------------------------------
// The build
// -----------------------------------------------------------------------------

/**
 * Create every page.
 *
 * @param array<string,int> $folders key => term_id
 */
function pvdemo_build_pages( array $folders ) {
	pvdemo_page_home( $folders );
	pvdemo_page_doclib( $folders );
	pvdemo_page_gallery( $folders );
	pvdemo_page_pro( $folders );
	pvdemo_page_docs();
	pvdemo_page_blog();
}

// ── home ─────────────────────────────────────────────────────────────────────

function pvdemo_page_home( array $folders ) {
	$brand = $folders['brand'] ?? 0;

	$hero = pvdemo_html(
		'<header class="pvd-hero">'
		. '<h1>Folders for your WordPress media. <em>Nothing moves.</em></h1>'
		. '<p class="pvd-hero__lede">PixelVault files media, posts and pages into nested, colour-coded '
		. 'folders — then publishes any folder as a browsable, downloadable library. The folders are '
		. 'virtual: no file moves on disk and no URL ever changes.</p>'
		. '<div class="pvd-cta-row">'
		. '<a class="pvd-btn pvd-btn--primary" href="' . esc_url( PVDEMO_WPORG ) . '">Get PixelVault free</a>'
		. '<a class="pvd-btn pvd-btn--ghost" href="' . esc_url( pvdemo_link( 'pro' ) ) . '">See what Pro adds</a>'
		. '</div>'
		. '<p class="pvd-fineprint">Free on WordPress.org — no account, no trial timer, and no feature '
		. 'switched off after a week.</p>'
		. '<div class="pvd-stats">'
		. '<div class="pvd-stat"><span class="pvd-stat__n">10,000</span><span class="pvd-stat__l">files in our load test</span></div>'
		. '<div class="pvd-stat"><span class="pvd-stat__n">0</span><span class="pvd-stat__l">files moved on disk</span></div>'
		. '<div class="pvd-stat"><span class="pvd-stat__n">6</span><span class="pvd-stat__l">plugins you can import from</span></div>'
		. '<div class="pvd-stat"><span class="pvd-stat__n">2</span><span class="pvd-stat__l">front-end blocks, free</span></div>'
		. '</div></header>'
	);

	// The live block. This is the page's whole argument.
	$library = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush" id="library"><div class="pvd-sec__in">'
		. pvdemo_sec_head(
			'document-library',
			'Publish a folder. Visitors browse it.',
			'This is the free Document Library block, running on this page with real files — '
			. 'folder tree, breadcrumb, search, pagination, per-file download and a Download-all ZIP.'
		)
		. pvdemo_try( 'Open <b>Brand assets</b>, then search for <b>logo</b>.' )
		. pvdemo_win_open( 'pixelvault.rayetun.com/document-library/ — Cards preset, 3 columns', 'FREE BLOCK', false, true )
	)
	. pvdemo_doclib( array( 'root_folder_id' => $brand, 'preset' => 'cards', 'columns' => 3 ) )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	$features = pvdemo_section(
		pvdemo_sec_head( 'overview', 'What the free plugin does', '' )
		// Six cards: three across fills two rows exactly. At four across the
		// grid's own hairline ground showed through two empty cells.
		. '<div class="pvd-grid pvd-grid--3">'
		. pvdemo_card( pvdemo_icon( 'folder' ), 'Nested folders',
			'Unlimited depth, drag and drop, colour and icon per folder. Counts update as you go.' )
		. pvdemo_card( pvdemo_icon( 'search' ), 'Smart filters',
			'Filter by type, size, date or folder. Save a filter and it becomes a smart folder.' )
		. pvdemo_card( pvdemo_icon( 'import' ), 'Import from six plugins',
			'Bring an existing folder tree across, with a dry run first and nothing deleted at the far end.' )
		. pvdemo_card( pvdemo_icon( 'doc' ), 'Content folders',
			'The same tree over posts and pages, not just uploads.' )
		. pvdemo_card( pvdemo_icon( 'grid' ), 'Two front-end blocks',
			'Document Library and Gallery, plus a shortcode and Elementor and Divi widgets.' )
		. pvdemo_card( pvdemo_icon( 'lock' ), 'Role permissions',
			'Decide which roles see and edit which folders. Lock a folder so nobody moves it by accident.' )
		. '</div>',
		'features'
	);

	// Both free blocks belong on the overview. The Gallery has its own page, but
	// a visitor who only ever reads the front page should still see the second
	// thing the plugin puts on a front end, not just read that it exists.
	$gallery = pvdemo_html(
		'<section class="pvd-sec" id="gallery"><div class="pvd-sec__in">'
		. pvdemo_sec_head(
			'gallery',
			'The same folder, as a gallery.',
			'The free Gallery block takes one folder and lays its images out in a responsive grid '
			. 'with a lightbox. Same folder as the library above — one tree, two ways to show it.'
		)
		. pvdemo_try( 'Click an image to open the lightbox, then use the arrow keys.' )
		. pvdemo_win_open( 'folder: Brand assets · columns: 3 · lightbox on', 'FREE BLOCK' )
	)
	. pvdemo_gallery( array( 'folder_id' => $brand, 'columns' => 3, 'lightbox' => true, 'captions' => true ) )
	. pvdemo_html(
		pvdemo_win_close()
		. '<p class="pvd-sec__more"><a href="' . esc_url( pvdemo_link( 'gallery' ) ) . '">'
		. 'See the Gallery block on its own page →</a></p>'
		. '</div></section>'
	);

	$pro_teaser = pvdemo_section(
		pvdemo_sec_head(
			'pixelvault-pro',
			'Pro is the same workspace, one floor up.',
			'Pro never takes anything away from the free plugin. Every Pro block below is really running '
			. 'on this site — use them before you decide.'
		)
		. '<p><a class="pvd-btn pvd-btn--primary" href="' . esc_url( pvdemo_link( 'pro' ) ) . '">'
		. 'Try the Pro blocks</a></p>',
		'pro-teaser',
		'wash'
	);

	pvdemo_upsert(
		'home',
		'PixelVault — folders for your WordPress media library',
		$hero . $library . $features . $gallery . $pro_teaser,
		array( 'excerpt' => 'Nested, colour-coded folders for the WordPress media library — and a front-end document library built from any folder.' )
	);
}

// ── document library ─────────────────────────────────────────────────────────

function pvdemo_page_doclib( array $folders ) {
	$brand = $folders['brand'] ?? 0;
	$press = $folders['press'] ?? 0;
	$product = $folders['product'] ?? 0;

	$intro = pvdemo_section(
		pvdemo_sec_head(
			'document-library',
			'One block, three presets.',
			'The same folder, rendered three ways. Every control you see is an attribute in the block '
			. 'sidebar — no CSS, no template file.'
		)
	);

	$cards = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">Cards — the default</h3>'
		. '<p class="pvd-lede">File tiles with type icon, size and a download button. Best when people '
		. 'are browsing rather than hunting.</p>'
		. pvdemo_win_open( 'preset: cards · columns: 3 · sidebar on', 'FREE BLOCK', false, true )
	)
	. pvdemo_doclib( array( 'root_folder_id' => $brand, 'preset' => 'cards', 'columns' => 3 ) )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	$compact = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">Compact — a dense list</h3>'
		. '<p class="pvd-lede">Rows instead of tiles, so a long folder stays scannable. '
		. 'The sidebar is off here; the breadcrumb carries navigation on its own.</p>'
		. pvdemo_win_open( 'preset: compact · layout: list · sidebar off', 'FREE BLOCK', false, true )
	)
	. pvdemo_doclib( array(
		'root_folder_id' => $product,
		'preset'         => 'compact',
		'layout'         => 'list',
		'show_sidebar'   => false,
	) )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	$minimal = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">Minimal — just the files</h3>'
		. '<p class="pvd-lede">No chrome at all. Drop it inside your own layout and let the '
		. 'surrounding page do the talking. The accent colour is a block attribute.</p>'
		. pvdemo_win_open( 'preset: minimal · accent: #0f3d3e', 'FREE BLOCK', false, true )
	)
	. pvdemo_doclib( array(
		'root_folder_id'  => $press,
		'preset'          => 'minimal',
		'accent'          => '#0f3d3e',
		'framed'          => false,
		'show_sidebar'    => false,
		'show_breadcrumb' => false,
	) )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	pvdemo_upsert(
		'document-library',
		'Document Library block',
		$intro . $cards . $compact . $minimal,
		array( 'excerpt' => 'The free Document Library block in all three presets, running live on real files.' )
	);
}

// ── gallery ──────────────────────────────────────────────────────────────────

function pvdemo_page_gallery( array $folders ) {
	$brand = $folders['brand'] ?? 0;

	$body = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush"><div class="pvd-sec__in">'
		. pvdemo_sec_head(
			'gallery',
			'Any folder becomes a gallery.',
			'The Gallery block takes one folder and lays its images out in a responsive grid, '
			. 'with an optional lightbox. Add an image to the folder and it appears here — '
			. 'there is no second list to keep in step.'
		)
		. pvdemo_try( 'Click any image to open the lightbox, then use the arrow keys.' )
		. pvdemo_win_open( 'folder: Brand assets · columns: 3 · lightbox on', 'FREE BLOCK' )
	)
	. pvdemo_gallery( array( 'folder_id' => $brand, 'columns' => 3, 'lightbox' => true, 'captions' => true ) )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	pvdemo_upsert(
		'gallery',
		'Gallery block',
		$body,
		array( 'excerpt' => 'The free Gallery block: one folder in, a responsive grid with a lightbox out.' )
	);
}

// ── pro ──────────────────────────────────────────────────────────────────────

/**
 * One live Pro block in a window, with the id the rail anchors to.
 *
 * Every Pro block gets a section of its own so the rail can point at it and
 * a visitor can use the real thing, not a description of it.
 */
function pvdemo_pro_section( string $id, string $title, string $lede, string $block, string $try = '' ): string {
	return pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush" id="' . esc_attr( $id ) . '"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">' . esc_html( $title ) . '</h3>'
		. '<p class="pvd-lede">' . wp_kses_post( $lede ) . '</p>'
		. ( '' !== $try ? pvdemo_try( $try ) : '' )
		. pvdemo_win_open( 'pixelvault-pro/' . $id, 'PRO BLOCK', true )
	)
	. $block
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );
}

function pvdemo_page_pro( array $folders ) {
	$brand = $folders['brand'] ?? 0;
	$press = $folders['press'] ?? 0;

	$intro = pvdemo_section(
		pvdemo_sec_head(
			'pixelvault-pro',
			'PixelVault Pro, running live on this page.',
			'Pro adds a metadata store, access control and seven more front-end blocks — plus '
			. 'multi-folder curation on the Document Library block you already have. Nothing below '
			. 'is a screenshot.'
		)
	);

	$cart = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush" id="download-cart"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">Multi-select download cart</h3>'
		. '<p class="pvd-lede">Visitors tick the files they want across folders and take them as one ZIP.</p>'
		. pvdemo_try( 'Tick two files, then open the cart.' )
		. pvdemo_win_open( 'pixelvault-pro/download-cart', 'PRO BLOCK', true )
	)
	. pvdemo_pro_block( 'download-cart', array( 'folder_id' => $brand ) )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	$curated = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush" id="curated"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">Curated multi-folder library</h3>'
		. '<p class="pvd-lede">Not a separate block — Pro adds a folder picker to the free Document '
		. 'Library, so one block can show several unrelated folders and nothing else.</p>'
		. pvdemo_win_open( 'document-library + pvpro_folders', 'FREE BLOCK + PRO', true, true )
	)
	. pvdemo_curated_doclib( array_filter( array( $brand, $press ) ), array( 'preset' => 'compact', 'layout' => 'list' ) )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	// Suggested queries: the search block shows only a form until something is
	// searched for, which on a tour page reads as an empty block.
	$try_q = '';
	foreach ( array( 'Dekker', 'espresso', 'Harbour Filter' ) as $q ) {
		$try_q .= '<a class="pvd-qchip" href="' . esc_url( add_query_arg( 'pvpro_q', $q, home_url( '/pro/' ) ) . '#metadata-search' ) . '">'
			. esc_html( $q ) . '</a>';
	}

	$search = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush" id="metadata-search"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">Metadata search</h3>'
		. '<p class="pvd-lede">Search the fields Pro adds — photographer, credit, licence, campaign, '
		. 'usage terms — not just the file name. None of these words appear in the file names below.</p>'
		. '<p class="pvd-try"><span>Try a real search:</span> ' . $try_q . '</p>'
		. pvdemo_win_open( 'pixelvault-pro/metadata-search', 'PRO BLOCK', true )
	)
	. pvdemo_pro_block( 'metadata-search', pvdemo_search_attrs() )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	// The portal only fills in behind a share link, so give visitors the link.
	$share = function_exists( 'pvdemo_share_url' ) ? pvdemo_share_url() : '';
	$portal_try = '' !== $share
		? '<p class="pvd-try"><span>This is the locked state. </span>'
			. '<a class="pvd-qchip" href="' . esc_url( $share ) . '">Open the live client portal →</a></p>'
		: '';

	$portal = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush" id="client-portal"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">Client portal</h3>'
		. '<p class="pvd-lede">A white-label view of just the folders one client may see — their name on '
		. 'it, not yours. Without a share link it stays shut, which is the point.</p>'
		. $portal_try
		. pvdemo_win_open( 'pixelvault-pro/client-portal', 'PRO BLOCK', true )
	)
	. pvdemo_pro_block( 'client-portal', array(
		'heading'       => 'Harborline press area',
		'fallback'      => 'This is a private client area. Open it with the personal link we sent you — or use the demo link above to see the unlocked view.',
		'show_branding' => true,
	) )
	. pvdemo_html( pvdemo_win_close() . '</div></section>' );

	$request = pvdemo_pro_section(
		'access-request',
		__( 'Access request', 'pixelvault-demo' ),
		'Someone who hits a folder they cannot open asks for it here, instead of emailing you. '
		. 'The request lands in wp-admin for an administrator to approve or decline.',
		pvdemo_pro_block( 'access-request', array(
			'folder_id' => $press,
			'heading'   => 'Request access to the press kit',
			'intro'     => 'Tell us who you are and we will open the folder for you. Press and stockists usually get access the same day.',
		) ),
		'Submit the form — mail is held on this demo, never sent.'
	);

	$qr = pvdemo_pro_section(
		'qr-share',
		__( 'QR share', 'pixelvault-demo' ),
		'A scannable code for a share link, for when the asset library has to work in a room — a stand, '
		. 'a press pack, a printed sheet on a stall.',
		'' !== $share
			? pvdemo_pro_block( 'qr-share', array(
				'url'   => $share,
				'size'  => 190,
				'label' => 'Scan for the Harborline press kit',
			) )
			: pvdemo_pro_block( 'qr-share', array( 'size' => 190 ) ),
		'' !== $share ? 'Point a phone camera at it — it opens the client portal above.' : ''
	);

	$credit_id = function_exists( 'pvdemo_attachment_id' ) ? pvdemo_attachment_id( 'brand/hl-poster.png' ) : 0;

	$credit = pvdemo_pro_section(
		'credit-badge',
		__( 'Credits & rights badge', 'pixelvault-demo' ),
		'Shows the photographer, credit line, licence and usage terms stored against an asset, right '
		. 'where the asset appears — so the person downloading it sees the terms before they use it.',
		pvdemo_pro_block( 'credit-badge', array(
			'attachment_id' => $credit_id,
			'fields'        => array( 'photographer', 'credit', 'license', 'campaign', 'usage_terms' ),
			'layout'        => 'card',
			'heading'       => 'Harbour Filter launch poster',
		) )
	);

	// The alt-text editor renders nothing for a visitor who cannot edit the
	// attachment — by design, and not something to work around. So show the
	// live block (editors see it) above an honest, clearly-labelled still of
	// what it looks like for everyone else.
	$alt_id = function_exists( 'pvdemo_attachment_id' ) ? pvdemo_attachment_id( 'brand/hl-palette.png' ) : 0;

	$alt = pvdemo_html(
		'<section class="pvd-sec pvd-sec--flush" id="alt-editor"><div class="pvd-sec__in">'
		. '<h3 class="pvd-h3">Front-end alt-text editor</h3>'
		. '<p class="pvd-lede">Lets an editor fix alt text from the page itself, without opening '
		. 'wp-admin. It renders only for people who can already edit that image, so as a signed-out '
		. 'visitor you see nothing here — which is the behaviour, not a fault.</p>'
		. pvdemo_win_open( 'pixelvault-pro/alt-editor', 'PRO BLOCK', true )
	)
	. pvdemo_pro_block( 'alt-editor', array( 'attachment_id' => $alt_id ) )
	. pvdemo_html(
		'<div class="pvd-shot"><p class="pvd-shot__tag">Still — what a logged-in editor sees</p>'
		. '<div class="pvd-shot__body">'
		. '<img src="' . esc_url( PVDEMO_URL . 'assets/brand/hl-palette.png' ) . '" alt="" width="220" height="165" loading="lazy" decoding="async">'
		. '<label>Alt text (image description)</label>'
		. '<div class="pvd-shot__field">Harborline brand palette: harbour green, oat, and signal orange with hex values.</div>'
		. '<div class="pvd-shot__row"><span class="pvd-shot__btn">Save alt text</span>'
		. '<span class="pvd-shot__ok">Saved</span></div>'
		. '</div></div>'
		. pvdemo_win_close() . '</div></section>'
	);

	$grid = pvdemo_section(
		'<h3 class="pvd-h3">And the rest of Pro</h3>'
		. '<div class="pvd-grid">'
		. pvdemo_card( pvdemo_icon( 'tag' ), 'Asset metadata store',
			'Photographer, credit, licence, source, campaign and expiry on every asset — filterable in the Media Library, with CSV import and export.', true )
		. pvdemo_card( pvdemo_icon( 'lock' ), 'Access &amp; sharing',
			'Public, login-only, private or password-protected per folder. Expiring share links, an email gate, and a white-label client portal.', true )
		. pvdemo_card( pvdemo_icon( 'people' ), 'Client portal &amp; access requests',
			'Hand a client their own branded view, and let people ask for a folder they cannot see yet.', true )
		. pvdemo_card( pvdemo_icon( 'chart' ), 'Rules, Woo &amp; audit log',
			'Auto-file uploads by name, type, size or uploader; mirror WooCommerce categories into folders; keep an audit trail with download analytics.', true )
		. '</div>'
	);

	$pricing = pvdemo_section(
		pvdemo_sec_head( 'pricing', 'Pricing', 'One licence covers every Pro feature. There is no feature-gated tier.' )
		. pvdemo_pricing_markup(),
		'pricing'
	);

	pvdemo_upsert(
		'pro',
		'PixelVault Pro',
		$intro . $cart . $curated . $search . $portal . $request . $qr . $credit . $alt . $grid . $pricing,
		array( 'excerpt' => 'Metadata, access control, a client portal and seven more blocks — all running live on this page.' )
	);
}

// ── docs + blog shells ───────────────────────────────────────────────────────

function pvdemo_page_docs() {
	pvdemo_upsert( 'docs', 'Documentation', pvdemo_docs_content(), array(
		'excerpt' => 'How PixelVault works, from first folder to front-end block.',
	) );
}

function pvdemo_page_blog() {
	pvdemo_upsert( 'blog', 'Articles', pvdemo_section(
		pvdemo_sec_head( 'articles', 'Articles', 'Guides to organising a WordPress media library that has got away from you.' )
	), array( 'excerpt' => 'Guides to organising a WordPress media library.' ) );
}
