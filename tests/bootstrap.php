<?php
/**
 * PHPUnit bootstrap file.
 *
 * @package Contact_Api_Plugin
 */

$_tests_dir = 'E:/wp-tests/wordpress-tests-lib';
require_once $_tests_dir . '/includes/functions.php';

tests_add_filter( 'muplugins_loaded', function () {
    require dirname( __DIR__ ) . '/contact-api-plugin.php';
});

// Load PHPUnit Polyfills
require dirname( __DIR__ ) . '/vendor/autoload.php';
define( 'WP_PHP_BINARY', 'E:/xampp2/php/php.exe' );
require $_tests_dir . '/includes/bootstrap.php';