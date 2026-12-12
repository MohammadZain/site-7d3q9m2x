<?php
/**
 * Studio landing page.
 *
 * @package Game_Cure_Studio
 */

get_header();
$theme_uri = get_template_directory_uri();
?>
<main id="main">
	<section class="hero">
		<div class="wrap hero-grid">
			<div class="hero-content">
				<span class="eyebrow"><?php esc_html_e( 'Independent mobile game studio', 'game-cure-studio' ); ?></span>
				<h1><?php esc_html_e( 'Built for the thrill of the next', 'game-cure-studio' ); ?> <em><?php esc_html_e( 'level.', 'game-cure-studio' ); ?></em></h1>
				<p class="hero-copy"><?php esc_html_e( 'We create action-packed mobile worlds made for quick escapes, big moments, and one-more-round kind of fun.', 'game-cure-studio' ); ?></p>
				<div class="hero-actions">
					<a class="button" href="#games"><?php esc_html_e( 'Explore our games', 'game-cure-studio' ); ?><span class="button-arrow" aria-hidden="true">↓</span></a>
					<a class="button button-secondary" href="https://play.google.com/store/apps/dev?id=8291642527152064706&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Find us on Google Play', 'game-cure-studio' ); ?><span class="button-arrow" aria-hidden="true">↗</span></a>
				</div>
				<div class="hero-note"><span class="note-dot" aria-hidden="true"></span><?php esc_html_e( 'Made for mobile. Ready when you are.', 'game-cure-studio' ); ?></div>
			</div>
			<div class="hero-art">
				<img src="https://play-lh.googleusercontent.com/YhmFzLcHcrtwi5SWSXH66lBHi5t1napjm3tmNvXyWJloHOXVVdQowGbhK6OEnmEiCSOvYRMbpJk1MojKkXAk=s0-br30" alt="<?php esc_attr_e( 'CHASE feature image from Google Play', 'game-cure-studio' ); ?>" width="600" height="300" fetchpriority="high">
				<div class="hero-sticker">
					<span class="sticker-icon" aria-hidden="true">⌁</span>
					<div><span><?php esc_html_e( 'Featured game', 'game-cure-studio' ); ?></span><strong><?php esc_html_e( 'CHASE: Cops Chase Simulator', 'game-cure-studio' ); ?></strong></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section" id="games">
		<div class="wrap">
			<div class="section-heading">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Pick your next mission', 'game-cure-studio' ); ?></span>
					<h2><?php esc_html_e( 'Games made to', 'game-cure-studio' ); ?><br><?php esc_html_e( 'jump right into.', 'game-cure-studio' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'From high-speed pursuits to covert operations, choose your kind of action and take it with you.', 'game-cure-studio' ); ?></p>
			</div>

			<div class="games-grid">
				<article class="game-card">
					<div class="game-art">
						<img src="https://play-lh.googleusercontent.com/hvxr2JFaL2vdJCb4HmTWUi-p3vhjc01XBmksu5u1vy3Kn02byRkLe-NwcsfI0SH_c4p66RzlMAUqZzujDvdy4g=w526-h296-rw" alt="<?php esc_attr_e( 'CHASE gameplay screenshot from Google Play', 'game-cure-studio' ); ?>" width="526" height="296" loading="lazy">
						<span class="game-badge"><?php esc_html_e( 'Arcade driving', 'game-cure-studio' ); ?></span>
					</div>
					<div class="game-info">
						<div class="game-meta"><span><?php esc_html_e( 'CHASE', 'game-cure-studio' ); ?></span><span><?php esc_html_e( 'Action', 'game-cure-studio' ); ?></span></div>
						<h3><?php esc_html_e( 'Cops Chase Simulator', 'game-cure-studio' ); ?></h3>
						<p><?php esc_html_e( 'Outsmart the cops in a fast-paced pursuit. Dodge roadblocks, choose your ride, and see how long you can stay ahead.', 'game-cure-studio' ); ?></p>
						<div class="game-bottom">
							<span class="game-platform"><?php esc_html_e( 'Available on Android', 'game-cure-studio' ); ?></span>
							<a class="text-link" href="https://play.google.com/store/apps/details?id=com.gc.carchasesim&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Play on Google Play', 'game-cure-studio' ); ?><span aria-hidden="true">↗</span></a>
						</div>
					</div>
					<div class="game-screenshots" aria-label="<?php esc_attr_e( 'More CHASE screenshots from Google Play', 'game-cure-studio' ); ?>">
						<img src="https://play-lh.googleusercontent.com/COhP868MzCWBNJ-MeUA_q5pP0bKVlJZk8ouj7_k9KurpVRCHIqWrOv00yYPtu1SwA7IimYYnZL5L38lMcq63AA=w526-h296-rw" alt="<?php esc_attr_e( 'CHASE gameplay screenshot', 'game-cure-studio' ); ?>" width="526" height="296" loading="lazy">
						<img src="https://play-lh.googleusercontent.com/1vK-kcAwj9HgT46OnQeuAqSrNKRe2vnl7TTtUhq8TJK3RsEZfm_JV2diJ5FWAhmlWpQxEvbVXWoQz4CrdV2HVg=w526-h296-rw" alt="<?php esc_attr_e( 'CHASE gameplay screenshot', 'game-cure-studio' ); ?>" width="526" height="296" loading="lazy">
					</div>
				</article>

				<article class="game-card">
					<div class="game-art">
						<img src="https://play-lh.googleusercontent.com/4aTqhUvyU_x69REBKMyNwfgDpFjYuul2c0ZHLT27t5weNYjIvoy95qFIXv-15f9bjwJiuFWjeb2Vt8hbZcL7Fw=w526-h296-rw" alt="<?php esc_attr_e( 'Phantom Combat gameplay screenshot from Google Play', 'game-cure-studio' ); ?>" width="526" height="296" loading="lazy">
						<span class="game-badge"><?php esc_html_e( 'Offline FPS', 'game-cure-studio' ); ?></span>
					</div>
					<div class="game-info">
						<div class="game-meta"><span><?php esc_html_e( 'Phantom Combat', 'game-cure-studio' ); ?></span><span><?php esc_html_e( 'Shooter', 'game-cure-studio' ); ?></span></div>
						<h3><?php esc_html_e( 'FPS Shooting 3D', 'game-cure-studio' ); ?></h3>
						<p><?php esc_html_e( 'Gear up for tactical missions, build your loadout, and take on 3D combat wherever you are — no Wi-Fi needed.', 'game-cure-studio' ); ?></p>
						<div class="game-bottom">
							<span class="game-platform"><?php esc_html_e( 'Offline play available', 'game-cure-studio' ); ?></span>
							<a class="text-link" href="https://play.google.com/store/apps/details?id=com.gc.bio.ops.commando&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Play on Google Play', 'game-cure-studio' ); ?><span aria-hidden="true">↗</span></a>
						</div>
					</div>
					<div class="game-screenshots" aria-label="<?php esc_attr_e( 'More Phantom Combat screenshots from Google Play', 'game-cure-studio' ); ?>">
						<img src="https://play-lh.googleusercontent.com/WRL0kCwSBzNYSLET8ii7SSMFtL2GyXVYSV2Ye4lJDka1INgsBvwlOvL1q2GGUMSkCQK2CrHxF84HOcKPby41mg=w526-h296-rw" alt="<?php esc_attr_e( 'Phantom Combat gameplay screenshot', 'game-cure-studio' ); ?>" width="526" height="296" loading="lazy">
						<img src="https://play-lh.googleusercontent.com/WNHoFiowrmR6kZt_fi7kODZO9XJBfRL_nblh62QXCdPjTITUmoti-MMJ5jwN7sl0lKMDOzt6RJlU-DJc1zQG=w526-h296-rw" alt="<?php esc_attr_e( 'Phantom Combat gameplay screenshot', 'game-cure-studio' ); ?>" width="526" height="296" loading="lazy">
					</div>
				</article>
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
				<a class="button button-secondary" href="https://play.google.com/store/apps/dev?id=8291642527152064706&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See all our games', 'game-cure-studio' ); ?><span class="button-arrow" aria-hidden="true">↗</span></a>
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
				<a class="button" href="https://play.google.com/store/apps/dev?id=8291642527152064706&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Visit our Play Store', 'game-cure-studio' ); ?><span class="button-arrow" aria-hidden="true">↗</span></a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
