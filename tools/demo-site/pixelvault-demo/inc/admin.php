<?php
/**
 * The control panel: one screen, three buttons, and the build log.
 *
 * "Rebuild pages only" is the one used most. It skips the file import, which
 * is the slow half, so a copy change goes live in a second or two.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'pvdemo_admin_menu' );
function pvdemo_admin_menu() {
	add_menu_page(
		__( 'Demo Site', 'pixelvault-demo' ),
		__( 'Demo Site', 'pixelvault-demo' ),
		'manage_options',
		'pvdemo',
		'pvdemo_admin_page',
		'dashicons-portfolio',
		58
	);
}

add_action( 'admin_post_pvdemo_action', 'pvdemo_handle_action' );
function pvdemo_handle_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to rebuild the demo.', 'pixelvault-demo' ) );
	}

	check_admin_referer( 'pvdemo_action' );

	$what = isset( $_POST['what'] ) ? sanitize_key( wp_unslash( $_POST['what'] ) ) : '';

	switch ( $what ) {
		case 'pages':
			pvdemo_build_all( array( 'pages_only' => true, 'reason' => 'pages only' ) );
			break;

		case 'full':
			pvdemo_build_all( array( 'reason' => 'full rebuild' ) );
			break;

		case 'stock':
			pvdemo_remove_stock_content();
			break;
	}

	wp_safe_redirect( add_query_arg( 'done', $what, admin_url( 'admin.php?page=pvdemo' ) ) );
	exit;
}

function pvdemo_admin_page() {
	$log       = (array) get_option( 'pvdemo_build_log', array() );
	$last      = (int) get_option( 'pvdemo_last_build', 0 );
	$held      = (array) get_option( 'pvdemo_held_mail', array( 'count' => 0 ) );
	$next_cron = wp_next_scheduled( 'pvdemo_nightly_reset' );

	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'PixelVault demo site', 'pixelvault-demo' ); ?></h1>

		<?php if ( ! pvdemo_plugin_ready() ) : ?>
			<div class="notice notice-error"><p>
				<?php esc_html_e( 'PixelVault is not active. Activate it before rebuilding — the build has nothing to seed without it.', 'pixelvault-demo' ); ?>
			</p></div>
		<?php endif; ?>

		<?php if ( ! pvdemo_pro_ready() ) : ?>
			<div class="notice notice-warning"><p>
				<?php esc_html_e( 'PixelVault Pro is not active. The Pro pages will show a placeholder instead of the real blocks.', 'pixelvault-demo' ); ?>
			</p></div>
		<?php endif; ?>

		<table class="widefat striped" style="max-width:720px;margin:16px 0">
			<tbody>
				<tr>
					<th style="width:220px"><?php esc_html_e( 'Last build', 'pixelvault-demo' ); ?></th>
					<td><?php echo $last > 0
						? esc_html( sprintf(
							/* translators: %s: human-readable time difference. */
							__( '%s ago', 'pixelvault-demo' ),
							human_time_diff( $last )
						) )
						: esc_html__( 'never', 'pixelvault-demo' ); ?></td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Next nightly reset', 'pixelvault-demo' ); ?></th>
					<td><?php echo $next_cron
						? esc_html( wp_date( 'j M Y, H:i', $next_cron ) )
						: esc_html__( 'not scheduled', 'pixelvault-demo' ); ?></td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Mail held', 'pixelvault-demo' ); ?></th>
					<td>
						<?php echo esc_html( (string) absint( $held['count'] ?? 0 ) ); ?>
						<span class="description">
							<?php esc_html_e( '— nothing is ever sent, and no recipient address is stored.', 'pixelvault-demo' ); ?>
						</span>
					</td>
				</tr>
			</tbody>
		</table>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'pvdemo_action' ); ?>
			<input type="hidden" name="action" value="pvdemo_action">

			<p>
				<button class="button button-primary" name="what" value="pages">
					<?php esc_html_e( 'Rebuild pages only', 'pixelvault-demo' ); ?>
				</button>
				<button class="button" name="what" value="full">
					<?php esc_html_e( 'Full rebuild (re-imports files)', 'pixelvault-demo' ); ?>
				</button>
				<button class="button" name="what" value="stock">
					<?php esc_html_e( 'Move stock WordPress content to trash', 'pixelvault-demo' ); ?>
				</button>
			</p>
			<p class="description">
				<?php esc_html_e( 'Rebuilding updates existing pages in place; it never creates a second copy.', 'pixelvault-demo' ); ?>
			</p>
		</form>

		<h2><?php esc_html_e( 'Build log', 'pixelvault-demo' ); ?></h2>
		<textarea readonly rows="16" style="width:100%;max-width:900px;font-family:monospace;font-size:12px"><?php
			echo esc_textarea( empty( $log ) ? __( 'Nothing yet.', 'pixelvault-demo' ) : implode( "\n", $log ) );
		?></textarea>
	</div>
	<?php
}
