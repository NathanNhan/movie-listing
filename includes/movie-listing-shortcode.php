<?php 

add_shortcode("movie","ml_list_movie");
// [movie title="Latest Movies" count="12" genre="all" pagination="off"]
function ml_list_movie($atts, $content = null) {
   $atts = shortcode_atts(
    array( 
        'title' => 'Latest Movie',
        'count' => '12',
        'genre' => 'all',
        'pagination' => 'off'
    ), $atts);
   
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

   if($movies->have_posts()) {
    //get genre slug 
    $genre = str_replace("-"," ",$atts['genre']);
    $output = '<div class="movie-list">';
    while($movies->have_posts()) {
        $movies->the_post();
        $image = wp_get_attachment_image_src( get_post_thumbnail_id(), "single_post_thumbnail" );
        // var_dump($image);

        $output .= '<div class="movie-col">';
        $output .= '<img class="feat-image" src="'. $image[0] . '"/>';
        $output .= '<h5 class="movie-title">' . get_the_title() . '</h5>';
        $output .= '<a href="' . get_permalink( ) . '"> View Details </a>';
        $output .= '</div>';

    }

    $output .= '</div>';

    wp_reset_postdata();

    return $output;

   }


}

//Taxonomy là màu sắc -> nhiều terms ([màu đỏ,'mau-do'], [màu hồng,'mau-hong'], màu xanh)
// tổng số dữ liệu là bao nhiêu => total_posts => 30