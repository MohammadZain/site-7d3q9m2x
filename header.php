<?php
/**
 * Site header.
 *
 * @package Game_Cure_Studio
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'game-cure-studio' ); ?></a>
<div class="site-shell">
	<header class="site-header">
		<div class="wrap header-inner">
			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<img class="brand-logo-mark" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-mark.png' ); ?>" alt="" width="48" height="48">
						<span><?php esc_html_e( 'GAME CURE', 'game-cure-studio' ); ?><strong><?php esc_html_e( 'STUDIO 3D', 'game-cure-studio' ); ?></strong></span>
					</a>
				<?php endif; ?>
			</div>

			<button class="menu-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'game-cure-studio' ); ?></span>
				<span aria-hidden="true">☰</span>
			</button>

			<nav id="primary-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'game-cure-studio' ); ?>">
				<?php
				$top_bar_buttons = get_option( 'gcplugin_top_bar_buttons', false );

				if ( is_array( $top_bar_buttons ) ) :
					?>
					<ul class="nav-links gcplugin-top-bar-buttons">
						<?php foreach ( $top_bar_buttons as $button ) : ?>
							<?php
							if ( ! is_array( $button ) || empty( $button['label'] ) || empty( $button['url'] ) ) {
								continue;
							}
							$text_color = isset( $button['text_color'] ) ? sanitize_hex_color( $button['text_color'] ) : '';
							$text_color = $text_color ? $text_color : '#c8ced6';
							?>
							<li>
								<a href="<?php echo esc_url( $button['url'] ); ?>" style="color: <?php echo esc_attr( $text_color ); ?>;">
									<?php echo esc_html( $button['label'] ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php
				else :
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'nav-links',
							'fallback_cb'    => 'gcs_primary_menu_fallback',
						)
					);
					?>
					<a class="header-cta" href="https://play.google.com/store/apps/dev?id=8291642527152064706&amp;hl=en" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Play our games', 'game-cure-studio' ); ?><span class="button-arrow" aria-hidden="true">↗</span>
					</a>
				<?php
				endif;
				?>
			</nav>
		</div>
	</header>
