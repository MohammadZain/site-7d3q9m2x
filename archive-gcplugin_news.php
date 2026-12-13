<?php
/**
 * News archive.
 *
 * @package Game_Cure_Studio
 */

get_header();
?>
<main id="main" class="content-main news-main">
	<div class="wrap">
		<header class="news-heading">
			<span class="eyebrow"><?php esc_html_e( 'Game Cure Studio', 'game-cure-studio' ); ?></span>
			<h1><?php esc_html_e( 'News', 'game-cure-studio' ); ?></h1>
			<p><?php esc_html_e( 'Explore the games we build, the people behind them, and the ideas shaping Game Cure Studio.', 'game-cure-studio' ); ?></p>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="news-grid">
				<?php $news_item_index = 0; ?>
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<article <?php post_class( 'news-card' ); ?>>
						<?php if ( ! is_paged() && 0 === $news_item_index ) : ?>
							<span class="news-latest-tag"><?php esc_html_e( 'Latest News', 'game-cure-studio' ); ?></span>
						<?php endif; ?>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="news-card-image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'game-cure-studio' ), get_the_title() ) ); ?>">
								<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
							</a>
						<?php endif; ?>
						<p class="news-date"><?php echo esc_html( get_the_date() ); ?></p>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="news-excerpt"><?php the_excerpt(); ?></div>
						<a class="news-read-more" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'Read full story', 'game-cure-studio' ); ?>
							<span aria-hidden="true">↗</span>
						</a>
					</article>
					<?php ++$news_item_index; ?>
				<?php endwhile; ?>
			</div>

			<div class="news-pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 2,
						'prev_text'          => __( 'Previous', 'game-cure-studio' ),
						'next_text'          => __( 'Next', 'game-cure-studio' ),
						'screen_reader_text' => __( 'News pages', 'game-cure-studio' ),
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="news-empty">
				<h2><?php esc_html_e( 'No news yet', 'game-cure-studio' ); ?></h2>
				<p><?php esc_html_e( 'Check back soon for updates from Game Cure Studio.', 'game-cure-studio' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
