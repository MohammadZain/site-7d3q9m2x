<?php
/**
 * Single news item.
 *
 * @package Game_Cure_Studio
 */

get_header();
$news_archive_url = get_post_type_archive_link( 'gcplugin_news' );
?>
<main id="main" class="content-main news-main">
	<div class="wrap">
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class( 'news-single' ); ?>>
				<a class="news-back" href="<?php echo esc_url( $news_archive_url ? $news_archive_url : home_url( '/news/' ) ); ?>">
					<span aria-hidden="true">←</span> <?php esc_html_e( 'All news', 'game-cure-studio' ); ?>
				</a>
				<header class="news-single-header">
					<p class="news-date"><?php echo esc_html( get_the_date() ); ?></p>
					<h1><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="news-featured-image">
						<?php the_post_thumbnail( 'large', array( 'decoding' => 'async' ) ); ?>
					</figure>
				<?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
