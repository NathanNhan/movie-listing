<?php 

add_shortcode("movie","ml_list_movie");
// [movie title="Latest Movies" count="12" genre="all" pagination="off"]
function ml_list_movie() {
   $atts = shortcode_atts(
    array( 
        'title' => 'Latest Movie',
        'count' => '12',
        'genre' => 'all',
        'pagination' => 'off'
    ), $atts
   );
   
   $pagination = $atts['pagination'] == 'on' ? false : true;

   $paged = get_query_var('paged') ? get_query_var('paged') : 1;
   
   //Kiểm tra thể loại phim
   if($atts['genre'] == 'all') {
    $terms = '';
   } else {
    $terms = array( 
        array(
            'taxonomy' => 'movie_genre',
            'field'    => 'slug',
            'terms'    => $atts['genre']
        ) 
    );

   }

   //Query Args
   $args = array(
    'post_type' => 'movie',
    'post_status' => 'publish',
    'orderBy'    => 'menu_order',
    'order'      => 'ASC',
    'no_found_rows' => $pagination,
    'posts_per_page' => $atts['count'],
    'paged'        => $paged,
    'tax_query'   => $terms
   );

   $movies = new WP_Query($args);
}

//Taxonomy là màu sắc -> nhiều terms ([màu đỏ,'mau-do'], [màu hồng,'mau-hong'], màu xanh)
// tổng số dữ liệu là bao nhiêu => total_posts => 30