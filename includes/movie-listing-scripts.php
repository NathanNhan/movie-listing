<?php 


add_action("admin_init","load_admin_assets");
function load_admin_assets() {
    wp_enqueue_style('jquery-style','https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/smoothness/jquery-ui.min.css');
    wp_enqueue_style( 'movie-listing-addmin-css', MPD_PLUGIN_DIR_URL . "admin/css/style.admin.css", [], MPD_PLUGIN_VERSION, true );
    wp_enqueue_script( 'movie-listing-admin-js', MPD_PLUGIN_DIR_URL . "admin/js/admin.js", ['jquery','jquery-ui-sortable'], MPD_PLUGIN_VERSION, true );
}



add_action("wp_enqueue_scripts","load_front_assets");

function load_front_assets() {
    wp_enqueue_style( 'movie-listing-public-css', MPD_PLUGIN_DIR_URL . "public/style.css", [], MPD_PLUGIN_VERSION, true );
    wp_enqueue_script( 'movie-listing-public-js', MPD_PLUGIN_DIR_URL . "public/main.js", ['jquery'], MPD_PLUGIN_VERSION, true );
}