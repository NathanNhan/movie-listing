<?php 


// Register Custom Post Type
function register_movie_post_type() {
    $labels = array(
        'name'                  => _x('movies', 'Post Type General Name', 'text-domain'),
        'singular_name'         => _x('movie', 'Post Type Singular Name', 'text-domain'),
        'menu_name'            => __('movies', 'text-domain'),
        'all_items'            => __('All movies', 'text-domain'),
        'add_new_item'         => __('Add New movie', 'text-domain'),
        'add_new'              => __('Add New', 'text-domain'),
        'edit_item'            => __('Edit movie', 'text-domain'),
        'update_item'          => __('Update movie', 'text-domain'),
        'search_items'         => __('Search movie', 'text-domain'),
    );

    $args = array(
        'label'                 => __('movie', 'text-domain'),
        'labels'                => $labels,
        'supports'              => ["title","thumbnail"],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_icon'             => 'dashicons-video-alt2',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
    );

    register_post_type('movie', $args);
}
add_action('init', 'register_movie_post_type', 0);






// Register Custom Taxonomy
function register_movie_genre_taxonomy() {
    $labels = array(
        'name'                       => _x('genres', 'Taxonomy General Name', 'text-domain'),
        'singular_name'              => _x('genre', 'Taxonomy Singular Name', 'text-domain'),
        'menu_name'                  => __('genres', 'text-domain'),
        'all_items'                  => __('All genres', 'text-domain'),
        'parent_item'                => __('Parent genre', 'text-domain'),
        'parent_item_colon'          => __('Parent genre:', 'text-domain'),
        'new_item_name'              => __('New genre Name', 'text-domain'),
        'add_new_item'               => __('Add New genre', 'text-domain'),
        'edit_item'                  => __('Edit genre', 'text-domain'),
        'update_item'                => __('Update genre', 'text-domain'),
        'view_item'                  => __('View genre', 'text-domain'),
        'search_items'               => __('Search genres', 'text-domain'),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'publicly_queryable'         => true,
        'show_ui'                    => true,
        'show_in_menu'               => false,
        'show_in_nav_menus'          => true,
        'show_in_rest'               => true,
        'rest_base'                  => 'movie_genre',
        'show_tagcloud'              => true,
        'show_in_quick_edit'         => false,
        'show_admin_column'          => true,
    );

    register_taxonomy('movie_genre', ["movie"], $args);
}
add_action('init', 'register_movie_genre_taxonomy', 0);