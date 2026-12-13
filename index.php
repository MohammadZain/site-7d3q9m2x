<?php
/**
 * Default page and post template.
 *
 * @package Game_Cure_Studio
 */

get_header();
?>
<main id="main" class="content-main">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( '1' === get_post_meta( get_the_ID(), '_gcplugin_managed_page', true ) ? 'gcplugin-managed-page' : '' ); ?>>
					<header class="entry-header">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
					</header>
					<div class="entry-content"><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_navigation(); ?>
		<?php else : ?>
			<article>
				<h1><?php esc_html_e( 'Nothing found', 'game-cure-studio' ); ?></h1>
				<p><?php esc_html_e( 'There are no posts to show right now.', 'game-cure-studio' ); ?></p>
			</article>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
