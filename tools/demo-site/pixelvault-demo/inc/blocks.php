<?php
/**
 * Block serialisation helpers.
 *
 * Two rules keep the editor clean when pages are built in PHP:
 *
 *   1. Attributes go through serialize_block_attributes(), never json_encode().
 *      It escapes the handful of characters the block parser cares about, in
 *      the exact way the editor writes them back.
 *
 *   2. A core block's inner markup must match what its save() would emit,
 *      character for character — otherwise the editor shows "unexpected or
 *      invalid content" and offers to fix it. That is why the markup below
 *      looks fussy about class names.
 *
 * Design chrome goes through pvdemo_html() instead. core/html has no save()
 * to disagree with, so our own .pvd- markup can never invalidate, and the
 * plugin's real blocks stay real blocks.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Serialise one block.
 *
 * @param string $name  Block name, e.g. 'core/paragraph'.
 * @param array  $attrs Attributes. Omit any that equal the block's default.
 * @param string $inner Inner markup, already serialised.
 */
function pvdemo_block( string $name, array $attrs = array(), string $inner = '' ): string {
	$json = empty( $attrs ) ? '' : ' ' . serialize_block_attributes( $attrs );

	if ( '' === $inner ) {
		return "<!-- wp:{$name}{$json} /-->\n\n";
	}
	return "<!-- wp:{$name}{$json} -->\n{$inner}\n<!-- /wp:{$name} -->\n\n";
}

// -----------------------------------------------------------------------------
// PixelVault's own blocks — the point of the whole site
// -----------------------------------------------------------------------------

/**
 * The free Document Library block.
 *
 * Dynamic, so it serialises as a self-closing comment with no inner markup;
 * the server renders it. Defaults are omitted so the saved attributes read
 * like something a human set in the sidebar.
 */
function pvdemo_doclib( array $attrs = array() ): string {
	$defaults = array(
		'preset'          => 'cards',
		'layout'          => 'grid',
		'columns'         => 3,
		'accent'          => '#4f46e5',
		'framed'          => true,
		'show_sidebar'    => true,
		'show_breadcrumb' => true,
		'show_search'     => true,
		'show_counts'     => true,
		'show_size'       => true,
		'show_download'   => true,
		'per_page'        => 12,
	);

	$attrs = array_diff_assoc( array_merge( $defaults, $attrs ), $defaults );

	return pvdemo_block( 'rayetun-medianest/document-library', $attrs );
}

/** The free Gallery block. */
function pvdemo_gallery( array $attrs = array() ): string {
	return pvdemo_block( 'rayetun-medianest/gallery', $attrs );
}

/**
 * A PixelVault Pro block.
 *
 * Guarded: if Pro is not active the block name is not registered, and an
 * unregistered block renders as nothing at all — a silent hole in the page.
 * Better to say so than to ship a blank box.
 */
function pvdemo_pro_block( string $short_name, array $attrs = array() ): string {
	$name = 'pixelvault-pro/' . $short_name;

	if ( ! pvdemo_pro_ready() || ! WP_Block_Type_Registry::get_instance()->is_registered( $name ) ) {
		return pvdemo_html(
			'<div class="pvd-missing"><strong>' . esc_html( $name ) . '</strong> '
			. esc_html__( 'is not available: PixelVault Pro is inactive or unlicensed on this site.', 'pixelvault-demo' )
			. '</div>'
		);
	}

	return pvdemo_block( $name, $attrs );
}

// -----------------------------------------------------------------------------
// Core blocks — markup matches save() exactly
// -----------------------------------------------------------------------------

/** Raw markup. The workhorse for the site's own design chrome. */
function pvdemo_html( string $markup ): string {
	return "<!-- wp:html -->\n{$markup}\n<!-- /wp:html -->\n\n";
}

function pvdemo_heading( string $text, int $level = 2, array $attrs = array() ): string {
	$attrs = array_merge( $attrs, 2 === $level ? array() : array( 'level' => $level ) );
	$class = 'wp-block-heading';

	if ( ! empty( $attrs['className'] ) ) {
		$class .= ' ' . $attrs['className'];
	}

	return pvdemo_block( 'core/heading', $attrs, "<h{$level} class=\"{$class}\">{$text}</h{$level}>" );
}

function pvdemo_para( string $text, array $attrs = array() ): string {
	$class = empty( $attrs['className'] ) ? '' : ' class="' . $attrs['className'] . '"';

	return pvdemo_block( 'core/paragraph', $attrs, "<p{$class}>{$text}</p>" );
}

function pvdemo_spacer( int $height = 48 ): string {
	return pvdemo_block(
		'core/spacer',
		array( 'height' => $height . 'px' ),
		"<div style=\"height:{$height}px\" aria-hidden=\"true\" class=\"wp-block-spacer\"></div>"
	);
}

function pvdemo_separator(): string {
	return pvdemo_block(
		'core/separator',
		array(),
		'<hr class="wp-block-separator has-alpha-channel-opacity"/>'
	);
}

/**
 * A group wrapper.
 *
 * @param string $inner  Serialised inner blocks.
 * @param string $layout 'constrained', 'default' or 'flex'.
 */
function pvdemo_group( string $inner, string $layout = 'constrained', array $attrs = array() ): string {
	$attrs = array_merge( array( 'layout' => array( 'type' => $layout ) ), $attrs );
	$class = 'wp-block-group';

	if ( ! empty( $attrs['className'] ) ) {
		$class .= ' ' . $attrs['className'];
	}

	return pvdemo_block( 'core/group', $attrs, "<div class=\"{$class}\">\n{$inner}</div>" );
}

/** An unordered list. Items are plain strings of inline HTML. */
function pvdemo_list( array $items, array $attrs = array() ): string {
	$inner = '';
	foreach ( $items as $item ) {
		$inner .= pvdemo_block( 'core/list-item', array(), "<li>{$item}</li>" );
	}

	$class = 'wp-block-list';
	if ( ! empty( $attrs['className'] ) ) {
		$class .= ' ' . $attrs['className'];
	}

	return pvdemo_block( 'core/list', $attrs, "<ul class=\"{$class}\">\n{$inner}</ul>" );
}

/**
 * An image from an attachment id.
 *
 * Writes the https URL: the page is served over TLS and a stored http URL
 * becomes a mixed-content warning.
 */
function pvdemo_image( int $attachment_id, string $size = 'large', array $attrs = array() ): string {
	$src = wp_get_attachment_image_url( $attachment_id, $size );
	if ( ! $src ) {
		return '';
	}

	$src = set_url_scheme( $src, 'https' );
	$alt = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );

	$attrs = array_merge( array( 'id' => $attachment_id, 'sizeSlug' => $size ), $attrs );

	$class  = 'wp-block-image size-' . $size;
	$figure = sprintf(
		'<figure class="%s"><img src="%s" alt="%s" class="wp-image-%d"/></figure>',
		esc_attr( $class ),
		esc_url( $src ),
		esc_attr( $alt ),
		$attachment_id
	);

	return pvdemo_block( 'core/image', $attrs, $figure );
}

/**
 * The curated multi-folder library.
 *
 * Worth being precise about, because the Pro readme's "eight blocks" is
 * loose: curation is not a block of its own. Pro adds a `pvpro_folders`
 * attribute to the FREE Document Library block, and narrows the tree to
 * those folders while that block renders. So Pro ships seven blocks plus
 * this extension — which is the better story anyway: the block you already
 * use grows a new power rather than being replaced by a second one.
 *
 * Say it that way on the site. Never claim an eighth block.
 *
 * @param int[] $folder_ids Folders to expose.
 * @param array $attrs      Any other Document Library attributes.
 */
function pvdemo_curated_doclib( array $folder_ids, array $attrs = array() ): string {
	$folder_ids = array_values( array_filter( array_map( 'absint', $folder_ids ) ) );

	if ( ! pvdemo_pro_ready() || empty( $folder_ids ) ) {
		// Without Pro this silently becomes an ordinary library, which is the
		// honest fallback: the free block still works, it just shows everything.
		return pvdemo_doclib( $attrs );
	}

	return pvdemo_doclib( array_merge( $attrs, array( 'pvpro_folders' => $folder_ids ) ) );
}
