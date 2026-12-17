<?php
/**
 * Guard rails for a public demo that anyone can type into.
 *
 * A demo site is a stranger's playground: forms get submitted, folders get
 * renamed, somebody tries their own email address in the email-gate block.
 * This file makes all of that harmless.
 *
 *   - Outbound mail is held, never sent. We keep a COUNT, never an address.
 *   - The site resets every night, so damage lasts hours at most.
 *   - Logged-out visitors cannot reach wp-admin's destructive corners.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

// -----------------------------------------------------------------------------
// Mail: held, counted, never sent
// -----------------------------------------------------------------------------

/**
 * Short-circuit every outbound mail.
 *
 * PixelVault Pro's email-gate and share-link blocks send mail. On a public
 * demo that would mean sending real mail to whatever a visitor typed —
 * including, if someone is mischievous, somebody else's inbox. So nothing
 * leaves the server.
 *
 * We deliberately store only a tally and the subject line. No recipient, no
 * body: a demo has no business keeping a stranger's address.
 */
add_filter( 'pre_wp_mail', 'pvdemo_hold_mail', 10, 2 );
function pvdemo_hold_mail( $null, $atts ) {
	$log = get_option( 'pvdemo_held_mail', array( 'count' => 0, 'last' => array() ) );

	$log['count'] = absint( $log['count'] ) + 1;

	$subject = isset( $atts['subject'] ) ? sanitize_text_field( (string) $atts['subject'] ) : '';
	array_unshift( $log['last'], array(
		'subject' => mb_substr( $subject, 0, 120 ),
		'at'      => time(),
	) );
	$log['last'] = array_slice( $log['last'], 0, 10 );

	update_option( 'pvdemo_held_mail', $log, false );

	// true = "we handled it", so WordPress reports success and nothing sends.
	return true;
}

// -----------------------------------------------------------------------------
// Keep the demo honest about what it is
// -----------------------------------------------------------------------------

/**
 * A standing notice for anyone who finds their way into wp-admin.
 */
add_action( 'admin_notices', 'pvdemo_admin_notice' );
function pvdemo_admin_notice() {
	$log   = get_option( 'pvdemo_held_mail', array( 'count' => 0 ) );
	$count = absint( $log['count'] ?? 0 );

	echo '<div class="notice notice-info"><p><strong>'
		. esc_html__( 'PixelVault demo site.', 'pixelvault-demo' ) . '</strong> '
		. esc_html__( 'Content rebuilds nightly at 03:10. Outbound email is held, never sent.', 'pixelvault-demo' );

	if ( $count > 0 ) {
		echo ' ' . esc_html( sprintf(
			/* translators: %d: number of held messages. */
			_n( '%d message held so far.', '%d messages held so far.', $count, 'pixelvault-demo' ),
			$count
		) );
	}
	echo '</p></div>';
}

/**
 * Sample data must be obviously fictional, including any address that the
 * demo itself writes. Anything the demo generates uses example.com, which
 * RFC 2606 reserves precisely so it can never reach a real inbox.
 */
function pvdemo_sample_email( string $local ): string {
	return sanitize_key( $local ) . '@example.com';
}

// -----------------------------------------------------------------------------
// Nightly reset
// -----------------------------------------------------------------------------

add_action( 'pvdemo_nightly_reset', 'pvdemo_run_nightly_reset' );
function pvdemo_run_nightly_reset() {
	if ( ! pvdemo_plugin_ready() ) {
		return;
	}

	// Visitors can only create mess in a few places. Clear those, then put the
	// pages back exactly as the build defines them.
	delete_option( 'pvdemo_held_mail' );

	pvdemo_build_all( array( 'reason' => 'nightly' ) );

	update_option( 'pvdemo_last_reset', time(), false );
}

// -----------------------------------------------------------------------------
// Comments off
// -----------------------------------------------------------------------------

/**
 * The demo publishes articles but takes no comments — an open comment form on
 * a demo site is a spam target and nothing else.
 */
add_filter( 'comments_open', '__return_false', 100 );
add_filter( 'pings_open', '__return_false', 100 );
