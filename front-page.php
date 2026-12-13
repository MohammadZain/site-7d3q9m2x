<?php
/**
 * Studio landing page.
 *
 * @package Game_Cure_Studio
 */

get_header();
$theme_uri = get_template_directory_uri();
$hero_defaults = array(
	'eyebrow'             => 'Independent mobile game studio',
	'heading'             => 'Built for the thrill of the next',
	'heading_highlight'   => 'level.',
	'description'         => 'We create action-packed mobile worlds made for quick escapes, big moments, and one-more-round kind of fun.',
	'primary_button_text' => 'Explore our games',
	'primary_button_url'  => '#games',
	'note'                => 'Made for mobile. Ready when you are.',
	'games_section_eyebrow'        => 'Pick your next mission',
	'games_section_heading_line_1' => 'Games made to',
	'games_section_heading_line_2' => 'jump right into.',
	'games_section_description'    => 'From high-speed pursuits to covert operations, choose your kind of action and take it with you.',
	'worldwide_active_players' => 10,
	'total_installs'      => 60000,
	'games_on_google_play' => 2,
	'phantom_combat_reviews' => 183,
);
$hero_text = get_option( 'gcplugin_homepage_hero', array() );
$hero_text = wp_parse_args( is_array( $hero_text ) ? $hero_text : array(), $hero_defaults );
$homepage_counters = array(
	array(
		'label'  => __( 'Active players worldwide', 'game-cure-studio' ),
		'value'  => max( 10, absint( $hero_text['worldwide_active_players'] ) ),
		'start'  => 10,
		'suffix' => '+',
	),
	array(
		'label'  => __( 'Total installs', 'game-cure-studio' ),
		'value'  => absint( $hero_text['total_installs'] ),
		'start'  => 0,
		'suffix' => '+',
	),
	array(
		'label'  => __( 'Total Games', 'game-cure-studio' ),
		'value'  => absint( $hero_text['games_on_google_play'] ),
		'start'  => 0,
		'suffix' => '+',
	),
	array(
		'label'  => __( 'Reviews', 'game-cure-studio' ),
		'value'  => absint( $hero_text['phantom_combat_reviews'] ),
		'start'  => 0,
		'suffix' => '+',
	),
);
$managed_games = get_option( 'gcplugin_games', false );
if ( is_array( $managed_games ) ) {
	$ordered_games = array();
	$original_order = 0;
	foreach ( $managed_games as $game ) {
		$default_order = $original_order + 1;
		$display_order = is_array( $game ) && isset( $game['display_order'] ) && is_scalar( $game['display_order'] )
			? max( 1, absint( $game['display_order'] ) )
			: $default_order;
		$ordered_games[] = array(
			'game'           => $game,
			'display_order'  => $display_order,
			'original_order' => $original_order,
		);
		++$original_order;
	}
	usort(
		$ordered_games,
		function ( $left, $right ) {
			if ( $left['display_order'] === $right['display_order'] ) {
				return $left['original_order'] <=> $right['original_order'];
			}
			return $left['display_order'] <=> $right['display_order'];
		}
	);
	$managed_games = array();
	foreach ( $ordered_games as $ordered_game ) {
		$managed_games[] = $ordered_game['game'];
	}
}
?>
<main id="main">
	<section class="hero">
		<div class="wrap hero-grid">
			<div class="hero-content">
				<span class="eyebrow"><?php echo esc_html( $hero_text['eyebrow'] ); ?></span>
				<h1><?php echo esc_html( $hero_text['heading'] ); ?> <em><?php echo esc_html( $hero_text['heading_highlight'] ); ?></em></h1>
				<p class="hero-copy"><?php echo esc_html( $hero_text['description'] ); ?></p>
				<div class="hero-actions">
					<a class="button" href="<?php echo esc_url( $hero_text['primary_button_url'] ); ?>"><?php echo esc_html( $hero_text['primary_button_text'] ); ?><span class="button-arrow" aria-hidden="true">↓</span></a>
				</div>
				<?php if ( '' !== $hero_text['note'] ) : ?>
					<div class="hero-note"><span class="note-dot" aria-hidden="true"></span><?php echo esc_html( $hero_text['note'] ); ?></div>
				<?php endif; ?>
			</div>
			<div class="hero-art">
				<?php
				$featured_game = shortcode_exists( 'gcplugin_featured_game' )
					? do_shortcode( '[gcplugin_featured_game]' )
					: '';

				if ( $featured_game ) :
					echo $featured_game;
				else :
					?>
				<img src="https://play-lh.googleusercontent.com/YhmFzLcHcrtwi5SWSXH66lBHi5t1napjm3tmNvXyWJloHOXVVdQowGbhK6OEnmEiCSOvYRMbpJk1MojKkXAk=s512-rw" alt="<?php esc_attr_e( 'CHASE app icon from Google Play', 'game-cure-studio' ); ?>" width="512" height="512" fetchpriority="high">
				<div class="hero-sticker">
					<span class="sticker-icon" aria-hidden="true">⌁</span>
					<div><span><?php esc_html_e( 'Featured game', 'game-cure-studio' ); ?></span><strong><?php esc_html_e( 'CHASE: Cops Chase Simulator', 'game-cure-studio' ); ?></strong></div>
				</div>
					<?php
				endif;
				?>
			</div>
		</div>
	</section>

	<section class="player-count-section" aria-label="<?php esc_attr_e( 'Game Cure Studio community', 'game-cure-studio' ); ?>">
		<div class="wrap">
			<div class="player-count-heading">
				<span class="eyebrow"><?php esc_html_e( 'Game Cure Studio community', 'game-cure-studio' ); ?></span>
			</div>
			<div class="player-count-grid">
				<?php foreach ( $homepage_counters as $counter ) : ?>
					<div class="player-count-card">
						<span class="player-count-accent" aria-hidden="true"></span>
						<p class="player-count-value">
							<span data-player-counter data-start="<?php echo esc_attr( $counter['start'] ); ?>" data-target="<?php echo esc_attr( $counter['value'] ); ?>"><?php echo esc_html( number_format_i18n( $counter['value'] ) ); ?></span><span class="player-count-suffix"><?php echo esc_html( $counter['suffix'] ); ?></span>
						</p>
						<p class="player-count-label"><?php echo esc_html( $counter['label'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section" id="games">
		<div class="wrap">
			<div class="section-heading">
				<div>
					<span class="eyebrow"><?php echo esc_html( $hero_text['games_section_eyebrow'] ); ?></span>
					<h2><?php echo esc_html( $hero_text['games_section_heading_line_1'] ); ?><br><?php echo esc_html( $hero_text['games_section_heading_line_2'] ); ?></h2>
				</div>
				<p><?php echo esc_html( $hero_text['games_section_description'] ); ?></p>
			</div>

			<div class="games-grid">
				<?php if ( is_array( $managed_games ) ) : ?>
					<?php foreach ( $managed_games as $game ) : ?>
						<?php
						if ( ! is_array( $game ) || empty( $game['title'] ) || empty( $game['image_id'] ) ) {
							continue;
						}

						$game_image = wp_get_attachment_image_url( absint( $game['image_id'] ), 'large' );
						if ( ! $game_image ) {
							continue;
						}

						$game_description = isset( $game['description'] ) ? $game['description'] : '';
						$game_platforms   = isset( $game['platforms'] ) ? $game['platforms'] : array();
						$game_play_url    = isset( $game['play_url'] ) ? $game['play_url'] : '';
						$game_privacy_url = isset( $game['privacy_url'] ) ? $game['privacy_url'] : '';
						?>
						<article class="game-card">
							<div class="game-art">
								<img src="<?php echo esc_url( $game_image ); ?>" alt="<?php echo esc_attr( $game['title'] ); ?>" width="512" height="512" loading="lazy">
							</div>
							<div class="game-info">
								<h3><?php echo esc_html( $game['title'] ); ?></h3>
								<?php if ( '' !== $game_description ) : ?>
									<p><?php echo esc_html( $game_description ); ?></p>
								<?php endif; ?>
								<div class="game-bottom">
									<?php echo gcs_render_platform_icons( $game_platforms ); ?>
									<div class="game-card-links">
										<?php if ( '' !== $game_play_url ) : ?>
											<a class="text-link" href="<?php echo esc_url( $game_play_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Play on Google Play', 'game-cure-studio' ); ?><span aria-hidden="true">↗</span></a>
										<?php endif; ?>
										<?php if ( '' !== $game_privacy_url ) : ?>
											<a class="text-link" href="<?php echo esc_url( $game_privacy_url ); ?>"><?php esc_html_e( 'Privacy Policy', 'game-cure-studio' ); ?></a>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				<?php else : ?>
				<article class="game-card">
					<div class="game-art">
						<img src="https://play-lh.googleusercontent.com/YhmFzLcHcrtwi5SWSXH66lBHi5t1napjm3tmNvXyWJloHOXVVdQowGbhK6OEnmEiCSOvYRMbpJk1MojKkXAk=s512-rw" alt="<?php esc_attr_e( 'CHASE app icon from Google Play', 'game-cure-studio' ); ?>" width="512" height="512" loading="lazy">
						<span class="game-badge"><?php esc_html_e( 'Arcade driving', 'game-cure-studio' ); ?></span>
					</div>
					<div class="game-info">
						<div class="game-meta"><span><?php esc_html_e( 'CHASE', 'game-cure-studio' ); ?></span><span><?php esc_html_e( 'Action', 'game-cure-studio' ); ?></span></div>
						<h3><?php esc_html_e( 'Cops Chase Simulator', 'game-cure-studio' ); ?></h3>
						<p><?php esc_html_e( 'Outsmart the cops in a fast-paced pursuit. Dodge roadblocks, choose your ride, and see how long you can stay ahead.', 'game-cure-studio' ); ?></p>
						<div class="game-bottom">
							<?php echo gcs_render_platform_icons( array( 'android' ) ); ?>
							<div class="game-card-links">
								<a class="text-link" href="https://play.google.com/store/apps/details?id=com.gc.carchasesim&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Play on Google Play', 'game-cure-studio' ); ?><span aria-hidden="true">↗</span></a>
							</div>
						</div>
					</div>
				</article>

				<article class="game-card">
					<div class="game-art">
						<img src="https://play-lh.googleusercontent.com/Wd1eTqymHEAN5sbaSTb0fKhR_h6G8Ud85Oi2mljtZN1WliJeCvj_bWANkSPXquN3TM2Y2QGvwfPhsWYoXqdD=s512-rw" alt="<?php esc_attr_e( 'Phantom Combat app icon from Google Play', 'game-cure-studio' ); ?>" width="512" height="512" loading="lazy">
						<span class="game-badge"><?php esc_html_e( 'Offline FPS', 'game-cure-studio' ); ?></span>
					</div>
					<div class="game-info">
						<div class="game-meta"><span><?php esc_html_e( 'Phantom Combat', 'game-cure-studio' ); ?></span><span><?php esc_html_e( 'Shooter', 'game-cure-studio' ); ?></span></div>
						<h3><?php esc_html_e( 'FPS Shooting 3D', 'game-cure-studio' ); ?></h3>
						<p><?php esc_html_e( 'Gear up for tactical missions, build your loadout, and take on 3D combat wherever you are — no Wi-Fi needed.', 'game-cure-studio' ); ?></p>
						<div class="game-bottom">
							<?php echo gcs_render_platform_icons( array( 'android' ) ); ?>
							<div class="game-card-links">
								<a class="text-link" href="https://play.google.com/store/apps/details?id=com.gc.bio.ops.commando&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Play on Google Play', 'game-cure-studio' ); ?><span aria-hidden="true">↗</span></a>
							</div>
						</div>
					</div>
				</article>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section about-section" id="studio">
		<div class="wrap about-grid">
			<div class="about-mark">
				<img class="about-full-logo" src="<?php echo esc_url( $theme_uri . '/assets/images/logo-main.png' ); ?>" alt="<?php esc_attr_e( 'Game Cure Studio logo', 'game-cure-studio' ); ?>" width="312" height="439" loading="lazy">
			</div>
			<div class="about-copy">
				<span class="eyebrow"><?php esc_html_e( 'Meet the makers', 'game-cure-studio' ); ?></span>
				<h2><?php esc_html_e( 'Small studio.', 'game-cure-studio' ); ?><br><?php esc_html_e( 'Big-play energy.', 'game-cure-studio' ); ?></h2>
				<p><?php esc_html_e( 'Game Cure Studio 3D makes mobile games with action at their heart. We focus on easy-to-pick-up experiences, memorable missions, and the kind of gameplay that brings you back for another round.', 'game-cure-studio' ); ?></p>
				<div class="studio-values">
					<div class="studio-value"><?php esc_html_e( 'Mobile-first worlds', 'game-cure-studio' ); ?></div>
					<div class="studio-value"><?php esc_html_e( 'Action in every session', 'game-cure-studio' ); ?></div>
					<div class="studio-value"><?php esc_html_e( 'Built for players', 'game-cure-studio' ); ?></div>
				</div>
				<div class="about-actions">
					<a class="button button-secondary" href="https://play.google.com/store/apps/dev?id=8291642527152064706&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See all our games', 'game-cure-studio' ); ?><span class="button-arrow" aria-hidden="true">↗</span></a>
					<a class="button button-secondary" href="https://gamecurestudio.com/ourstory"><?php esc_html_e( 'Full Story', 'game-cure-studio' ); ?><span class="button-arrow" aria-hidden="true">↗</span></a>
				</div>
			</div>
		</div>
	</section>

	<section class="cta-section" id="contact">
		<div class="wrap">
			<div class="cta-panel">
				<div class="cta-copy">
					<span class="eyebrow"><?php esc_html_e( 'Your next game is waiting', 'game-cure-studio' ); ?></span>
					<h2><?php esc_html_e( 'Choose a game. Start your story.', 'game-cure-studio' ); ?></h2>
					<p><?php esc_html_e( 'Discover the Game Cure Studio collection on Google Play.', 'game-cure-studio' ); ?></p>
				</div>
				<a class="google-play-badge-link" href="https://play.google.com/store/apps/dev?id=8291642527152064706&amp;hl=en" target="_blank" rel="noopener noreferrer">
					<img class="google-play-badge" src="<?php echo esc_url( $theme_uri . '/assets/images/google-play-badge.png' ); ?>" alt="<?php esc_attr_e( 'Get it on Google Play', 'game-cure-studio' ); ?>" width="262" height="77" loading="lazy" decoding="async">
				</a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
