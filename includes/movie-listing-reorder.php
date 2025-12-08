<?php 

add_action('admin_menu','add_custom_order_submenu');
//create submenu page
function add_custom_order_submenu() {
    add_submenu_page(
            'edit.php?post_type=movie',
            'Custom Order',
            'Custom Order',
            'edit_posts',
            'movie-custom-order',
            'render_custom_order_page'
    );
}

//render HTML for submenu - custom order
function render_custom_order_page() {
        $movies = get_posts(array(
            'post_type' => 'movie',
            'posts_per_page' => -1,
            'orderby' => 'menu_order',
            'order' => 'ASC'
        ));
        ?>
        <div class="wrap">
            <h1>Sắp xếp thứ tự Movie</h1>
            <p>Kéo và thả các movie để sắp xếp thứ tự hiển thị</p>
            <div id="save-message"></div>
            
            <ul id="movie-sortable" class="movie-sortable-list">
                <?php foreach ($movies as $movie): ?>
                    <li class="movie-item" data-id="<?php echo $movie->ID; ?>">
                        <span class="dashicons dashicons-menu"></span>
                        <span class="movie-title"><?php echo esc_html($movie->post_title); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            
            <?php if (empty($movies)): ?>
                <p>Chưa có movie nào. Vui lòng tạo movie trước.</p>
            <?php endif; ?>
        </div>

        
        
        <?php
    }




 function save_movie_order() {
    check_ajax_referer('movie_order_nonce', 'nonce');
        
        if (!current_user_can('edit_posts')) {
            wp_send_json_error('Không có quyền');
        }
        
        $order = isset($_POST['order']) ? $_POST['order'] : array();
        // ["30","20","18"]
        // ["20","30","18"]
        foreach ($order as $position => $post_id) {
            wp_update_post(array(
                'ID' => intval($post_id),
                'menu_order' => $position
            ));
        }

        // phim A -> 30 -> 1 (menu_order)
        // phim B -> 20 -> 2 (menu_order)
        // phim C -> 18 -> 3 (menu_order)

        // query sắp xếp theo menu_order

        // phim B -> 20 -> 1 (menu_order)
        // phim A -> 30 -> 2 (menu_order)
        // phim C -> 18 -> 3 (menu_order)


        
        wp_send_json_success();
    }
add_action('wp_ajax_save_movie_order', 'save_movie_order');


//xử lý sortable / kéo thả 

function enqueue_scripts($hook) {
        if ($hook !== 'movie_page_movie-custom-order') return;
        
        wp_add_inline_script('jquery-ui-sortable', "
            jQuery(document).ready(function($) {
                $('#movie-sortable').sortable({
                    placeholder: 'sortable-placeholder',
                    update: function(event, ui) {
                        var order = $(this).sortable('toArray', {attribute: 'data-id'});
                        
                        $.ajax({
                            url: ajaxurl,
                            type: 'POST',
                            data: {
                                action: 'save_movie_order',
                                order: order,
                                nonce: '" . wp_create_nonce('movie_order_nonce') . "'
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#save-message').html('<div class=\"notice notice-success is-dismissible\"><p>Đã lưu thứ tự thành công!</p></div>').fadeIn().delay(3000).fadeOut();
                                }
                            }
                        });
                    }
                });
            });
        ");
    }

add_action('admin_enqueue_scripts', 'enqueue_scripts');



add_action('pre_get_posts', 'set_movie_order');

function set_movie_order($query) {
    if (!is_admin() && $query->get('post_type') === 'movie') {
        $query->set('orderby', 'menu_order');
        $query->set('order', 'ASC');
    }
}




