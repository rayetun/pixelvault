<?php
/**
 * The documentation page.
 *
 * One long page with an anchored contents list, rather than twenty thin ones:
 * people searching for "how do I lock a folder" land on the right heading and
 * can read what surrounds it.
 *
 * A PRO chip beside a heading means the feature is Pro. The chip never blocks
 * anything — the free equivalent is always described right next to it.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

/**
 * The sections, in order.
 *
 * 'pro' marks a Pro-only feature. Keep it accurate: claiming a free feature
 * is Pro is as bad as the reverse.
 *
 * @return array<int, array<string, mixed>>
 */
function pvdemo_docs_sections(): array {
	return array(
		array(
			'id'    => 'install',
			'title' => 'Installing',
			'body'  => '<p>Install <b>PixelVault</b> from Plugins → Add New, or upload the ZIP from '
				. 'WordPress.org. Activate it and a <b>Folders</b> panel appears beside the Media Library. '
				. 'Nothing is moved and nothing is rewritten on activation — an existing library carries '
				. 'on working exactly as before, just with an empty folder tree alongside it.</p>',
		),
		array(
			'id'    => 'first-folder',
			'title' => 'Your first folder',
			'body'  => '<p>Open <b>Media → Library</b> and use <b>New folder</b> in the sidebar. Drag files '
				. 'onto a folder to file them, or select several and use <b>Bulk actions → Move to folder</b>.</p>'
				. '<p>Folders are virtual. A file in <i>Brand assets → Logos</i> still lives at the same '
				. 'upload path it always did, so every URL you have already published keeps working.</p>',
		),
		array(
			'id'    => 'nesting',
			'title' => 'Nesting and reordering',
			'body'  => '<p>Drag a folder onto another to nest it; there is no depth limit. Drag it between '
				. 'two folders to reorder. The order you set is the order the Document Library block shows.</p>',
		),
		array(
			'id'    => 'colours',
			'title' => 'Colours and icons',
			'body'  => '<p>Right-click a folder → <b>Edit</b> to set a colour and an icon. Colour is the '
				. 'fastest way to find a folder in a long tree, and the Document Library block picks the '
				. 'colour up on the front end.</p>',
		),
		array(
			'id'    => 'counts',
			'title' => 'Counts',
			'body'  => '<p>Each folder shows how many files it holds. A parent counts its children too, so '
				. 'the top of the tree tells you the size of a whole area at a glance. Counts are cached and '
				. 'refreshed as files move.</p>',
		),
		array(
			'id'    => 'filters',
			'title' => 'Smart filters',
			'body'  => '<p>Filter the library by type, size, date or folder. Save a filter and it becomes a '
				. 'smart folder in the sidebar — a live query, not a copy, so it stays current on its own.</p>',
		),
		array(
			'id'    => 'bulk',
			'title' => 'Bulk tools',
			'body'  => '<p>Select files and move, star, lock or download them together. <b>Bulk alt text</b> '
				. 'walks you through every image missing alt text, which is usually the fastest '
				. 'accessibility win available on an old site.</p>',
		),
		array(
			'id'    => 'replace',
			'title' => 'Replacing a file',
			'body'  => '<p><b>Replace media</b> swaps the file behind an attachment while keeping its ID, '
				. 'URL and every post that uses it. Use it for a logo refresh rather than uploading a '
				. 'second copy and hunting for references.</p>',
		),
		array(
			'id'    => 'zip-import',
			'title' => 'Importing a ZIP',
			'body'  => '<p>Upload a ZIP and PixelVault recreates its directory structure as folders, filing '
				. 'each file as it extracts. This is the quickest way to bring an existing, well-organised '
				. 'archive into WordPress.</p>',
		),
		array(
			'id'    => 'migrate',
			'title' => 'Importing from another plugin',
			'body'  => '<p>Under <b>Tools</b>, PixelVault can read the folder trees of six other media '
				. 'plugins and recreate them. The importer runs a dry run first and shows you what it '
				. 'found; nothing in the source plugin is deleted or changed.</p>',
		),
		array(
			'id'    => 'content-folders',
			'title' => 'Content folders for posts and pages',
			'body'  => '<p>The same tree works over posts and pages. Turn it on in <b>PixelVault → '
				. 'Settings</b> and a folder panel appears on the post list, so editorial work can be '
				. 'grouped the way uploads are.</p>',
		),
		array(
			'id'    => 'permissions',
			'title' => 'Roles and locking',
			'body'  => '<p>Per folder you can say which roles may see it and which may edit it. Locking a '
				. 'folder stops anyone — including administrators — moving or renaming it by accident; '
				. 'unlock it deliberately to make a change.</p>',
		),
		array(
			'id'    => 'doclib',
			'title' => 'The Document Library block',
			'body'  => '<p>Pick a folder and the block publishes it: a tree, a breadcrumb, search, '
				. 'pagination, per-file download and a Download-all ZIP. Three presets — <b>cards</b>, '
				. '<b>compact</b> and <b>minimal</b> — cover most layouts, and every control is a '
				. 'checkbox in the sidebar.</p>',
		),
		array(
			'id'    => 'gallery',
			'title' => 'The Gallery block',
			'body'  => '<p>Takes one folder and lays its images out in a responsive grid with an optional '
				. 'lightbox and captions. Add an image to the folder and it appears in the gallery; there '
				. 'is no second list to maintain.</p>',
		),
		array(
			'id'    => 'shortcode',
			'title' => 'Shortcode, Elementor and Divi',
			'body'  => '<p>Not using the block editor? The same library is available as a shortcode and as '
				. 'native Elementor and Divi widgets, with the same attributes.</p>',
		),
		array(
			'id'    => 'storage',
			'title' => 'Storage analytics',
			'body'  => '<p><b>PixelVault → Storage</b> breaks your uploads down by folder and file type, so '
				. 'you can see what is actually filling the disk before you start deleting.</p>',
		),
		array(
			'id'    => 'export',
			'title' => 'Export and import your tree',
			'body'  => '<p>Export the folder structure and its assignments as a file, and import it on '
				. 'another site. Useful for moving a staging library to production without re-filing '
				. 'everything by hand.</p>',
		),
		array(
			'id'    => 'metadata',
			'title' => 'Asset metadata',
			'pro'   => true,
			'body'  => '<p>Pro adds photographer, credit, licence, source, campaign and expiry to every '
				. 'asset, filterable and searchable in the Media Library, with CSV import and export. '
				. 'Expiring assets are flagged by a scheduled check.</p>'
				. '<p class="pvd-note">Free equivalent: the standard title, caption and description '
				. 'fields, which remain fully searchable.</p>',
		),
		array(
			'id'    => 'access',
			'title' => 'Access and sharing',
			'pro'   => true,
			'body'  => '<p>Pro makes a folder public, login-only, private or password-protected, issues '
				. 'expiring share links with optional IP and domain restrictions, and can ask for an email '
				. 'address before a download.</p>'
				. '<p class="pvd-note">Free equivalent: role-based visibility per folder, which covers '
				. 'everything inside wp-admin.</p>',
		),
		array(
			'id'    => 'curated',
			'title' => 'Curated multi-folder libraries',
			'pro'   => true,
			'body'  => '<p>Pro adds a folder picker to the <i>free</i> Document Library block, so one block '
				. 'can publish several unrelated folders and nothing else. It is an extra attribute on the '
				. 'block you already use, not a second block to learn.</p>',
		),
		array(
			'id'    => 'rest',
			'title' => 'REST API and hooks',
			'body'  => '<p>Folders are a taxonomy with a REST base, so everything is scriptable. '
				. 'Filters are documented in <code>HOOKS.md</code> in the plugin, including the two '
				. 'extension points on each file tile that Pro itself uses.</p>',
		),
	);
}

/** Build the docs page content. */
function pvdemo_docs_content(): string {
	$sections = pvdemo_docs_sections();

	// Contents, so a long page stays navigable.
	$toc = '<nav class="pvd-toc" aria-label="Contents"><p class="pvd-toc__label">On this page</p><ol>';
	foreach ( $sections as $s ) {
		$toc .= '<li><a href="#' . esc_attr( $s['id'] ) . '">' . esc_html( $s['title'] ) . '</a>'
			. ( empty( $s['pro'] ) ? '' : ' <span class="pvd-pro-tag">Pro</span>' ) . '</li>';
	}
	$toc .= '</ol></nav>';

	$body = '';
	foreach ( $sections as $s ) {
		$body .= '<section class="pvd-doc" id="' . esc_attr( $s['id'] ) . '">'
			. '<h2 class="pvd-h3">' . esc_html( $s['title'] )
			. ( empty( $s['pro'] ) ? '' : ' <span class="pvd-pro-tag">Pro</span>' )
			. '</h2>' . $s['body'] . '</section>';
	}

	// Nearly every instruction below starts in wp-admin, which is the one part
	// of the plugin this site cannot show — it is a front end. The sandbox is
	// the admin, so it belongs at the top of the page that describes it.
	$sandbox = '<aside class="pvd-sandbox">'
		. '<div class="pvd-sandbox__text">'
		. '<p class="pvd-sandbox__h">' . esc_html__( 'Follow along in a real admin', 'pixelvault-demo' ) . '</p>'
		. '<p class="pvd-sandbox__p">'
		. esc_html__( 'Opens a throwaway WordPress with PixelVault installed and a folder tree already seeded, so you can try each step below as you read it. It runs in your browser: nothing is installed and nothing is saved.', 'pixelvault-demo' )
		. '</p></div>'
		. '<a class="pvd-btn pvd-btn--primary" href="' . esc_url( PVDEMO_PLAYGROUND ) . '" target="_blank" rel="noopener">'
		. esc_html__( 'Open the admin sandbox', 'pixelvault-demo' ) . '</a>'
		. '</aside>';

	return pvdemo_section(
		pvdemo_sec_head(
			'docs',
			'Documentation',
			'Everything the free plugin does, and what Pro adds beside it. A <b>Pro</b> chip never '
			. 'hides anything — the free equivalent is described in the same place.'
		)
		. $sandbox . $toc . $body,
		'docs'
	);
}
