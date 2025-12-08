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
    define('MPD_PLUGIN_VERSION','1.0.3');
}

if(! defined('MPD_PLUGIN_DIR_PATH')) {
    define('MPD_PLUGIN_DIR_PATH',plugin_dir_path(__FILE__));
}

if(! defined('MPD_PLUGIN_DIR_URL')) {
    define('MPD_PLUGIN_DIR_URL',plugin_dir_url(__FILE__));
}


require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-scripts.php";


require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-cpt.php";
require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-settings.php";
require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-fields.php";
require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-reorder.php";


require_once MPD_PLUGIN_DIR_PATH . "/includes/movie-listing-shortcode.php";



// single.php -> single-movie.php
function custom_cpt_template_loader( $template ) {
    // 1. Check if it's a single post.
    if ( is_singular( 'movie' ) ) {
        // 2. Define the path to your custom template within the plugin.
        // '__FILE__' is the path to the current plugin file.
        $plugin_template_path = MPD_PLUGIN_DIR_PATH . '/includes/templates/single-movie.php';

        // 3. Check if the template file exists.
        if ( file_exists( $plugin_template_path ) ) {
            // 4. Return the path to the custom template.
            return $plugin_template_path;
        }
    }

    // 5. Fallback: If it's not a single 'product' or the file doesn't exist,
    // return the original $template path (letting the theme handle it).
    return $template;
}
add_filter( 'template_include', 'custom_cpt_template_loader' );












  
  
 
  

