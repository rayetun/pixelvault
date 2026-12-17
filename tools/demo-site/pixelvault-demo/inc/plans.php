<?php
/**
 * Pricing — the single source of truth.
 *
 * Every price shown anywhere on the demo site comes from this function. Do
 * NOT write a figure into page copy, an article, or a heading: a price that
 * appears in two places goes stale in one of them.
 *
 * Verified against the live Freemius checkout on 17 December 2026.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

/**
 * The Pro tiers, in display order.
 *
 * @return array<int, array<string, mixed>>
 */
function pvdemo_plans(): array {
	return array(
		array(
			'key'      => 'single',
			'name'     => __( 'Single Site', 'pixelvault-demo' ),
			'licenses' => 1,
			'price'    => '$29.99',
			'period'   => __( 'a year', 'pixelvault-demo' ),
			'blurb'    => __( 'One site. Every Pro feature, nothing held back.', 'pixelvault-demo' ),
			'best'     => false,
		),
		array(
			'key'      => 'five',
			'name'     => __( '5 Sites', 'pixelvault-demo' ),
			'licenses' => 5,
			'price'    => '$99.99',
			'period'   => __( 'a year', 'pixelvault-demo' ),
			'blurb'    => __( 'For a studio running a handful of client sites.', 'pixelvault-demo' ),
			'best'     => true,
		),
		array(
			'key'      => 'twenty',
			'name'     => __( '20 Sites', 'pixelvault-demo' ),
			'licenses' => 20,
			'price'    => '$299.99',
			'period'   => __( 'a year', 'pixelvault-demo' ),
			'blurb'    => __( 'For an agency with a roster.', 'pixelvault-demo' ),
			'best'     => false,
		),
	);
}

/**
 * The free tier, shown alongside the paid ones so the comparison is honest.
 */
function pvdemo_free_plan(): array {
	return array(
		'key'   => 'free',
		'name'  => __( 'PixelVault', 'pixelvault-demo' ),
		'price' => __( 'Free', 'pixelvault-demo' ),
		'blurb' => __( 'Folders, the Document Library and Gallery blocks, importing, bulk tools. No trial timer.', 'pixelvault-demo' ),
		'url'   => PVDEMO_WPORG,
	);
}

/**
 * Things that are true of every paid tier. Stated once, shown once.
 */
function pvdemo_plan_notes(): array {
	return array(
		__( 'A lifetime licence is available at checkout instead of renewing.', 'pixelvault-demo' ),
		__( 'Seven-day refund, no questions asked.', 'pixelvault-demo' ),
		__( 'Pro is an add-on: the free plugin keeps working if a licence lapses.', 'pixelvault-demo' ),
	);
}
