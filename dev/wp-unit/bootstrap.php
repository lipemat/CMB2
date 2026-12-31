<?php
/**
 * Run the CMB2 test suite with `lipemat/wp-unit`.
 */
declare( strict_types=1 );

$GLOBALS['wp_tests_options']['permalink_structure'] = '/%postname%/';

require __DIR__ . '/wp-tests-config.php';

const CMB2_TESTDATA = __DIR__ . '/../../tests/data';

// Prevent side effects from the current install's plugins.
require_once WP_UNIT_DIR . '/includes/functions.php';
tests_add_filter( 'option_active_plugins', '__return_empty_array', 99 );
tests_add_filter( 'site_option_active_sitewide_plugins', '__return_empty_array', 99 );

tests_add_filter( 'muplugins_loaded', function() {
	// The suite covers admin behavior, such as `cmb2_admin_init`.
	if ( ! \defined( 'WP_ADMIN' ) ) {
		\define( 'WP_ADMIN', true );
	}
	require_once \dirname( __DIR__, 2 ) . '/init.php';
} );

// Load the WP-Unit environment.
require BOOTSTRAP;
