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

function gcs_render_platform_icons( $platforms ) {
	if ( is_string( $platforms ) ) {
		$platforms = preg_split( '/[,|]/', $platforms );
	}
	if ( ! is_array( $platforms ) ) {
		return '';
	}

	$icons = array(
		'android' => array(
			'label' => __( 'Android', 'game-cure-studio' ),
			'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8.5h10a1 1 0 0 1 1 1v6.2a1.3 1.3 0 0 1-1.3 1.3h-1v2.1a1 1 0 0 1-2 0V17h-3.4v2.1a1 1 0 0 1-2 0V17h-1A1.3 1.3 0 0 1 6 15.7V9.5a1 1 0 0 1 1-1Z"/><path d="m7.7 6.7-1-1.5m9.6 1.5 1-1.5M6 10H4.8v4H6m12-4h1.2v4H18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="9.3" cy="11.5" r=".7" fill="#080b09"/><circle cx="14.7" cy="11.5" r=".7" fill="#080b09"/></svg>',
		),
		'ios'     => array(
			'label' => __( 'iOS', 'game-cure-studio' ),
			'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6.5" y="2.2" width="11" height="19.6" rx="2.1"/><path d="M10 5h4m-4 14h4"/></svg>',
		),
		'steam'   => array(
			'label' => __( 'Steam', 'game-cure-studio' ),
			'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="16.3" cy="7.2" r="4.3"/><circle cx="6.3" cy="17.5" r="2.4"/><circle cx="13.8" cy="12.7" r="1.5"/><path d="m8.4 16.3 4.2-2.7"/></svg>',
		),
	);
	$selected = array();

	foreach ( $platforms as $platform ) {
		if ( ! is_string( $platform ) ) {
			continue;
		}

		$platform = strtolower( sanitize_text_field( $platform ) );
		foreach ( $icons as $key => $icon ) {
			if ( false !== strpos( $platform, $key ) || ( 'ios' === $key && ( false !== strpos( $platform, 'iphone' ) || false !== strpos( $platform, 'apple' ) ) ) ) {
				$selected[ $key ] = $icon;
			}
		}
	}

	if ( empty( $selected ) ) {
		return '';
	}

	$html = '<div class="game-platform-icons" role="group" aria-label="' . esc_attr__( 'Available platforms', 'game-cure-studio' ) . '">';
	foreach ( $selected as $key => $icon ) {
		$html .= '<span class="game-platform-icon platform-' . esc_attr( $key ) . '" role="img" aria-label="' . esc_attr( $icon['label'] ) . '" title="' . esc_attr( $icon['label'] ) . '">' . $icon['svg'] . '</span>';
	}
	$html .= '</div>';

	return $html;
}

function gcs_ensure_privacy_policy_page() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'wp_page_for_privacy_policy' ) ) {
		return;
	}

	$policy_page = get_page_by_path( 'privacy-policy', OBJECT, 'page' );

	if ( $policy_page ) {
		if ( 'publish' === $policy_page->post_status ) {
			update_option( 'wp_page_for_privacy_policy', $policy_page->ID );
		}

		return;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'  => __( 'Privacy Policy', 'game-cure-studio' ),
			'post_name'   => 'privacy-policy',
			'post_status' => 'publish',
			'post_type'   => 'page',
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		error_log( 'Game Cure Studio: Could not create the Privacy Policy page. ' . $page_id->get_error_message() );
		return;
	}

	update_option( 'wp_page_for_privacy_policy', $page_id );
}
add_action( 'admin_init', 'gcs_ensure_privacy_policy_page' );

function gcs_register_app_ads_rewrite() {
	add_rewrite_rule( '^app-ads\.txt$', 'index.php?gcs_app_ads=1', 'top' );
}
add_action( 'init', 'gcs_register_app_ads_rewrite' );

function gcs_app_ads_query_var( $query_vars ) {
	$query_vars[] = 'gcs_app_ads';
	return $query_vars;
}
add_filter( 'query_vars', 'gcs_app_ads_query_var' );

function gcs_flush_app_ads_rewrite_rules() {
	if ( '1' === get_option( 'gcs_app_ads_rewrite_version' ) ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'gcs_app_ads_rewrite_version', '1' );
}
add_action( 'admin_init', 'gcs_flush_app_ads_rewrite_rules' );

function gcs_serve_app_ads_file() {
	if ( '1' !== get_query_var( 'gcs_app_ads' ) ) {
		return;
	}

	$file_path = get_template_directory() . '/app-ads.txt';
	$content   = file_get_contents( $file_path );

	if ( false === $content ) {
		error_log( 'Game Cure Studio: Could not read the app-ads.txt file.' );
		status_header( 500 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo 'app-ads.txt is temporarily unavailable.';
		exit;
	}

	nocache_headers();
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Content-Type-Options: nosniff' );
	echo $content;
	exit;
}
add_action( 'template_redirect', 'gcs_serve_app_ads_file' );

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
	if ( 0 === strpos( $url, 'https://github.com/MohammadZain/site-7d3q9m2x/releases.atom' ) ) {
		return 5 * MINUTE_IN_SECONDS;
	}

	return $seconds;
}

function gcs_get_latest_github_release( $force_refresh = false ) {
	if ( $force_refresh ) {
		delete_transient( 'gcs_github_latest_release' );
		delete_transient( 'gcs_github_update_failure' );
		delete_transient( 'gcs_github_update_error' );
	}

	if ( ! $force_refresh ) {
		$release = get_transient( 'gcs_github_latest_release' );

		if ( false !== $release ) {
			return $release;
		}

		if ( get_transient( 'gcs_github_update_failure' ) ) {
			return false;
		}
	}

	$feed_url = 'https://github.com/MohammadZain/site-7d3q9m2x/releases.atom';
	if ( $force_refresh ) {
		$feed_url = add_query_arg( 'gcs_check', wp_generate_uuid4(), $feed_url );
	}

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

	$force_refresh = '1' === get_transient( 'gcs_github_force_update_check' );
	$release       = gcs_get_latest_github_release( $force_refresh );

	if ( ! is_array( $release ) || empty( $release['version'] ) || empty( $release['package'] ) ) {
		return $transient;
	}

	if ( version_compare( $release['version'], $theme->get( 'Version' ), '>' ) ) {
		if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
			$transient->response = array();
		}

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

function gcs_force_github_theme_update_check() {
	if ( ! current_user_can( 'update_themes' ) ) {
		wp_die( esc_html__( 'You are not allowed to check theme updates.', 'game-cure-studio' ) );
	}

	check_admin_referer( 'gcs_check_theme_updates' );
	delete_site_transient( 'update_themes' );
	set_transient( 'gcs_github_force_update_check', '1', 2 * MINUTE_IN_SECONDS );

	wp_update_themes();

	delete_transient( 'gcs_github_force_update_check' );
	wp_safe_redirect( add_query_arg( 'gcs_update_checked', '1', admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_post_gcs_check_theme_updates', 'gcs_force_github_theme_update_check' );

function gcs_github_update_admin_notice() {
	if ( ! current_user_can( 'update_themes' ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen || ! in_array( $screen->id, array( 'themes', 'update-core' ), true ) ) {
		return;
	}

	if ( isset( $_GET['gcs_update_checked'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['gcs_update_checked'] ) ) ) {
		echo '<div class="notice notice-success"><p>';
		esc_html_e( 'Theme update check complete. Check the theme card or Dashboard → Updates for available updates.', 'game-cure-studio' );
		echo '</p></div>';
	}

	$message = get_transient( 'gcs_github_update_error' );

	if ( false !== $message ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html( sprintf( __( 'Game Cure Studio theme updates: %s', 'game-cure-studio' ), $message ) )
		);
	}

	$check_url = wp_nonce_url(
		admin_url( 'admin-post.php?action=gcs_check_theme_updates' ),
		'gcs_check_theme_updates'
	);

	printf(
		'<div class="notice notice-info"><p>%1$s <a class="button button-secondary" href="%2$s">%3$s</a></p></div>',
		esc_html__( 'Check GitHub now to look for a Game Cure Studio theme update.', 'game-cure-studio' ),
		esc_url( $check_url ),
		esc_html__( 'Check for theme updates', 'game-cure-studio' )
	);
}
add_action( 'admin_notices', 'gcs_github_update_admin_notice' );
