<?php
/**
 * Theme setup and assets.
 *
 * @package Game_Cure_Studio
 */

function gcs_theme_setup() {
	load_theme_textdomain( 'game-cure-studio', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'game-cure-studio' ),
		)
	);
}
add_action( 'after_setup_theme', 'gcs_theme_setup' );

function gcs_enqueue_assets() {
	$theme = wp_get_theme();

	wp_enqueue_style(
		'game-cure-studio',
		get_stylesheet_uri(),
		array(),
		$theme->get( 'Version' )
	);

	wp_enqueue_script(
		'game-cure-studio-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		$theme->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'gcs_enqueue_assets' );

function gcs_front_page_document_title( $title ) {
	if ( is_front_page() ) {
		return __( 'GameCureSite - Cures Boredom', 'game-cure-studio' );
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'gcs_front_page_document_title', 20 );

function gcs_primary_menu_fallback() {
	?>
	<ul class="nav-links">
		<li><a href="<?php echo esc_url( home_url( '/#games' ) ); ?>"><?php esc_html_e( 'Our Games', 'game-cure-studio' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#studio' ) ); ?>"><?php esc_html_e( 'The Studio', 'game-cure-studio' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Get in the Game', 'game-cure-studio' ); ?></a></li>
	</ul>
	<?php
}

function gcs_github_feed_cache_lifetime( $seconds, $url ) {
	if ( 'https://github.com/MohammadZain/site-7d3q9m2x/releases.atom' === $url ) {
		return 5 * MINUTE_IN_SECONDS;
	}

	return $seconds;
}

function gcs_get_latest_github_release() {
	$release = get_transient( 'gcs_github_latest_release' );

	if ( false !== $release ) {
		return $release;
	}

	if ( get_transient( 'gcs_github_update_failure' ) ) {
		return false;
	}

	$feed_url = 'https://github.com/MohammadZain/site-7d3q9m2x/releases.atom';
	add_filter( 'wp_feed_cache_transient_lifetime', 'gcs_github_feed_cache_lifetime', 10, 2 );
	$feed = fetch_feed( $feed_url );
	remove_filter( 'wp_feed_cache_transient_lifetime', 'gcs_github_feed_cache_lifetime', 10 );

	if ( is_wp_error( $feed ) ) {
		gcs_set_github_update_error( $feed->get_error_message() );
		return false;
	}

	$items = $feed->get_items( 0, 1 );

	if ( empty( $items ) || ! is_object( $items[0] ) ) {
		gcs_set_github_update_error( __( 'No published GitHub release was found yet.', 'game-cure-studio' ) );
		return false;
	}

	$release_url   = esc_url_raw( $items[0]->get_permalink() );
	$release_parts = wp_parse_url( $release_url );
	$release_path  = isset( $release_parts['path'] ) ? $release_parts['path'] : '';
	$tag_prefix    = '/MohammadZain/site-7d3q9m2x/releases/tag/';

	if ( empty( $release_parts['host'] ) || 'github.com' !== $release_parts['host'] || 0 !== strpos( $release_path, $tag_prefix ) ) {
		gcs_set_github_update_error( __( 'The latest GitHub release feed returned an unexpected release URL.', 'game-cure-studio' ) );
		return false;
	}

	$tag     = rawurldecode( wp_basename( $release_path ) );
	$version = preg_replace( '/^v/i', '', $tag );

	if ( empty( $version ) ) {
		gcs_set_github_update_error( __( 'The latest GitHub release has an invalid version tag.', 'game-cure-studio' ) );
		return false;
	}

	$release = array(
		'version' => sanitize_text_field( $version ),
		'url'     => $release_url,
		'package' => 'https://github.com/MohammadZain/site-7d3q9m2x/releases/download/' . rawurlencode( $tag ) . '/game-cure-studio.zip',
	);

	set_transient( 'gcs_github_latest_release', $release, 5 * MINUTE_IN_SECONDS );
	delete_transient( 'gcs_github_update_failure' );
	delete_transient( 'gcs_github_update_error' );

	return $release;
}

function gcs_set_github_update_error( $message ) {
	set_transient( 'gcs_github_update_error', sanitize_text_field( $message ), 5 * MINUTE_IN_SECONDS );
	set_transient( 'gcs_github_update_failure', '1', 5 * MINUTE_IN_SECONDS );
}

function gcs_filter_theme_updates( $transient ) {
	if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
		return $transient;
	}

	$theme      = wp_get_theme();
	$stylesheet = $theme->get_stylesheet();

	if ( empty( $transient->checked[ $stylesheet ] ) ) {
		return $transient;
	}

	$release = gcs_get_latest_github_release();

	if ( ! is_array( $release ) || empty( $release['version'] ) || empty( $release['package'] ) ) {
		return $transient;
	}

	if ( version_compare( $release['version'], $theme->get( 'Version' ), '>' ) ) {
		$transient->response[ $stylesheet ] = array(
			'theme'       => $stylesheet,
			'new_version' => $release['version'],
			'url'         => $release['url'],
			'package'     => $release['package'],
		);
	}

	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'gcs_filter_theme_updates' );

function gcs_github_update_admin_notice() {
	if ( ! current_user_can( 'update_themes' ) ) {
		return;
	}

	$message = get_transient( 'gcs_github_update_error' );

	if ( false !== $message ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html( sprintf( __( 'Game Cure Studio theme updates: %s', 'game-cure-studio' ), $message ) )
		);
	}
}
add_action( 'admin_notices', 'gcs_github_update_admin_notice' );
