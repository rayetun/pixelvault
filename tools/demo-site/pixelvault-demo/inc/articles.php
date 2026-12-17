<?php
/**
 * The four articles.
 *
 * Two standing rules, both easy to break by accident:
 *
 *   1. An article claims only what the LIVE version does. Text describing an
 *      unreleased feature waits until that version ships and is installed here.
 *   2. A competitor is named only as an import source, never in a comparison.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

/** Paragraph helper — keeps the article bodies readable in source. */
function pvdemo_a_p( string $html ): string {
	return pvdemo_para( $html );
}

/** A pull-quote style callout. */
function pvdemo_a_note( string $html ): string {
	return pvdemo_html( '<p class="pvd-note">' . $html . '</p>' );
}

/** A section heading that the on-page contents list can link to. */
function pvdemo_a_h( string $text ): string {
	return pvdemo_html( '<h2 class="wp-block-heading pvd-a-h" id="' . esc_attr( sanitize_title( $text ) ) . '">'
		. $text . '</h2>' );
}

/** A sub-heading. Not listed in the contents — two levels there is plenty. */
function pvdemo_a_h3( string $text ): string {
	return pvdemo_html( '<h3 class="wp-block-heading">' . $text . '</h3>' );
}

/** The "in short" box that opens every article. */
function pvdemo_a_key( array $points ): string {
	$items = '';
	foreach ( $points as $point ) {
		$items .= '<li>' . $point . '</li>';
	}

	return pvdemo_html( '<aside class="pvd-key"><p class="pvd-key__tag">In short</p><ul>' . $items . '</ul></aside>' );
}

/**
 * A question-and-answer block.
 *
 * Plain markup, no schema.org — the demo should not emit FAQ structured data
 * for a fictional company.
 */
function pvdemo_a_faq( array $qa ): string {
	// The heading sits outside the card: a bordered box with its own title
	// inside reads as a widget rather than as part of the article.
	$out = '<h2 class="wp-block-heading pvd-a-h" id="questions">Questions people ask</h2>'
		. '<div class="pvd-qa">';

	foreach ( $qa as $q => $a ) {
		$out .= '<div class="pvd-qa__item"><h3>' . $q . '</h3><p>' . $a . '</p></div>';
	}

	return pvdemo_html( $out . '</div>' );
}

/**
 * The articles, newest last.
 *
 * @return array<int, array<string, mixed>>
 */
function pvdemo_articles(): array {
	return array(

		array(
			'slug'    => 'organise-10000-media-files',
			'title'   => 'How to organise 10,000 media files in WordPress',
			'date'    => '2026-10-07 09:30:00',
			'excerpt' => 'A library that large is not a tidying problem, it is a findability problem. Here is the order to do it in, and the mistakes that cost the most time.',
			'body'    => function () {
				return pvdemo_a_key( array(
						'Never reorganise files on disk — published URLs break and you find the breakage for months.',
						'Build the folder tree around the question people actually ask, not around your org chart.',
						'Fill the tree in bulk using filters, not file by file.',
						'Budget about an hour per thousand files for a first pass. Do not try to be perfect.',
					) )
					. pvdemo_a_p( 'A media library with ten thousand files in it is not messy, exactly. '
						. 'It is <em>flat</em>. Everything is there, in one list, sorted by upload date, and the '
						. 'only way in is the search box — which only helps if you remember what the file was called. '
						. 'On a library that size, "where is the current logo?" becomes a five-minute job, and five '
						. 'minutes repeated across a team is the real cost.' )
					. pvdemo_a_p( 'This is the order I would do it in. It is deliberately conservative: the steps '
						. 'that cannot be undone come last, and the steps that give you most of the benefit come first.' )

					. pvdemo_a_h( 'Do not start by moving files' )
					. pvdemo_a_p( 'The instinct is to reorganise the uploads directory. Resist it. Every file '
						. 'already published has a URL in a post, an email, a PDF, or somebody\'s bookmarks. '
						. 'Moving files on disk breaks all of those at once, and because nothing errors loudly, '
						. 'you discover the damage one complaint at a time.' )
					. pvdemo_a_p( 'PixelVault\'s folders are virtual for exactly this reason. They are a taxonomy '
						. 'layered over the library, not a directory structure. Filing something in '
						. '<b>Brand assets → Logos</b> changes where it appears in the admin and nothing else. '
						. 'The file stays at the upload path it has always had, every existing link keeps working, '
						. 'and you can refile the same asset next month without consequence.' )
					. pvdemo_a_note( 'The practical test: if reorganising your library could break a link, you are '
						. 'using the wrong tool for the job. Reorganising should be free.' )

					. pvdemo_a_h( 'Start from how you look things up' )
					. pvdemo_a_p( 'The most common mistake is building a tree that mirrors your organisation. '
						. 'Nobody searches that way. People search the way they remember, and they remember by '
						. 'occasion — the launch, the client, the campaign — or by kind of thing.' )
					. pvdemo_a_p( 'Three structures cover almost every real library:' )
					. pvdemo_list( array(
						'<b>By project or client</b> — best when work arrives in discrete chunks with a start and an end. An agency almost always wants this.',
						'<b>By asset type</b> — logos, photography, documents, packaging. Best for a brand library that many people draw from but few people add to.',
						'<b>By year</b> — only ever as a second level, never the first. Nobody remembers the year something was made.',
					) )
					. pvdemo_a_p( 'Pick one as the top level and commit. Mixing them — a top level that is half '
						. 'clients and half asset types — is what produces libraries nobody trusts, because the '
						. 'same file plausibly belongs in two places and so ends up in neither.' )
					. pvdemo_a_note( 'Keep the top level under about eight folders. If you need more, you have '
						. 'probably split one level too early. Depth is cheap; breadth is what makes a tree '
						. 'unreadable at a glance.' )

					. pvdemo_a_h3( 'Name folders the way people speak' )
					. pvdemo_a_p( '"Brand assets" beats "BA_Master_v2". Avoid version numbers in folder names '
						. 'entirely — a folder called <code>Logos v3</code> guarantees someone will keep '
						. '<code>Logos v2</code> alive out of caution, and now you have two sources of truth. '
						. 'Put the current thing in the folder and archive the rest.' )

					. pvdemo_a_h( 'Fill it in bulk, not file by file' )
					. pvdemo_a_p( 'This is where the hours actually go, and where most people give up. Do not '
						. 'work down the list in upload order. Work in classes.' )
					. pvdemo_a_p( 'Use the library filters to select a whole class of file at once — everything '
						. 'that is a PDF, everything above a size threshold, everything uploaded in a given month '
						. '— and assign the lot to a folder in one action. A thousand files is perhaps a dozen '
						. 'such passes, not a thousand decisions.' )
					. pvdemo_list( array(
						'Start with the classes you are most certain about: documents, logos, anything with a consistent filename prefix.',
						'Leave the ambiguous middle for last. By then the tree will have taught you where those files belong.',
						'Anything still unfiled after one pass goes into a single <b>Unsorted</b> folder. It is a holding pen, not a failure.',
					) )
					. pvdemo_a_p( 'That last point matters more than it sounds. An explicit <b>Unsorted</b> folder '
						. 'is visible and finite, so it gets cleared. Files left loose at the root are invisible '
						. 'and infinite, so they never do.' )

					. pvdemo_a_h( 'Give the tree colour, then stop touching it' )
					. pvdemo_a_p( 'Colour is not decoration on a tree this size. Assign each top-level folder a '
						. 'colour and people stop reading folder names altogether — they navigate by position and '
						. 'hue, which is considerably faster. Keep the palette to the number of top-level folders '
						. 'and let children inherit; a rainbow at every level is noise again.' )
					. pvdemo_a_p( 'Then leave it alone. A folder tree that changes shape every quarter is worse '
						. 'than a flat library, because people stop building a mental map of it. Add leaves '
						. 'freely; move branches almost never.' )

					. pvdemo_a_h( 'Folders are not only for uploads' )
					. pvdemo_a_p( 'The same tree works over posts and pages. On a site with a few hundred pages, '
						. 'the page list has exactly the problem the media library does — everything in one flat '
						. 'list, ordered by date. Filing pages into the same folders you use for assets means one '
						. 'mental model for the whole site rather than two. There is more on this in '
						. '<a href="/content-folders-for-posts-and-pages/">content folders for posts and pages</a>.' )

					. pvdemo_a_h( 'What to do about duplicates' )
					. pvdemo_a_p( 'Every large library has them: the same image uploaded four times under four '
						. 'names because four people needed it. Resist the urge to hunt them down during the first '
						. 'pass — you will lose a day and the library will be no easier to search.' )
					. pvdemo_a_p( 'Filing surfaces duplicates for free. Once everything is in folders, the '
						. 'copies land next to each other and become obvious. Deal with them then, and only where '
						. 'it matters: deleting a duplicate that is published somewhere costs you a broken image '
						. 'for no gain. Leave it and file it.' )

					. pvdemo_a_h( 'How long this actually takes' )
					. pvdemo_a_p( 'For a first pass on a ten thousand file library, budget about an hour per '
						. 'thousand files, assuming you work in classes and accept an Unsorted folder at the end. '
						. 'That is a long afternoon, not a project. The variance is almost entirely in how long '
						. 'you spend deciding the top level — which is why it is worth deciding that before you '
						. 'file anything.' )
					. pvdemo_a_p( 'Aim for a library where the common case is three clicks. Perfect filing of '
						. 'every edge case is not the goal and never pays for itself.' )

					. pvdemo_a_faq( array(
						'Will moving files into folders break my existing image URLs?' =>
							'No. PixelVault\'s folders are virtual — a taxonomy over the library rather than a directory structure. Filing an attachment changes where it appears in the admin; the file itself stays at its original upload path, so every published URL keeps working.',
						'Can one file live in more than one folder?' =>
							'Yes, and it is usually a sign the tree needs work rather than a feature to lean on. If a file genuinely belongs in two places, file it in both. If many files do, your top level is probably mixing two different organising ideas.',
						'Should I organise by year?' =>
							'Only below something else. Year is a terrible top level because people do not remember the year, but it is a good second level under a project or campaign.',
						'What about files that are not used anywhere?' =>
							'File them first, decide about deleting them later. Deleting is the only step here that cannot be undone, so it should never be the step you take while you are still learning the shape of your own library.',
					) );
			},
		),
		array(
			'slug'    => 'publish-a-client-press-kit',
			'title'   => 'Publish a client press kit as a download page',
			'date'    => '2026-10-21 10:00:00',
			'excerpt' => 'Stop emailing ZIPs. Put the folder on a page, send one link, and let it stay current on its own.',
			'body'    => function () {
				return pvdemo_a_key( array(
						'A press kit emailed as a ZIP is out of date the moment you send it.',
						'Point a Document Library block at a folder and the page updates itself when the folder changes.',
						'Write the usage terms on the page, not in the covering email nobody keeps.',
						'One link, sent once, is the whole deliverable.',
					) )
					. pvdemo_a_p( 'The usual way a press kit goes out is a ZIP attached to an email. It works '
						. 'exactly once. The moment the logo changes, or a new product shot lands, every copy '
						. 'anyone has downloaded is wrong — and you have no way to reach the people holding them. '
						. 'Journalists keep that ZIP for years. Some of them will still be using the old mark '
						. 'long after you have stopped.' )
					. pvdemo_a_p( 'A page backed by a folder does not have that failure mode. You send a link '
						. 'once. Whatever is in the folder today is what the page shows today.' )

					. pvdemo_a_h( 'Put the files somewhere with a shape' )
					. pvdemo_a_p( 'Start with the folder, not the page. A press kit that is one undifferentiated '
						. 'pile of files makes the journalist do your filing for you, and what they actually want '
						. 'is usually three things: the logo, one good product image, and the facts.' )
					. pvdemo_list( array(
						'<b>Logos</b> — primary and reverse, in the formats people actually place: a vector file and a transparent PNG.',
						'<b>Photography</b> — a small, chosen set. Six strong images beat sixty.',
						'<b>Documents</b> — the release itself, a one-page fact sheet, and the usage terms.',
					) )
					. pvdemo_a_p( 'Three sub-folders is usually right. More than five and you are back to making '
						. 'the reader search.' )
					. pvdemo_a_note( 'Name files the way a stranger would search for them. '
						. '<code>harborline-logo-primary.png</code> survives being downloaded into somebody '
						. 'else\'s cluttered Downloads folder; <code>final_v4_USE-THIS.png</code> does not.' )

					. pvdemo_a_h( 'Build the page from the folder' )
					. pvdemo_a_p( 'Add a Document Library block to a page and point it at the press kit folder. '
						. 'That is the page. The block renders the folder tree, the file list, sizes and types, '
						. 'a search box and a download-all button — and because it reads the folder at render '
						. 'time, nothing about the page needs editing when the folder changes.' )
					. pvdemo_a_p( 'A few settings are worth getting right on a press page specifically:' )
					. pvdemo_list( array(
						'<b>List layout rather than grid</b> — press users scan names and formats, not thumbnails.',
						'<b>Show file size and type</b> — someone on a phone in a venue needs to know what they are about to pull down.',
						'<b>Leave search on</b> — it costs nothing and saves the one person looking for a specific product name.',
					) )
					. pvdemo_a_p( 'You can see this exact setup on the '
						. '<a href="/document-library/">Document Library page</a> of this demo, running live rather '
						. 'than as a screenshot.' )

					. pvdemo_a_h( 'Write the terms on the page' )
					. pvdemo_a_p( 'This is the part that usually gets left in the covering email, which means it '
						. 'is lost the first time the link is forwarded. Put it on the page, above the files, in '
						. 'plain words:' )
					. pvdemo_list( array(
						'Who may use these — press and stockists, or anyone?',
						'What may be changed — can the logo be recoloured or cropped? Usually not.',
						'How long the clearance lasts, if the photography is licensed rather than owned.',
						'One email address for anything not covered.',
					) )
					. pvdemo_a_p( 'Four lines is enough. The point is not to be legally exhaustive; it is that '
						. 'the person about to publish your logo at the wrong colour has already read the sentence '
						. 'telling them not to.' )

					. pvdemo_a_h3( 'If terms differ per file' )
					. pvdemo_a_p( 'Owned photography and licensed photography rarely carry the same clearance. '
						. 'If that is your situation, either split them into separate folders with their own note, '
						. 'or record the terms against each asset so they travel with the file rather than living '
						. 'in a paragraph at the top of a page. The credits and rights features in '
						. '<a href="/pro/#credit-badge">PixelVault Pro</a> exist for that case.' )

					. pvdemo_a_h( 'Keep it current without thinking about it' )
					. pvdemo_a_p( 'The maintenance story is the whole argument for doing it this way. New '
						. 'packaging shot? Upload it to the folder. Old logo retired? Move it out. The page follows, '
						. 'and the link you sent eight months ago is still the right link.' )
					. pvdemo_a_p( 'Two habits make this hold up over time. First, never add a file to the kit that '
						. 'you are not prepared to see published — the kit is not an archive, and anything in it is '
						. 'implicitly cleared. Second, when something is superseded, move it out the same day. '
						. 'A press kit containing both the old and the new mark is worse than one containing '
						. 'neither, because now the reader has to guess.' )

					. pvdemo_a_h( 'When a public page is not the right answer' )
					. pvdemo_a_p( 'Sometimes the kit is under embargo, or it is one client\'s material and not '
						. 'for general release. A public page is the wrong shape for that, and the honest answer '
						. 'is that the free plugin does not solve it — a page is a page, and anyone with the URL '
						. 'can read it.' )
					. pvdemo_a_p( 'That is what expiring share links and the client portal in '
						. '<a href="/pro/#client-portal">Pro</a> are for: the same folder, reached through a link '
						. 'that you can revoke, under the client\'s branding rather than yours.' )

					. pvdemo_a_faq( array(
						'Can visitors download everything at once?' =>
							'Yes. The Document Library block has a download-all button that builds a ZIP of the folder on the fly, so the archive is always made from what is in the folder right now.',
						'Does the page need updating when I add a file?' =>
							'No. The block reads the folder when the page is rendered, so adding, removing or renaming a file in the folder is immediately reflected on the page.',
						'Can I show more than one folder on the same page?' =>
							'With the free plugin, add one block per folder. Pro adds a folder picker to the same block so a single library can span several unrelated folders.',
						'Should the press kit be indexed by search engines?' =>
							'Usually yes — being findable is the point of a press kit. If it should not be, a public page is the wrong tool and you want a share link instead.',
					) );
			},
		),
		array(
			'slug'    => 'moving-folders-from-another-plugin',
			'title'   => 'Moving your folders from another media plugin',
			'date'    => '2026-11-11 09:00:00',
			'excerpt' => 'What the importer reads, what it writes, and why nothing is deleted at the far end.',
			'body'    => function () {
				return pvdemo_a_key( array(
						'The importer reads the other plugin\'s folder taxonomy and recreates the tree.',
						'Nothing is deleted at the far end — both plugins can coexist while you check.',
						'Files never move on disk, so no published URL changes.',
						'Deactivate the old plugin only once you have spot-checked the counts.',
					) )
					. pvdemo_a_p( 'Switching folder plugins sounds like the kind of job that eats a weekend and '
						. 'ends with someone restoring a backup. It mostly is not, and the reason is that almost '
						. 'every media folder plugin for WordPress — PixelVault included — stores its tree the '
						. 'same way: as a taxonomy whose terms are attached to attachments.' )
					. pvdemo_a_p( 'That shared shape is what makes importing possible. The terms have different '
						. 'names and the metadata differs, but the structure is recognisable, so the import is a '
						. 'translation rather than a reconstruction.' )

					. pvdemo_a_h( 'What the importer actually does' )
					. pvdemo_a_p( 'Three things, in order:' )
					. pvdemo_list( array(
						'<b>Reads the source taxonomy.</b> It finds the other plugin\'s folder terms and the parent relationships between them.',
						'<b>Recreates the tree.</b> Each source folder becomes a PixelVault folder with the same name, in the same position under the same parent.',
						'<b>Reattaches the files.</b> Every attachment that was in a source folder is assigned to the matching PixelVault folder.',
					) )
					. pvdemo_a_p( 'What it does <em>not</em> do matters just as much. It does not touch the files '
						. 'on disk. It does not rewrite any URL. It does not delete the source plugin\'s terms, '
						. 'and it does not deactivate the source plugin. When the import finishes, both trees '
						. 'exist side by side and both still work.' )
					. pvdemo_a_note( 'That overlap is deliberate. An import you cannot verify afterwards is an '
						. 'import you have to trust blindly, and nobody should have to trust a migration blindly.' )

					. pvdemo_a_h( 'Before you run it' )
					. pvdemo_a_p( 'Two minutes of preparation saves the awkward conversation later.' )
					. pvdemo_list( array(
						'<b>Take a database backup.</b> The import writes terms and relationships. Files are untouched, but terms are data like any other.',
						'<b>Write down two numbers</b> — how many folders the old plugin shows, and the file count of your largest folder. These are what you will check against afterwards.',
						'<b>Tidy the source first if it needs it.</b> Importing a messy tree gives you a messy tree. It is far quicker to delete the dead branches before the import than after.',
					) )

					. pvdemo_a_h( 'After it runs: what to check' )
					. pvdemo_a_p( 'Do not go straight to deactivating the old plugin. Check three things first, '
						. 'and they take about a minute between them.' )
					. pvdemo_a_h3( 'The folder count' )
					. pvdemo_a_p( 'Compare against the number you wrote down. A mismatch is nearly always one of '
						. 'two harmless things: the source had an empty folder that carried no files, or two '
						. 'source folders had the same name under the same parent and merged into one.' )
					. pvdemo_a_h3( 'The biggest folder' )
					. pvdemo_a_p( 'Open the largest folder and check its count matches. If the big one is right, '
						. 'the mechanism worked, and the small ones follow.' )
					. pvdemo_a_h3( 'A file you can recognise' )
					. pvdemo_a_p( 'Find one specific file you know the location of and confirm it is where it '
						. 'should be. This is the check that catches a tree that imported with the right shape '
						. 'but the wrong attachments — rare, but the one failure a count comparison will not show you.' )

					. pvdemo_a_h( 'Then, and only then, deactivate the old plugin' )
					. pvdemo_a_p( 'Deactivating does not delete anything; the source terms stay in the database '
						. 'until that plugin is uninstalled. So the safe sequence is: import, check, deactivate, '
						. 'live with it for a week, uninstall. If something is wrong, reactivating the old plugin '
						. 'puts you back exactly where you started.' )
					. pvdemo_a_p( 'Resist uninstalling on the same day. The cost of leaving a deactivated plugin '
						. 'in place for a week is nothing; the cost of discovering a gap after the terms are gone '
						. 'is a restore from backup.' )

					. pvdemo_a_h( 'Things that genuinely do not come across' )
					. pvdemo_a_p( 'Being straight about the limits is more useful than a reassuring list.' )
					. pvdemo_list( array(
						'<b>Folder colours and icons.</b> Every plugin stores these differently and there is no sensible mapping. Reassigning them on a dozen top-level folders takes a minute.',
						'<b>Per-folder access rules.</b> Where the source plugin had them, they are its own model and do not translate. Set them again deliberately rather than hoping they carried over.',
						'<b>Anything the source kept outside its taxonomy.</b> If a plugin stored folder assignments in its own custom table rather than as terms, there is nothing standard to read.',
					) )
					. pvdemo_a_p( 'The tree and the file assignments — the part that represents actual work — are '
						. 'what the importer is for. The rest is a few minutes of setup.' )

					. pvdemo_a_h( 'What about posts and pages?' )
					. pvdemo_a_p( 'Most media folder plugins only ever handled attachments, so there is usually '
						. 'nothing to import for content. PixelVault\'s folders work over posts and pages too, '
						. 'which means after the migration you can file content into the same tree — see '
						. '<a href="/content-folders-for-posts-and-pages/">content folders for posts and pages</a>.' )

					. pvdemo_a_faq( array(
						'Will the import change any image URLs?' =>
							'No. Folders are virtual in both the source plugin and PixelVault, so no file moves on disk and no URL changes. Published posts are unaffected.',
						'Can I run the import more than once?' =>
							'Yes. Folders are matched by name and parent, so a second run updates the existing tree rather than creating a duplicate of it.',
						'Do I have to uninstall the old plugin?' =>
							'Not immediately, and you should not. Deactivate it once you have checked the import, then leave it uninstalled-but-present for a week before removing it.',
						'What if the two plugins disagree about where a file belongs?' =>
							'PixelVault\'s assignment is what its own tree shows. The source plugin\'s terms are left intact, so nothing is lost either way while both are installed.',
					) );
			},
		),
		array(
			'slug'    => 'content-folders-for-posts-and-pages',
			'title'   => 'Content folders for your posts and pages',
			'date'    => '2026-12-02 09:00:00',
			'excerpt' => 'The same tree, over the things you write rather than the files you upload — and why categories were never the answer.',
			'body'    => function () {
				return pvdemo_a_key( array(
						'Categories are for readers; folders are for the people maintaining the site.',
						'Folders are admin-only — they change nothing on the front end and add no URLs.',
						'The same tree can cover posts, pages and uploads, so there is one mental model.',
						'Most useful on sites with a few hundred pages and more than one editor.',
					) )
					. pvdemo_a_p( 'Media libraries get all the attention, but on a mature site the page list is '
						. 'usually worse. Four hundred pages in one flat list, sorted by date, filtered by a '
						. 'search box that matches titles only. Finding the landing page for a campaign that ran '
						. 'two years ago means remembering what somebody called it.' )
					. pvdemo_a_p( 'The reflex is to reach for categories. It is the wrong tool, and it is worth '
						. 'being precise about why.' )

					. pvdemo_a_h( 'Categories are for readers, folders are for you' )
					. pvdemo_a_p( 'A category is public. It creates an archive URL, it shows up in feeds, it is '
						. 'indexed, and on most themes it is printed under the post title. That is correct — a '
						. 'category is a statement about what a post is <em>about</em>, aimed at the person '
						. 'reading it.' )
					. pvdemo_a_p( 'The question an editor is asking is different. It is not "what is this about", '
						. 'it is "where does this live and who looks after it". Answering that with a public '
						. 'taxonomy means inventing categories that exist purely for internal bookkeeping, and '
						. 'then hiding them from the theme, excluding them from feeds, and keeping them out of '
						. 'the sitemap. Every one of those is a thing to maintain and a thing to get wrong.' )
					. pvdemo_a_note( 'If you have ever created a category called <code>zz-internal</code> and then '
						. 'spent an afternoon stopping it appearing anywhere, you have met this problem.' )
					. pvdemo_a_p( 'A content folder is the other answer: a structure that exists only in the '
						. 'admin. No archive page, no URL, nothing printed on the front end, nothing in the feed. '
						. 'It cannot leak into the public site because it was never public to begin with.' )

					. pvdemo_a_h( 'One tree over everything' )
					. pvdemo_a_p( 'The real gain is not the page list on its own — it is that the same tree '
						. 'covers uploads, posts and pages. A campaign is one folder containing the landing page, '
						. 'the posts that supported it, and the images it used. You open one branch and the work '
						. 'is there, instead of assembling it from three different screens.' )
					. pvdemo_a_p( 'That matters most when the person looking is not the person who made it. '
						. 'A freelancer returning after six months, or a new editor in their first week, can '
						. 'navigate a tree. Neither can reconstruct your filing conventions from a flat list '
						. 'sorted by date.' )

					. pvdemo_a_h( 'How to structure it' )
					. pvdemo_a_p( 'Content folders reward a flatter tree than media does. Files accumulate '
						. 'endlessly; pages do not. Three to six top-level folders is usually the whole answer.' )
					. pvdemo_list( array(
						'<b>By lifecycle</b> — live, draft, retired. Simple, and it answers the most common question, which is "is this page still real?"',
						'<b>By owner</b> — marketing, support, legal. Good when different teams maintain different parts of the site and need to stay out of each other\'s way.',
						'<b>By campaign or season</b> — natural when most pages have a start and an end date.',
					) )
					. pvdemo_a_p( 'A pattern worth stealing: keep one folder called <b>Retired</b> and move pages '
						. 'into it rather than deleting them. Nobody deletes a page confidently, so in practice '
						. 'old pages stay published forever out of caution. A retired folder gives the cautious '
						. 'answer somewhere to go, and makes the backlog visible enough to deal with later.' )

					. pvdemo_a_h3( 'What not to do' )
					. pvdemo_a_p( 'Do not rebuild your site\'s navigation as a folder tree. The menu already '
						. 'describes the site for readers; duplicating it in the admin gives you two structures '
						. 'to keep in step and no new information. Folders should describe how the work is '
						. '<em>maintained</em>, which is almost never the same shape as how it is browsed.' )

					. pvdemo_a_h( 'Fitting it to an existing site' )
					. pvdemo_a_p( 'You do not need to file everything. Start with the pages people actually go '
						. 'looking for — the ones that generate "where is…" messages — and leave the rest '
						. 'unfiled. An unfiled page behaves exactly as it does today, so a partial tree costs '
						. 'nothing and still removes most of the pain.' )
					. pvdemo_a_p( 'The same bulk approach from '
						. '<a href="/organise-10000-media-files/">organising a large media library</a> applies '
						. 'here: filter the list, select a class of page, assign the lot in one action. Pages are '
						. 'fewer and better named than files, so this usually takes minutes rather than an afternoon.' )

					. pvdemo_a_h( 'When it is not worth it' )
					. pvdemo_a_p( 'On a site with thirty pages and one editor, this solves a problem you do not '
						. 'have. The flat list is short enough to read, and you wrote all of it. Content folders '
						. 'start paying for themselves somewhere around a few hundred pages, or as soon as there '
						. 'is more than one person maintaining them — whichever arrives first.' )

					. pvdemo_a_faq( array(
						'Do content folders appear on the front end?' =>
							'No. They are admin-only: no archive URL, nothing in feeds or sitemaps, and nothing printed by the theme. The front end is unchanged.',
						'Can I use folders and categories together?' =>
							'Yes, and that is the intended use. Categories describe a post for readers; folders describe where it sits for the people maintaining the site. They answer different questions and do not conflict.',
						'Does filing a page change its URL?' =>
							'No. Folders do not affect permalinks, menus or hierarchy. A page\'s URL is unchanged whether it is filed or not.',
						'Can posts and attachments share the same folder?' =>
							'Folders are kept per content type, so a post folder and an attachment folder are separate even when they have the same name. In practice that is what you want — the campaign\'s pages and the campaign\'s images are different lists.',
					) );
			},
		),
	);
}

/** Create or update every article. */
function pvdemo_build_articles() {
	$images = pvdemo_article_images();
	$index  = get_option( PVDEMO_INDEX, array() );

	foreach ( pvdemo_articles() as $article ) {
		$thumb = 0;

		if ( isset( $images[ $article['slug'] ] ) ) {
			$img  = $images[ $article['slug'] ];
			$path = PVDEMO_DIR . 'assets/' . $img['file'];

			if ( file_exists( $path ) ) {
				$thumb = pvdemo_sideload(
					$path,
					'a-' . md5( $img['file'] . '|' . md5_file( $path ) ),
					$article['title'],
					$img['alt'],
					0
				);
			} else {
				pvdemo_log( 'missing article image: ' . $img['file'] );
			}
		}

		$body = call_user_func( $article['body'] );

		pvdemo_upsert( $article['slug'], $article['title'], $body, array(
			'type'    => 'post',
			'excerpt' => $article['excerpt'],
			'date'    => $article['date'],
			'thumb'   => $thumb,
		) );
	}

	pvdemo_log( sprintf( '%d articles ready', count( pvdemo_articles() ) ) );
}

/**
 * Pull an on-this-page contents list out of a rendered article.
 *
 * Built from the H2s the article already emits rather than declared twice, so
 * the list cannot drift away from the headings it points at.
 *
 * @param string $html Rendered post content.
 * @return string Markup, or '' when there are too few headings to be worth it.
 */
function pvdemo_article_toc( string $html ): string {
	if ( ! preg_match_all( '#<h2[^>]*id="([^"]+)"[^>]*>(.*?)</h2>#is', $html, $m, PREG_SET_ORDER ) ) {
		return '';
	}

	// Two headings is a list of two things, not a table of contents.
	if ( count( $m ) < 3 ) {
		return '';
	}

	$items = '';
	foreach ( $m as $h ) {
		$items .= '<li><a href="#' . esc_attr( $h[1] ) . '">' . wp_strip_all_tags( $h[2] ) . '</a></li>';
	}

	// --side, not plain .pvd-toc: the docs page's TOC uses the same class at
	// two columns across the full width, which squeezes this one into a
	// 90px-wide sidebar when it inherits that.
	return '<nav class="pvd-toc pvd-toc--side" aria-label="' . esc_attr__( 'On this page', 'pixelvault-demo' ) . '">'
		. '<p class="pvd-toc__tag">' . esc_html__( 'On this page', 'pixelvault-demo' ) . '</p>'
		. '<ol>' . $items . '</ol></nav>';
}

/**
 * Reading time in whole minutes.
 *
 * Rounded up and never zero — "0 min read" is worse than no estimate at all.
 */
function pvdemo_read_minutes( string $html ): int {
	$words = str_word_count( wp_strip_all_tags( $html ) );

	return max( 1, (int) ceil( $words / 220 ) );
}
