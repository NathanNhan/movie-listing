<?php 


/**
 * Add Meta Box for Movie Information
 */
function ml_add_metabox_info() {
    add_meta_box(
        'ml_metabox_info',           // ID
        'Movie Information',          // Title
        'ml_metabox_info_callback',  // Callback function
        'movie',                       // Post type (change to 'movie' if you have custom post type)
        'normal',                     // Context
        'high'                        // Priority
    );
}
add_action('add_meta_boxes', 'ml_add_metabox_info');

/**
 * Meta Box Callback Function
 */
function ml_metabox_info_callback($post) {
    // Add nonce for security
    wp_nonce_field('ml_metabox_info_nonce', 'ml_metabox_info_nonce_field');
    
    // Get current values
    $ml_ID = get_post_meta($post->ID, 'ml_ID', true);
    $ml_mppa_rating = get_post_meta($post->ID, 'ml_mppa_rating', true);
    $ml_detail = get_post_meta($post->ID, 'ml_detail', true);
    $ml_detail_info = trim($ml_detail, " ");
    $ml_release_date = get_post_meta($post->ID, 'ml_release_date', true);
    $ml_director = get_post_meta($post->ID, 'ml_director', true);
    $ml_stars = get_post_meta($post->ID, 'ml_stars', true);
    $ml_runtime = get_post_meta($post->ID, 'ml_runtime', true);
    $ml_youtube_id = get_post_meta($post->ID, 'ml_youtube_id', true);
    
    ?>
    <style>
        .ml-metabox-field {
            margin-bottom: 20px;
        }
        .ml-metabox-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .ml-metabox-field input[type="text"],
        .ml-metabox-field input[type="date"],
        .ml-metabox-field select {
            width: 100%;
            padding: 8px;
        }
    </style>
    
    <div class="ml-metabox-wrapper">
        
        <!-- Field 1: ml_ID -->
        <div class="ml-metabox-field">
            <label for="ml_ID">Movie ID:</label>
            <input type="text" id="ml_ID" name="ml_ID" value="<?php echo esc_attr($ml_ID); ?>" />
        </div>
        
        <!-- Field 2: ml_mppa_rating -->
        <div class="ml-metabox-field">
            <label for="ml_mppa_rating">MPAA Rating:</label>
            <select id="ml_mppa_rating" name="ml_mppa_rating">
                <option value="">-- Select Rating --</option>
                <option value="G" <?php selected($ml_mppa_rating, 'G'); ?>>G</option>
                <option value="PG" <?php selected($ml_mppa_rating, 'PG'); ?>>PG</option>
                <option value="PG-13" <?php selected($ml_mppa_rating, 'PG-13'); ?>>PG-13</option>
                <option value="R" <?php selected($ml_mppa_rating, 'R'); ?>>R</option>
                <option value="NC-17" <?php selected($ml_mppa_rating, 'NC-17'); ?>>NC-17</option>
            </select>
        </div>
        
        <!-- Field 3: ml_detail -->
        <div class="ml-metabox-field">
            <label for="ml_detail">Movie Details:</label>

            <?php
            $editor_wp = get_option("ml_setting_show_editor", false);
            if($editor_wp) {
                wp_editor($ml_detail_info, 'ml_detail', array(
                    'textarea_name' => 'ml_detail',
                    'media_buttons' => false,
                    'textarea_rows' => 10,
                    'teeny' => true
                ));

            } else {
                ?>                   
                    <textarea id="ml_detail" name="ml_detail" rows="5" cols="50" style="width: 100%; box-sizing: border-box;" placeholder="Nhập nội dung..."><?=  $ml_detail_info; ?></textarea>
                <?php
            }
            ?>
        </div>
        
        <!-- Field 4: ml_release_date -->
        <div class="ml-metabox-field">
            <label for="ml_release_date">Release Date:</label>
            <input type="date" id="ml_release_date" name="ml_release_date" value="<?php echo esc_attr($ml_release_date); ?>" />
        </div>
        
        <!-- Field 5: ml_director -->
        <div class="ml-metabox-field">
            <label for="ml_director">Director:</label>
            <input type="text" id="ml_director" name="ml_director" value="<?php echo esc_attr($ml_director); ?>" />
        </div>
        
        <!-- Field 6: ml_stars -->
        <div class="ml-metabox-field">
            <label for="ml_stars">Stars (Cast):</label>
            <input type="text" id="ml_stars" name="ml_stars" value="<?php echo esc_attr($ml_stars); ?>" placeholder="e.g., Actor 1, Actor 2, Actor 3" />
        </div>
        
        <!-- Field 7: ml_runtime -->
        <div class="ml-metabox-field">
            <label for="ml_runtime">Runtime:</label>
            <input type="text" id="ml_runtime" name="ml_runtime" value="<?php echo esc_attr($ml_runtime); ?>" placeholder="e.g., 120 minutes" />
        </div>
        
        <!-- Field 8: ml_youtube_id -->
        <div class="ml-metabox-field">
            <label for="ml_youtube_id">YouTube Video ID:</label>
            <input type="text" id="ml_youtube_id" name="ml_youtube_id" value="<?php echo esc_attr($ml_youtube_id); ?>" placeholder="e.g., dQw4w9WgXcQ" />
        </div>
        
    </div>
    <?php
}

/**
 * Save Meta Box Data
 */
function ml_save_metabox_info($post_id) {
    // Check if nonce is set
    if (!isset($_POST['ml_metabox_info_nonce_field'])) {
        return;
    }
    
    // Verify nonce
    if (!wp_verify_nonce($_POST['ml_metabox_info_nonce_field'], 'ml_metabox_info_nonce')) {
        return;
    }
    
    // Check if autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save/Update meta fields
    $fields = array(
        'ml_ID',
        'ml_mppa_rating',
        'ml_detail',
        'ml_release_date',
        'ml_director',
        'ml_stars',
        'ml_runtime',
        'ml_youtube_id'
    );
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            if ($field === 'ml_detail') {
                // For editor field, use wp_kses_post to allow HTML
                update_post_meta($post_id, $field, wp_kses_post($_POST[$field]));
            } else {
                // For other fields, sanitize as text
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}
add_action('save_post', 'ml_save_metabox_info');
?>