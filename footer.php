<?php
/**
 * Site footer.
 *
 * @package Game_Cure_Studio
 */
?>
	<footer class="site-footer">
		<div class="wrap footer-main">
			<div class="footer-copy">
				<?php
				printf(
					/* translators: %s: current year. */
					esc_html__( '© %1$s Game Cure Studio 3D. Cures the Boredom.', 'game-cure-studio' ),
					esc_html( wp_date( 'Y' ) )
				);
				?>
			</div>
			<div class="footer-links">
				<a href="https://play.google.com/store/apps/dev?id=8291642527152064706&amp;hl=en" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Google Play', 'game-cure-studio' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#games' ) ); ?>"><?php esc_html_e( 'Our games', 'game-cure-studio' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php esc_html_e( 'News', 'game-cure-studio' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#studio' ) ); ?>"><?php esc_html_e( 'About the studio', 'game-cure-studio' ); ?></a>
				<?php $privacy_policy_url = get_privacy_policy_url(); ?>
				<a href="<?php echo esc_url( $privacy_policy_url ? $privacy_policy_url : home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'game-cure-studio' ); ?></a>
			</div>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
