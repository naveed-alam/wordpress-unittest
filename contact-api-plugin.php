<?php
/**
 * Plugin Name: API Testing Plugin
 * Author: Naveed
 */
defined('ABSPATH') || exit;
if ( !defined('CPP_Plugin_Dir') ) {
    define( 'CPP_Plugin_Dir', plugin_dir_path(__FILE__));
}
if ( !defined( 'CPP_Plugin_Url') ) {
    define('CPP_Plugin_Url', plugin_dir_url(__FILE__));
}
require_once CPP_Plugin_Dir . '/vendor/autoload.php';