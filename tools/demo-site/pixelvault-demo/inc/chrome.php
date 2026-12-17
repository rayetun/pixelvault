<?php
/**
 * Site chrome: header, rail, footer, head tags.
 *
 * The demo runs on a stock block theme, but none of the theme's own header or
 * footer is used — the Workspace layout needs a sticky folder rail beside the
 * content, which no theme template gives us. So we render our own shell around
 * the_content and suppress the theme's.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

// -----------------------------------------------------------------------------
// Assets
// -----------------------------------------------------------------------------

add_action( 'wp_enqueue_scripts', 'pvdemo_enqueue', 20 );
function pvdemo_enqueue() {
	$css = PVDEMO_DIR . 'assets/site.css';

	wp_enqueue_style(
		'pvdemo-site',
		PVDEMO_URL . 'assets/site.css',
		array(),
		file_exists( $css ) ? (string) filemtime( $css ) : PVDEMO_VERSION
	);

	$js = PVDEMO_DIR . 'assets/demo.js';
	if ( file_exists( $js ) ) {
		wp_enqueue_script( 'pvdemo-site', PVDEMO_URL . 'assets/demo.js', array(), (string) filemtime( $js ), true );
	}

	// The theme's own global styles fight the rail layout on width and spacing.
	wp_dequeue_style( 'wp-block-template-skip-link' );
}

/**
 * Favicon and social card.
 *
 * The icon is the plugin's real WordPress.org icon, copied into this plugin so
 * the demo serves one file rather than hotlinking w.org.
 */
add_action( 'wp_head', 'pvdemo_head_tags', 1 );
function pvdemo_head_tags() {
	$icon = PVDEMO_URL . 'assets/icon.svg';
	$og   = PVDEMO_URL . 'assets/og.jpg';

	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $icon ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( 'PixelVault' ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );

	if ( file_exists( PVDEMO_DIR . 'assets/og.jpg' ) ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $og ) );
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}
}

// -----------------------------------------------------------------------------
// The shell
// -----------------------------------------------------------------------------

/**
 * The folder rail.
 *
 * It is the site's navigation AND the clearest statement of what the plugin
 * does: a tree of coloured folders with counts, exactly like the plugin's own
 * Media Library sidebar. Pro entries carry a lock and sit in their own group.
 *
 * @return array<int, array<string, mixed>>
 */
function pvdemo_rail(): array {
	return array(
		array(
			'label' => __( 'Workspace', 'pixelvault-demo' ),
			'items' => array(
				array( 'title' => __( 'Overview', 'pixelvault-demo' ),         'path' => '/' ),
				array( 'title' => __( 'Document Library', 'pixelvault-demo' ), 'path' => '/document-library/', 'count' => 3 ),
				array( 'title' => __( 'Gallery', 'pixelvault-demo' ),          'path' => '/gallery/',          'count' => pvdemo_image_count( 'brand' ) ),
			),
		),
		array(
			'label' => __( 'PixelVault Pro', 'pixelvault-demo' ),
			'pro'   => true,
			'items' => array(
				array( 'title' => __( 'Download cart', 'pixelvault-demo' ),    'path' => '/pro/#download-cart' ),
				array( 'title' => __( 'Curated library', 'pixelvault-demo' ),  'path' => '/pro/#curated' ),
				array( 'title' => __( 'Metadata search', 'pixelvault-demo' ),  'path' => '/pro/#metadata-search' ),
				array( 'title' => __( 'Client portal', 'pixelvault-demo' ),    'path' => '/pro/#client-portal' ),
				array( 'title' => __( 'Access requests', 'pixelvault-demo' ),  'path' => '/pro/#access-request' ),
				array( 'title' => __( 'QR share', 'pixelvault-demo' ),         'path' => '/pro/#qr-share' ),
				array( 'title' => __( 'Credits & rights', 'pixelvault-demo' ), 'path' => '/pro/#credit-badge' ),
				array( 'title' => __( 'Alt-text editor', 'pixelvault-demo' ),  'path' => '/pro/#alt-editor' ),
			),
		),
		array(
			'label' => __( 'Learn', 'pixelvault-demo' ),
			'items' => array(
				array( 'title' => __( 'Documentation', 'pixelvault-demo' ), 'path' => '/docs/',   'count' => count( pvdemo_docs_sections() ) ),
				array( 'title' => __( 'Articles', 'pixelvault-demo' ),      'path' => '/blog/',   'count' => count( pvdemo_articles() ) ),
				array( 'title' => __( 'Pricing', 'pixelvault-demo' ),       'path' => '/pro/#pricing' ),
			),
		),
	);
}

/**
 * The folder swatch.
 *
 * One SVG path rather than a box plus a ::before tab: two rounded rectangles
 * stacked at different radii leave a visible notch where they meet, and the
 * seam moves with the zoom level. The colour comes from currentColor so the
 * nth-child cycle still drives it.
 */
function pvdemo_folder_svg(): string {
	return '<svg class="pvd-chip" viewBox="0 0 20 16" aria-hidden="true" focusable="false">'
		. '<path fill="currentColor" d="M0 2.6A2.6 2.6 0 0 1 2.6 0h3.9c.78 0 1.52.35 2.02.95l.82.99h8.06A2.6 2.6 0 0 1 20 4.54v8.86A2.6 2.6 0 0 1 17.4 16H2.6A2.6 2.6 0 0 1 0 13.4V2.6Z"/>'
		. '</svg>';
}

/** The path part of a rail entry, without any fragment. */
function pvdemo_rail_path( string $path ): string {
	return (string) strtok( $path, '#' );
}

/** The fragment of a rail entry, or '' when it points at a whole page. */
function pvdemo_rail_anchor( string $path ): string {
	$hash = strpos( $path, '#' );

	return false === $hash ? '' : substr( $path, $hash + 1 );
}

/**
 * Is this rail entry the page we are on?
 *
 * Only ever true for a whole-page entry. An entry with a fragment names a
 * section, and several of them share one page — marking them all current is
 * what made every Pro row light up at once.
 */
function pvdemo_rail_is_current( string $path ): bool {
	if ( '' !== pvdemo_rail_anchor( $path ) ) {
		return false;
	}

	$path = pvdemo_rail_path( $path );
	$here = untrailingslashit( (string) wp_parse_url( add_query_arg( array() ), PHP_URL_PATH ) );

	return untrailingslashit( $path ) === $here || ( '/' === $path && '' === $here );
}

/**
 * Render the rail.
 *
 * Structure matters here: .pvd-chip is the folder swatch, NOT the row. The row
 * is `.pvd-tree a`, the label is .pvd-tree__name and the swatch colour cycles
 * from the li's position via :nth-child(7n+N). Reusing .pvd-chip on the link
 * collapses every row to the swatch's width.
 *
 * An entry whose path carries a fragment is a section of a page, not a page.
 * It gets data-spy instead of aria-current so that landing on /pro/ does not
 * light up all eight Pro rows at once; demo.js marks whichever section is
 * actually in view.
 */
function pvdemo_render_rail(): string {
	$out   = '<aside class="pvd-rail">';
	$first = true;

	foreach ( pvdemo_rail() as $group ) {
		$is_pro = ! empty( $group['pro'] );

		$out .= '<p class="pvd-rail__label' . ( $first ? '' : ' pvd-rail__label--spaced' )
			. ( $is_pro ? ' pvd-rail__label--pro' : '' ) . '">'
			. '<span>' . esc_html( $group['label'] ) . '</span>'
			. '<span class="pvd-count">' . esc_html( (string) count( $group['items'] ) ) . '</span></p>';

		$out .= '<ul class="pvd-tree">';

		foreach ( $group['items'] as $item ) {
			$current = pvdemo_rail_is_current( $item['path'] );

			$anchor = pvdemo_rail_anchor( $item['path'] );
			$spy    = '' !== $anchor
				? ' data-spy="' . esc_attr( $anchor ) . '" data-spy-path="' . esc_attr( untrailingslashit( pvdemo_rail_path( $item['path'] ) ) ) . '"'
				: '';

			$out .= '<li><a href="' . esc_url( home_url( $item['path'] ) ) . '"'
				. ( $current ? ' aria-current="page"' : '' ) . $spy . '>'
				. pvdemo_folder_svg()
				. '<span class="pvd-tree__name">' . esc_html( $item['title'] ) . '</span>';

			if ( $is_pro ) {
				$out .= '<span class="pvd-lock" aria-label="' . esc_attr__( 'Pro feature', 'pixelvault-demo' ) . '">'
					. '<svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">'
					. '<path d="M6 8V6a4 4 0 118 0v2h1v8H5V8h1zm2 0h4V6a2 2 0 10-4 0v2z"/></svg></span>';
			} elseif ( isset( $item['count'] ) ) {
				$out .= '<span class="pvd-count">' . esc_html( (string) $item['count'] ) . '</span>';
			}

			$out .= '</a></li>';
		}

		$out .= '</ul>';
		$first = false;
	}

	$out .= '<a class="pvd-btn pvd-btn--primary pvd-rail__cta" href="' . esc_url( PVDEMO_WPORG ) . '">'
		. esc_html__( 'Download free', 'pixelvault-demo' ) . '</a></aside>';

	return $out;
}

// -----------------------------------------------------------------------------
// Template: our own shell, not the theme's
// -----------------------------------------------------------------------------

/**
 * Does this request get the Workspace shell?
 *
 * Everything public does. wp-admin, feeds, the REST API and the block editor's
 * own previews do not — they must stay as WordPress renders them.
 */
function pvdemo_use_shell(): bool {
	if ( is_admin() || is_feed() || is_embed() || wp_is_json_request() ) {
		return false;
	}

	return is_singular() || is_home() || is_archive() || is_search() || is_404();
}

/**
 * Hand WordPress our template instead of the theme's.
 *
 * A block theme renders its own header and footer from templates we cannot
 * reach with a filter, and the Workspace layout needs a sticky rail beside the
 * content — so we take over the whole document.
 */
add_filter( 'template_include', 'pvdemo_template', 99 );
function pvdemo_template( $template ) {
	if ( ! pvdemo_use_shell() ) {
		return $template;
	}

	$ours = PVDEMO_DIR . 'templates/shell.php';

	return file_exists( $ours ) ? $ours : $template;
}

/** The header markup, shared by every page. */
function pvdemo_render_head(): string {
	$path = trim( (string) wp_parse_url( add_query_arg( array() ), PHP_URL_PATH ), '/' );
	$crumbs = '';

	foreach ( array_filter( explode( '/', $path ) ) as $bit ) {
		$crumbs .= '<span class="pvd-path__sep">/</span><b>' . esc_html( $bit ) . '</b>';
	}
	if ( '' === $crumbs ) {
		$crumbs = '<span class="pvd-path__sep">/</span><b>overview</b>';
	}

	$nav = array(
		'/document-library/' => __( 'Library', 'pixelvault-demo' ),
		'/gallery/'          => __( 'Gallery', 'pixelvault-demo' ),
		'/pro/'              => __( 'Pro', 'pixelvault-demo' ),
		'/docs/'             => __( 'Docs', 'pixelvault-demo' ),
		'/blog/'             => __( 'Articles', 'pixelvault-demo' ),
	);

	$links = '';
	foreach ( $nav as $href => $label ) {
		$links .= '<a href="' . esc_url( home_url( $href ) ) . '">' . esc_html( $label ) . '</a>';
	}

	return '<header class="pvd-head"><div class="pvd-head__in">'
		. '<a class="pvd-brand" href="' . esc_url( home_url( '/' ) ) . '">'
		. '<img src="' . esc_url( PVDEMO_URL . 'assets/logo.svg' ) . '" width="28" height="28" alt="" decoding="async">'
		. 'PixelVault</a>'
		. '<div class="pvd-path" aria-hidden="true"><span class="pvd-path__sep">'
		. esc_html( PVDEMO_HOST ) . '</span>' . $crumbs . '</div>'
		. '<nav class="pvd-head__nav" aria-label="' . esc_attr__( 'Site', 'pixelvault-demo' ) . '">' . $links . '</nav>'
		. '<a class="pvd-btn pvd-btn--primary pvd-btn--sm" href="' . esc_url( PVDEMO_WPORG ) . '">'
		. esc_html__( 'Get it free', 'pixelvault-demo' ) . '</a>'
		. '</div><div class="pvd-stripe" aria-hidden="true">'
		. '<i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></header>';
}

/** The footer, including the note that every sample is fictional. */
function pvdemo_render_foot(): string {
	return '<footer class="pvd-foot"><div class="pvd-foot__in"><div class="pvd-foot__top"><div>'
		. '<p class="pvd-foot__brand">'
		. '<img src="' . esc_url( PVDEMO_URL . 'assets/logo.svg' ) . '" width="28" height="28" alt="" decoding="async">'
		. 'PixelVault</p>'
		. '<p class="pvd-foot__pitch">' . esc_html__( 'Media library folders, a document library and a file manager for WordPress. Free and open source.', 'pixelvault-demo' ) . '</p>'
		. '</div>'
		. '<div><h4>' . esc_html__( 'Plugin', 'pixelvault-demo' ) . '</h4><ul>'
		. '<li><a href="' . esc_url( PVDEMO_WPORG ) . '">WordPress.org</a></li>'
		. '<li><a href="' . esc_url( home_url( '/pro/' ) ) . '">' . esc_html__( 'Pro', 'pixelvault-demo' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/pro/#pricing' ) ) . '">' . esc_html__( 'Pricing', 'pixelvault-demo' ) . '</a></li>'
		. '</ul></div>'
		. '<div><h4>' . esc_html__( 'Learn', 'pixelvault-demo' ) . '</h4><ul>'
		. '<li><a href="' . esc_url( home_url( '/docs/' ) ) . '">' . esc_html__( 'Documentation', 'pixelvault-demo' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'Articles', 'pixelvault-demo' ) . '</a></li>'
		. '</ul></div>'
		// The fourth column was an empty cell in a four-up grid. It now holds
		// the one thing this site cannot show: the plugin's own admin.
		. '<div><h4>' . esc_html__( 'Try it', 'pixelvault-demo' ) . '</h4><ul>'
		. '<li><a href="' . esc_url( PVDEMO_PLAYGROUND ) . '" target="_blank" rel="noopener">'
		. esc_html__( 'Admin sandbox', 'pixelvault-demo' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/document-library/' ) ) . '">' . esc_html__( 'Document Library', 'pixelvault-demo' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/gallery/' ) ) . '">' . esc_html__( 'Gallery', 'pixelvault-demo' ) . '</a></li>'
		. '</ul><p class="pvd-foot__hint">'
		. esc_html__( 'The sandbox runs WordPress in your browser. It takes a moment to start, and nothing is saved.', 'pixelvault-demo' )
		. '</p></div></div>'
		. '<div class="pvd-foot__studio"><span>' . esc_html__( 'Made by RayEtun', 'pixelvault-demo' ) . '</span>'
		. '<a href="https://rayetun.com/">rayetun.com</a></div>'
		. '<p class="pvd-foot__note">'
		. esc_html__( 'Harborline Coffee Roasters is a fictional company. Every name, address, figure and file shown on this site is a sample — nothing here refers to a real organisation or person. This demo rebuilds itself nightly, and no email it generates is ever sent.', 'pixelvault-demo' )
		. '</p></div></footer>';
}
