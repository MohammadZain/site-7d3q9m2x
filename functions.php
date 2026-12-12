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

function gcs_primary_menu_fallback() {
	?>
	<ul class="nav-links">
		<li><a href="<?php echo esc_url( home_url( '/#games' ) ); ?>"><?php esc_html_e( 'Our Games', 'game-cure-studio' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#studio' ) ); ?>"><?php esc_html_e( 'The Studio', 'game-cure-studio' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Get in the Game', 'game-cure-studio' ); ?></a></li>
	</ul>
	<?php
}

function gcs_get_latest_github_release() {
	$release = get_transient( 'gcs_github_latest_release' );

	if ( false !== $release ) {
		return $release;
	}

	if ( get_transient( 'gcs_github_update_failure' ) ) {
		return false;
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/MohammadZain/mobile-arcade-landing-theme-4e8c1a7d/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'Game-Cure-Studio-WordPress-Theme',
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		gcs_set_github_update_error( $response->get_error_message() );
		return false;
	}

	$status_code = wp_remote_retrieve_response_code( $response );
	$data        = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( 200 !== $status_code || ! is_array( $data ) || empty( $data['tag_name'] ) || empty( $data['html_url'] ) || empty( $data['assets'] ) ) {
		$message = 404 === $status_code
			? __( 'No published GitHub release was found yet.', 'game-cure-studio' )
			: sprintf(
				/* translators: %d: HTTP status code from GitHub. */
				__( 'GitHub release check failed with HTTP status %d.', 'game-cure-studio' ),
				absint( $status_code )
			);
		gcs_set_github_update_error( $message );
		return false;
	}

	$package_url = '';
	foreach ( $data['assets'] as $asset ) {
		if ( isset( $asset['name'], $asset['browser_download_url'] ) && 'game-cure-studio.zip' === $asset['name'] ) {
			$package_url = esc_url_raw( $asset['browser_download_url'] );
			break;
		}
	}

	if ( empty( $package_url ) ) {
		gcs_set_github_update_error( __( 'The latest GitHub release is missing the installable theme ZIP.', 'game-cure-studio' ) );
		return false;
	}

	$release = array(
		'version' => preg_replace( '/^v/i', '', sanitize_text_field( $data['tag_name'] ) ),
		'url'     => esc_url_raw( $data['html_url'] ),
		'package' => $package_url,
	);

	set_transient( 'gcs_github_latest_release', $release, 30 * MINUTE_IN_SECONDS );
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
