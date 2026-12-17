<?php
require_once '/wordpress/wp-load.php';

/* PixelVault preview seed, part two: Content Folders.

   This has to be a separate Playground step. The folder taxonomy is only
   registered for posts and pages when
   `rayetun_medianest_content_folders` is already set at `init`, and part one
   sets that option during its own request - so the terms can only be created
   on the next one. Best-effort and idempotent, like part one: never fatal. */
if ( get_option( 'pixelvault_preview_content_seeded' ) ) { return; }
if ( ! class_exists( 'RayetunMediaNest_Folder_Service' ) ) { return; }
if ( ! class_exists( 'RayetunMediaNest_Taxonomy' ) ) { return; }

$tax = RayetunMediaNest_Taxonomy::TAXONOMY;
if ( ! is_object_in_taxonomy( 'post', $tax ) ) { return; }

$images = get_option( 'pixelvault_preview_images', array() );
if ( ! is_array( $images ) ) { $images = array(); }

function pv_prev_cfolder( $name, $parent, $post_type, $color ) {
	$id = RayetunMediaNest_Folder_Service::ensure_folder( $name, (int) $parent, $post_type );
	if ( is_wp_error( $id ) || ! $id ) { return 0; }
	/* Part one's helpers ran in an earlier request, so set the colour here. */
	global $wpdb;
	if ( class_exists( 'RayetunMediaNest_DB' ) && method_exists( 'RayetunMediaNest_DB', 'get_table' ) ) {
		$wpdb->update( RayetunMediaNest_DB::get_table(), array( 'color' => $color ), array( 'term_id' => (int) $id ) );
	}
	return (int) $id;
}

/* ---- Folder trees for posts and for pages ---- */
$p_blog    = pv_prev_cfolder( 'Blog',           0,        'post', '#4f46e5' );
$p_updates = pv_prev_cfolder( 'Product Updates', $p_blog, 'post', '#6366f1' );
$p_guides  = pv_prev_cfolder( 'Guides',          $p_blog, 'post', '#818cf8' );
$p_cases   = pv_prev_cfolder( 'Case Studies',    $p_blog, 'post', '#0ea5e9' );

$g_site    = pv_prev_cfolder( 'Site Pages',     0,        'page', '#059669' );
$g_landing = pv_prev_cfolder( 'Landing Pages',  $g_site,  'page', '#10b981' );

/* ---- Posts and pages ----
   The organisations and people below are invented. */
function pv_prev_post( $type, $title, $slug, $body, $folder, $thumb_id ) {
	$found = get_page_by_path( $slug, OBJECT, $type );
	if ( $found ) { return (int) $found->ID; }
	$id = wp_insert_post( array(
		'post_type'    => $type,
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_status'  => 'publish',
		'post_content' => '<!-- wp:paragraph --><p>' . $body . '</p><!-- /wp:paragraph -->',
	) );
	if ( is_wp_error( $id ) || ! $id ) { return 0; }
	if ( $folder ) {
		wp_set_object_terms( (int) $id, array( (int) $folder ), RayetunMediaNest_Taxonomy::TAXONOMY, false );
	}
	if ( $thumb_id ) { set_post_thumbnail( (int) $id, (int) $thumb_id ); }
	return (int) $id;
}

function pv_prev_img_id( $images, $key ) {
	return isset( $images[ $key ] ) ? (int) $images[ $key ] : 0;
}

$posts = array(
	array( 'Introducing the spring collection', 'introducing-the-spring-collection', $p_updates, 'spring-keyvisual',
		'The spring range is live. Every photograph, banner and email header for it lives in one folder, so the whole campaign can be handed over in a single ZIP.' ),
	array( 'What changed in this release', 'what-changed-in-this-release', $p_updates, 'blog-cover-01',
		'Folder colours, faster counts and a tidier bulk alt-text pass. Nothing moved on disk and no URL changed.' ),
	array( 'How we photograph every product', 'how-we-photograph-every-product', $p_guides, 'studio-01',
		'A short walk through the studio setup: one backdrop, two lights, and a naming scheme that survives being filed three folders deep.' ),
	array( 'Five ways to organise a media library', 'five-ways-to-organise-a-media-library', $p_guides, 'brand-cover-art',
		'By client, by campaign, by file type, by date, or by whoever has to find it again in a year. Most libraries end up using two of these at once.' ),
	array( 'Northwind Traders: a case study', 'northwind-traders-a-case-study', $p_cases, 'northwind-storefront',
		'Northwind Traders had eleven thousand unsorted attachments. Sorting them into folders took an afternoon, and nothing on the live site changed while it happened.' ),
	array( 'Behind the scenes at the studio', 'behind-the-scenes-at-the-studio', $p_blog, 'lifestyle-01',
		'A day of shooting, from the first setup to the last file landing in the Lifestyle folder.' ),
);
foreach ( $posts as $p ) {
	pv_prev_post( 'post', $p[0], $p[1], $p[4], $p[2], pv_prev_img_id( $images, $p[3] ) );
}

$pages = array(
	array( 'About', 'about', $g_site, 'hero-about',
		'An invented studio, used here to show what PixelVault looks like with real content in it.' ),
	array( 'Services', 'services', $g_site, 'hero-home',
		'Photography, brand design and campaign production - the sort of work that fills a media library quickly.' ),
	array( 'Spring campaign', 'spring-campaign', $g_landing, 'spring-tile',
		'A landing page for the spring range, filed in the same folder tree as the posts and the images it uses.' ),
	array( 'Contact', 'contact', $g_site, 'website-og-image',
		'Write to hello@example.com. This is a demo site, so nothing sent from it goes anywhere.' ),
);
foreach ( $pages as $p ) {
	pv_prev_post( 'page', $p[0], $p[1], $p[4], $p[2], pv_prev_img_id( $images, $p[3] ) );
}

/* WordPress's own placeholders would sit unfiled at the top of both lists. */
foreach ( array( get_page_by_path( 'sample-page', OBJECT, 'page' ), get_page_by_path( 'hello-world', OBJECT, 'post' ) ) as $placeholder ) {
	if ( $placeholder ) { wp_trash_post( (int) $placeholder->ID ); }
}

if ( class_exists( 'RayetunMediaNest_Counts' ) && method_exists( 'RayetunMediaNest_Counts', 'flush_counts' ) ) {
	RayetunMediaNest_Counts::flush_counts();
}

update_option( 'pixelvault_preview_content_seeded', 1 );
