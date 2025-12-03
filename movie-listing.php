<?php

/*
 * Plugin Name:       Movie Listing
 * Plugin URI:        https://trongnhandev.com/plugins/the-basics/
 * Description:       Display movie listing in website.
 * Version:           1.0.0
 * Requires at least: 4.0
 * Requires PHP:      7.4
 * Author:            Trong Nhan Dev
 * Author URI:        https://trongnhandev.com/
 * Text Domain:       movie-listing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if(! defined('MPD_PLUGIN_VERSION')) {
    define('MPD_PLUGIN_VERSION','1.0.1');
}

if(! defined('MPD_PLUGIN_DIR_PATH')) {
    define('MPD_PLUGIN_DIR_PATH',plugin_dir_path(__FILE__));
}

if(! defined('MPD_PLUGIN_DIR_URL')) {
    define('MPD_PLUGIN_DIR_URL',plugin_dir_url(__FILE__));
}


require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-scripts.php";

if(is_admin()) {
    require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-cpt.php";
    require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-settings.php";
    require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-fields.php";
    require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-reorder.php";
}

require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-shortcode.php";

















  
  
 
  

