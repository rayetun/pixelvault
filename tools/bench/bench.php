<?php
/**
 * Time the code paths the readme makes a claim about, on the seeded library.
 * Every run starts from a flushed cache, so these are computed numbers and not
 * cache hits. The first run of each is reported separately: it pays for the
 * InnoDB buffer pool warming up, which a running site has already paid.
 */
$root = getenv( 'WP_ROOT' ) ?: ( $argv[1] ?? '' );
if ( ! $root || ! file_exists( rtrim( $root, '/\\' ) . '/wp-load.php' ) ) {
	fwrite( STDERR, "set WP_ROOT, or pass the WordPress root as the first argument\n" );
	exit( 1 );
}
require rtrim( $root, '/\\' ) . '/wp-load.php';
global $wpdb;

wp_set_current_user( 1 );
if ( ! current_user_can( 'upload_files' ) ) {
	$u = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
	if ( $u ) { wp_set_current_user( $u[0]->ID ); }
}
echo 'user can upload_files: ', ( current_user_can( 'upload_files' ) ? 'yes' : 'no' ), "\n";

$tax   = RayetunMediaNest_Taxonomy::TAXONOMY;
$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->posts WHERE post_type='attachment' AND post_status='inherit'" );
$folders = (int) wp_count_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
printf( "library: %d attachments, %d folders\n", $total, $folders );
printf( "postmeta rows: %d, term relationships: %d\n",
	(int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->postmeta" ),
	(int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->term_relationships" ) );

// The fullest bench folder, so the grid query is not measured on a near-empty one.
$big = (int) $wpdb->get_var( $wpdb->prepare(
	"SELECT tt.term_id FROM $wpdb->term_taxonomy tt WHERE tt.taxonomy = %s ORDER BY tt.count DESC LIMIT 1", $tax ) );
$big_n = (int) $wpdb->get_var( $wpdb->prepare(
	"SELECT count FROM $wpdb->term_taxonomy WHERE term_id = %d AND taxonomy = %s", $big, $tax ) );
printf( "busiest folder: term %d with %d files\n\n", $big, $big_n );

function flush_all() {
	wp_cache_flush();
	if ( class_exists( 'RayetunMediaNest_Counts' ) ) { RayetunMediaNest_Counts::flush_counts(); }
	if ( class_exists( 'RayetunMediaNest_Smart_Folders' ) ) { RayetunMediaNest_Smart_Folders::flush_counts(); }
}

/** Run $fn $n times from a cold cache; return [first, median, min, max, queries]. */
function bench( callable $fn, int $n = 9 ) {
	global $wpdb;
	$ms = array(); $q = 0;
	for ( $i = 0; $i < $n; $i++ ) {
		flush_all();
		$qb = $wpdb->num_queries;
		$t  = microtime( true );
		$fn();
		$ms[] = ( microtime( true ) - $t ) * 1000;
		if ( 0 === $i ) { $q = $wpdb->num_queries - $qb; }
	}
	$first = $ms[0];
	$rest  = array_slice( $ms, 1 );
	sort( $rest );
	$mid = (int) floor( count( $rest ) / 2 );
	$med = ( 0 === count( $rest ) % 2 )
		? ( $rest[ $mid - 1 ] + $rest[ $mid ] ) / 2
		: $rest[ $mid ];
	return array( $first, $med, min( $rest ), max( $rest ), $q );
}

function grid( array $extra ) {
	$args = array_merge( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 40,
		'paged'          => 1,
	), $extra );
	// The real entry point: core's query-attachments AJAX passes its args here.
	$args = RayetunMediaNest_Query::filter_ajax_query( $args );
	$q = new WP_Query( $args );
	return $q->post_count;
}

$cases = array(
	'Sidebar counts (every folder + totals)' => function () { RayetunMediaNest_Counts::get_counts(); },
	'Smart-filter counts (all four)'         => function () { RayetunMediaNest_Smart_Folders::get_all_counts(); },
	'Grid: open a folder'                    => function () use ( $big ) { grid( array( 'rayetun_medianest_folder' => (string) $big ) ); },
	'Grid: Missing Alt Text'                 => function () { grid( array( 'rayetun_medianest_folder' => 'smart:missing_alt' ) ); },
	'Grid: Unused Images'                    => function () { grid( array( 'rayetun_medianest_folder' => 'smart:unused' ) ); },
	'Grid: Large Files'                      => function () { grid( array( 'rayetun_medianest_folder' => 'smart:large' ) ); },
	'Grid: Recent Uploads'                   => function () { grid( array( 'rayetun_medianest_folder' => 'smart:recent' ) ); },
	'Grid: All Files (no filter)'            => function () { grid( array() ); },
);

printf( "%-40s %9s %9s %9s %9s %4s\n", '', 'cold ms', 'median', 'min', 'max', 'SQL' );
foreach ( $cases as $label => $fn ) {
	list( $first, $med, $lo, $hi, $q ) = bench( $fn );
	printf( "%-40s %9.1f %9.1f %9.1f %9.1f %4d\n", $label, $first, $med, $lo, $hi, $q );
}

echo "\nsanity - rows each filter actually matches:\n";
foreach ( array( 'missing_alt', 'unused', 'large', 'recent' ) as $t ) {
	flush_all();
	$args = RayetunMediaNest_Smart_Folders::apply_query_args(
		array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 1, 'fields' => 'ids' ), $t );
	$q = new WP_Query( $args );
	printf( "  %-12s %d\n", $t, (int) $q->found_posts );
}
flush_all();
$c = RayetunMediaNest_Counts::get_counts();
printf( "  %-12s %d\n", 'total', (int) $c['total'] );
printf( "  %-12s %d\n", 'uncategorized', (int) $c['uncategorized'] );
echo "\nMySQL: ", $wpdb->get_var( 'SELECT VERSION()' ), "  PHP ", PHP_VERSION, "  WP ", get_bloginfo( 'version' ), "\n";
