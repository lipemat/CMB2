<?php
declare( strict_types=1 );

if ( \file_exists( __DIR__ . '/local-config.php' ) ) {
	require __DIR__ . '/local-config.php';
} else {
	require __DIR__ . '/default-local-config.php';
}

if ( ! \defined( 'DOMAIN_CURRENT_SITE' ) ) {
	define( 'DOMAIN_CURRENT_SITE', \getenv( 'HTTP_HOST' ) );
}

if ( ! \defined( 'WP_SITE_ROOT' ) ) {
	define( 'WP_SITE_ROOT', \getenv( 'WP_SITE_ROOT' ) );
}

$config_defaults = [
	'ABSPATH'                   => WP_SITE_ROOT . 'wp/',
	'BLOG_ID_CURRENT_SITE'      => 1,
	'BOOTSTRAP'                 => \getenv( 'BOOTSTRAP' ),
	'DB_CHARSET'                => 'utf8mb4',
	'DB_COLLATE'                => '',
	'DB_HOST'                   => 'localhost',
	'DB_NAME'                   => \getenv( 'DB_NAME' ),
	'DB_PASSWORD'               => \getenv( 'DB_PASSWORD' ),
	'DB_USER'                   => \getenv( 'DB_USER' ),
	'PATH_CURRENT_SITE'         => '/',
	'SITE_ID_CURRENT_SITE'      => 1,
	// Separate from the site's, so its mu-plugins, object cache, and uploads stay out of the tests.
	'WP_CONTENT_DIR'            => \sys_get_temp_dir() . '/cmb2-wp-unit/wp-content',
	'WP_CONTENT_URL'            => 'http://' . DOMAIN_CURRENT_SITE . '/wp-content',
	'WP_DEBUG'                  => true,
	'WP_ENVIRONMENT_TYPE'       => 'local',
	'WP_PHP_BINARY'             => 'php',
	'WP_TESTS_CONFIG_FILE_PATH' => __FILE__,
	'WP_TESTS_DIR'              => WP_SITE_ROOT,
	'WP_TESTS_DOMAIN'           => \getenv( 'HTTP_HOST' ),
	// Set the `WP_TESTS_SINGLE_SITE` environment variable to run without multisite.
	'WP_TESTS_MULTISITE'        => '1' !== \getenv( 'WP_TESTS_SINGLE_SITE' ),
	'WP_TESTS_TABLE_PREFIX'     => 'cmb2_',
	'WP_UNIT_DIR'               => \getenv( 'WP_UNIT_DIR' ),
];

foreach ( $config_defaults as $config_default_key => $config_default_value ) {
	if ( ! \defined( $config_default_key ) ) {
		define( $config_default_key, $config_default_value );
	}
}

// WordPress only registers a theme directory which exists.
if ( ! \is_dir( WP_CONTENT_DIR . '/themes' ) ) {
	\mkdir( WP_CONTENT_DIR . '/themes', 0777, true );
}
