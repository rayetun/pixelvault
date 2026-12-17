<?php
/**
 * The Workspace shell.
 *
 * Replaces the theme's templates entirely: sticky header, folder rail, content
 * pane, footer. Loaded via the template_include filter in inc/chrome.php.
 *
 * @package PixelVaultDemo
 */

defined( 'ABSPATH' ) || exit;

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'pvd' ); ?>>
<?php wp_body_open(); ?>

<a class="pvd-skip" href="#pvd-main"><?php esc_html_e( 'Skip to content', 'pixelvault-demo' ); ?></a>

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_* helpers.
echo pvdemo_render_head();
?>

<div class="pvd-shell">

	<?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_* helpers.
	echo pvdemo_render_rail();
	?>

	<main class="pvd-pane" id="pvd-main">
		<?php
		if ( is_singular() ) {

			while ( have_posts() ) {
				the_post();

				// Articles get a title block; built pages carry their own hero.
				if ( is_singular( 'post' ) ) {
					// Render once, then read the headings back out of it: the
					// contents list and the reading time both describe the
					// article, so neither should be maintained separately.
					$pvdemo_body = apply_filters( 'the_content', get_the_content() );
					$pvdemo_toc  = pvdemo_article_toc( $pvdemo_body );
					?>
					<article class="pvd-sec pvd-article"><div class="pvd-sec__in">
						<p class="pvd-crumb">
							<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">articles</a>
							<span>/</span><b><?php echo esc_html( get_post_field( 'post_name' ) ); ?></b>
						</p>

						<header class="pvd-article__head">
							<h1 class="pvd-h1"><?php the_title(); ?></h1>
							<p class="pvd-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
							<p class="pvd-article__meta">
								<span><?php echo esc_html( get_the_date() ); ?></span>
								<span aria-hidden="true">·</span>
								<span><?php
									printf(
										/* translators: %d: minutes to read */
										esc_html__( '%d min read', 'pixelvault-demo' ),
										pvdemo_read_minutes( $pvdemo_body )
									);
								?></span>
							</p>
						</header>

						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'large', array( 'class' => 'pvd-article__hero' ) );
						}
						?>

						<div class="pvd-article__cols">
							<div class="pvd-prose"><?php
								echo $pvdemo_body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content output.
							?></div>
							<?php if ( '' !== $pvdemo_toc ) { ?>
								<div class="pvd-article__aside"><?php
									echo $pvdemo_toc; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
								?></div>
							<?php } ?>
						</div>

						<footer class="pvd-article__foot">
							<p class="pvd-article__cta">
								<?php esc_html_e( 'PixelVault is free on WordPress.org — folders, a document library and a file manager for your media.', 'pixelvault-demo' ); ?>
							</p>
							<a class="pvd-btn pvd-btn--primary" href="<?php echo esc_url( PVDEMO_WPORG ); ?>">
								<?php esc_html_e( 'Download PixelVault free', 'pixelvault-demo' ); ?>
							</a>
						</footer>
					</div></article>
					<?php
				} else {
					the_content();
				}
			}
		} elseif ( is_home() || is_archive() || is_search() ) {

			?>
			<section class="pvd-sec"><div class="pvd-sec__in">
				<p class="pvd-crumb"><span>workspace</span> <span>/</span> <b>articles</b></p>
				<h1 class="pvd-h1"><?php
					if ( is_search() ) {
						/* translators: %s: search term. */
						printf( esc_html__( 'Search: %s', 'pixelvault-demo' ), esc_html( get_search_query() ) );
					} else {
						esc_html_e( 'Articles', 'pixelvault-demo' );
					}
				?></h1>

				<?php if ( have_posts() ) : ?>
					<div class="pvd-grid">
						<?php
						while ( have_posts() ) {
							the_post();
							?>
							<a class="pvd-card pvd-card--link" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', array( 'class' => 'pvd-card__img' ) ); ?>
								<?php endif; ?>
								<h3 class="pvd-h3"><?php the_title(); ?></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<span class="pvd-card__date"><?php echo esc_html( get_the_date() ); ?></span>
							</a>
							<?php
						}
						?>
					</div>
					<?php the_posts_pagination( array( 'class' => 'pvd-pager' ) ); ?>
				<?php else : ?>
					<p class="pvd-lede"><?php esc_html_e( 'Nothing here yet.', 'pixelvault-demo' ); ?></p>
				<?php endif; ?>
			</div></section>
			<?php

		} else {
			?>
			<section class="pvd-sec"><div class="pvd-sec__in">
				<p class="pvd-crumb"><span>workspace</span> <span>/</span> <b>404</b></p>
				<h1 class="pvd-h1"><?php esc_html_e( 'That page is not in any folder.', 'pixelvault-demo' ); ?></h1>
				<p class="pvd-lede">
					<?php esc_html_e( 'The link may be out of date. The rail on the left lists everything on this site.', 'pixelvault-demo' ); ?>
				</p>
				<p><a class="pvd-btn pvd-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to the overview', 'pixelvault-demo' ); ?>
				</a></p>
			</div></section>
			<?php
		}
		?>
	</main>
</div>

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_* helpers.
echo pvdemo_render_foot();

wp_footer();
?>
</body>
</html>
