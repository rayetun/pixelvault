<?php
/**
 * Remove everything seed.php wrote. Safe to run twice; safe to run if seed.php
 * died part way, because it works from the _pvbench tag, not from the option.
 */
$root = getenv( 'WP_ROOT' ) ?: ( $argv[1] ?? '' );
if ( ! $root || ! file_exists( rtrim( $root, '/\\' ) . '/wp-load.php' ) ) {
	fwrite( STDERR, "set WP_ROOT, or pass the WordPress root as the first argument\n" );
	exit( 1 );
}
require rtrim( $root, '/\\' ) . '/wp-load.php';
global $wpdb;

const TAG = '_pvbench';
const OPT = 'pvbench_state';

$tax   = RayetunMediaNest_Taxonomy::TAXONOMY;
$state = get_option( OPT );

$ids = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT post_id FROM $wpdb->postmeta WHERE meta_key = %s", TAG ) );
echo 'tagged posts: ', count( $ids ), "\n";

$chunks = array_chunk( array_map( 'intval', $ids ), 500 );
foreach ( $chunks as $c ) {
	$ph = implode( ',', array_fill( 0, count( $c ), '%d' ) );
	$wpdb->query( $wpdb->prepare( "DELETE FROM $wpdb->term_relationships WHERE object_id IN ($ph)", $c ) ); // phpcs:ignore
	$wpdb->query( $wpdb->prepare( "DELETE FROM $wpdb->postmeta WHERE post_id IN ($ph)", $c ) ); // phpcs:ignore
	$wpdb->query( $wpdb->prepare( "DELETE FROM $wpdb->posts WHERE ID IN ($ph)", $c ) ); // phpcs:ignore
}
echo "posts, meta and relationships deleted\n";

// The bench folders go too: they were created by this benchmark, not by the user.
if ( $state && ! empty( $state['terms'] ) ) {
	foreach ( array_reverse( array_map( 'intval', $state['terms'] ) ) as $tid ) {
		$term = get_term( $tid, $tax );
		if ( $term && ! is_wp_error( $term ) && 0 === strpos( $term->name, 'Bench ' ) ) {
			wp_delete_term( $tid, $tax );
		} elseif ( $term && ! is_wp_error( $term ) && 0 === strpos( $term->name, 'Sub ' ) ) {
			wp_delete_term( $tid, $tax );
		} elseif ( $term && ! is_wp_error( $term ) && 'Deep' === $term->name ) {
			wp_delete_term( $tid, $tax );
		}
	}
	// The plugin keeps its own folder row table in step with the taxonomy.
	$wpdb->query( $wpdb->prepare(
		"DELETE FROM {$wpdb->prefix}rayetun_medianest_folders WHERE term_id NOT IN (SELECT term_id FROM $wpdb->term_taxonomy WHERE taxonomy = %s)", $tax ) ); // phpcs:ignore
}

// Any stragglers the tag missed.
$left = $wpdb->get_col( "SELECT ID FROM $wpdb->posts WHERE post_name LIKE 'pvbench-%' OR post_title LIKE 'Bench %'" );
foreach ( $left as $id ) { wp_delete_post( (int) $id, true ); }
echo 'stragglers removed: ', count( $left ), "\n";

delete_option( OPT );
if ( class_exists( 'RayetunMediaNest_Counts' ) )        { RayetunMediaNest_Counts::flush_counts(); }
if ( class_exists( 'RayetunMediaNest_Smart_Folders' ) ) { wp_cache_flush(); }
wp_cache_flush();

printf( "attachments now: %d\n", (int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->posts WHERE post_type='attachment' AND post_status='inherit'" ) );
printf( "folders now: %d\n", (int) wp_count_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) ) );
printf( "rows still tagged: %d\n", (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $wpdb->postmeta WHERE meta_key = %s", TAG ) ) );
