<?php
/**
 * Seed a 10,000-file media library on pinspot-dev so the readme's performance
 * claim can be measured instead of asserted. Every row it writes is tagged, and
 * cleanup.php removes exactly those.
 */
$root = getenv( 'WP_ROOT' ) ?: ( $argv[1] ?? '' );
if ( ! $root || ! file_exists( rtrim( $root, '/\\' ) . '/wp-load.php' ) ) {
	fwrite( STDERR, "set WP_ROOT, or pass the WordPress root as the first argument\n" );
	exit( 1 );
}
require rtrim( $root, '/\\' ) . '/wp-load.php';
global $wpdb;

const N       = 10000;
const TAG     = '_pvbench';
const OPT     = 'pvbench_state';
const FOLDERS = 30;

if ( get_option( OPT ) ) {
	echo "already seeded - run cleanup.php first\n";
	exit( 1 );
}

$tax      = RayetunMediaNest_Taxonomy::TAXONOMY;
$size_key = RayetunMediaNest_Smart_Folders::FILESIZE_KEY;
$t0       = microtime( true );

/* ---- folders: 30 terms, three levels deep, like a real library ---- */
$svc   = new RayetunMediaNest_Folder_Service();
$terms = array();
$tops  = array( 'Bench Brand', 'Bench Marketing', 'Bench Products', 'Bench Clients', 'Bench Site' );
foreach ( $tops as $t ) {
	$id      = $svc->ensure_folder( $t );
	$terms[] = $id;
	for ( $i = 1; $i <= 3; $i++ ) {
		$sub     = $svc->ensure_folder( $t . ' / Sub ' . $i, $id );
		$terms[] = $sub;
		if ( 1 === $i ) {
			$terms[] = $svc->ensure_folder( $t . ' / Sub 1 / Deep', $sub );
		}
	}
}
$terms = array_values( array_filter( array_map( 'intval', $terms ) ) );
echo 'folders created: ', count( $terms ), "\n";

$ttids = array();
foreach ( $terms as $tid ) {
	$tt = $wpdb->get_var( $wpdb->prepare(
		"SELECT term_taxonomy_id FROM $wpdb->term_taxonomy WHERE term_id = %d AND taxonomy = %s", $tid, $tax ) );
	if ( $tt ) { $ttids[ $tid ] = (int) $tt; }
}

/* ---- a few real posts to be parents, so "Unused" has something to exclude ---- */
$parents = array();
for ( $i = 0; $i < 40; $i++ ) {
	$pid = wp_insert_post( array(
		'post_title'  => 'Bench host ' . $i,
		'post_status' => 'publish',
		'post_type'   => 'post',
	) );
	if ( $pid ) { add_post_meta( $pid, TAG, 1 ); $parents[] = $pid; }
}

$max_before = (int) $wpdb->get_var( "SELECT MAX(ID) FROM $wpdb->posts" );

/* ---- attachments, in bulk: 10,000 wp_insert_attachment calls would take
        many minutes and the rows are what the queries actually read ---- */
$mimes = array(
	array( 'image/jpeg', 'jpg' ), array( 'image/jpeg', 'jpg' ), array( 'image/jpeg', 'jpg' ),
	array( 'image/png', 'png' ), array( 'image/webp', 'webp' ),
	array( 'application/pdf', 'pdf' ), array( 'application/zip', 'zip' ), array( 'text/csv', 'csv' ),
);
$now  = current_time( 'mysql' );
$gmt  = current_time( 'mysql', 1 );
$rows = array();
for ( $i = 0; $i < N; $i++ ) {
	$m    = $mimes[ $i % count( $mimes ) ];
	$slug = 'pvbench-' . $i;
	// Spread upload dates over two years so the Recent filter is not all or nothing.
	$days = (int) ( $i / 14 );
	$d    = gmdate( 'Y-m-d H:i:s', strtotime( $gmt ) - $days * DAY_IN_SECONDS );
	$par  = ( 0 === $i % 5 ) ? $parents[ $i % count( $parents ) ] : 0;
	// post_mime_type matters: the Missing Alt Text filter scopes to images, so
	// leaving it empty measures that query against an empty result set.
	$rows[] = $wpdb->prepare(
		'(%d,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%d,%s)',
		1, $d, $d, '', 'Bench asset ' . $i, '', 'inherit', 'closed', 'closed',
		$slug, $d, $d, 'attachment', $par, $m[0]
	);
	if ( count( $rows ) >= 500 ) {
		$wpdb->query( "INSERT INTO $wpdb->posts (post_author,post_date,post_date_gmt,post_content,post_title,post_excerpt,post_status,comment_status,ping_status,post_name,post_modified,post_modified_gmt,post_type,post_parent,post_mime_type) VALUES " . implode( ',', $rows ) ); // phpcs:ignore
		$rows = array();
	}
}
if ( $rows ) {
	$wpdb->query( "INSERT INTO $wpdb->posts (post_author,post_date,post_date_gmt,post_content,post_title,post_excerpt,post_status,comment_status,ping_status,post_name,post_modified,post_modified_gmt,post_type,post_parent,post_mime_type) VALUES " . implode( ',', $rows ) ); // phpcs:ignore
}
$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_type='attachment' AND ID > %d ORDER BY ID", $max_before ) );
echo 'attachments inserted: ', count( $ids ), "\n";

/* ---- meta: every file has a path and a cached size; most images have alt ---- */
$meta = array();
$flush_meta = function () use ( &$meta, $wpdb ) {
	if ( ! $meta ) { return; }
	$wpdb->query( "INSERT INTO $wpdb->postmeta (post_id,meta_key,meta_value) VALUES " . implode( ',', $meta ) ); // phpcs:ignore
	$meta = array();
};
foreach ( $ids as $k => $id ) {
	$id = (int) $id;
	$m  = $mimes[ $k % count( $mimes ) ];
	$meta[] = $wpdb->prepare( '(%d,%s,%s)', $id, '_wp_attached_file', '2026/01/pvbench-' . $k . '.' . $m[1] );
	// 1 in 9 over the 1 MB Large Files threshold.
	$bytes  = ( 0 === $k % 9 ) ? wp_rand( 1100000, 6000000 ) : wp_rand( 14000, 900000 );
	$meta[] = $wpdb->prepare( '(%d,%s,%s)', $id, $size_key, (string) $bytes );
	if ( 0 !== $k % 3 ) {
		$meta[] = $wpdb->prepare( '(%d,%s,%s)', $id, '_wp_attachment_image_alt', 'Bench alt text ' . $k );
	}
	$meta[] = $wpdb->prepare( '(%d,%s,%s)', $id, TAG, '1' );
	if ( count( $meta ) >= 1000 ) { $flush_meta(); }
}
$flush_meta();
echo "meta written\n";

/* ---- file them: everything in one folder, 1 in 7 in a second ---- */
$rel = array();
$flush_rel = function () use ( &$rel, $wpdb ) {
	if ( ! $rel ) { return; }
	$wpdb->query( "INSERT IGNORE INTO $wpdb->term_relationships (object_id,term_taxonomy_id,term_order) VALUES " . implode( ',', $rel ) ); // phpcs:ignore
	$rel = array();
};
$tt_list = array_values( $ttids );
foreach ( $ids as $k => $id ) {
	// 1 in 25 left unfiled, so Uncategorized is not zero.
	if ( 0 === $k % 25 ) { continue; }
	$rel[] = $wpdb->prepare( '(%d,%d,%d)', (int) $id, $tt_list[ $k % count( $tt_list ) ], 0 );
	if ( 0 === $k % 7 ) {
		$rel[] = $wpdb->prepare( '(%d,%d,%d)', (int) $id, $tt_list[ ( $k + 5 ) % count( $tt_list ) ], 0 );
	}
	if ( count( $rel ) >= 1000 ) { $flush_rel(); }
}
$flush_rel();
foreach ( $ttids as $tt ) {
	$wpdb->query( $wpdb->prepare( "UPDATE $wpdb->term_taxonomy SET count = (SELECT COUNT(*) FROM $wpdb->term_relationships WHERE term_taxonomy_id = %d) WHERE term_taxonomy_id = %d", $tt, $tt ) ); // phpcs:ignore
}
echo "filed into folders\n";

update_option( OPT, array( 'max_before' => $max_before, 'terms' => $terms, 'parents' => $parents ), false );
wp_cache_flush();
printf( "seeded in %.1f s\n", microtime( true ) - $t0 );
printf( "attachments now: %d\n", (int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->posts WHERE post_type='attachment' AND post_status='inherit'" ) );
