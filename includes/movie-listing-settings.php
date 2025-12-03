<?php 


// Đăng ký Setting vào trang Reading
add_action('admin_init', 'ml_register_settings');

function ml_register_settings() {
    // Đăng ký setting
    register_setting(
        'reading',                    // Option group - sử dụng 'reading' để hiển thị trong trang Reading
        'ml_setting_show_editor',     // Option name
        array(
            'type' => 'boolean',
            'sanitize_callback' => 'ml_sanitize_checkbox',
            'default' => false
        )
    );

    //ml_setting_show_editor => true
    
    // Thêm settings section vào trang Reading
    add_settings_section(
        'ml_setting_group',           // Section ID
        'ML Settings',                // Section title
        'ml_settings_section_callback', // Callback
        'reading'                     // Page - 'reading' để hiển thị trong Settings → Reading
    );
    
    // Thêm settings field
    add_settings_field(
        'ml_setting_show_editor',     // Field ID
        'Show Editor',                // Field title
        'ml_setting_show_editor_callback', // Callback
        'reading',                    // Page - 'reading'
        'ml_setting_group'            // Section
    );
}

// Callback cho section (mô tả cho section)
function ml_settings_section_callback() {
    echo '<p>Cấu hình hiển thị editor cho Movie Listing.</p>';
}

// Callback hiển thị checkbox field
function ml_setting_show_editor_callback() {
    $value = get_option('ml_setting_show_editor', false);
    ?>
    <label for="ml_setting_show_editor">
        <input type="checkbox" 
               id="ml_setting_show_editor" 
               name="ml_setting_show_editor" 
               value="1" 
               <?php checked(1, $value, true); ?> />
        Bật hiển thị editor
    </label>
    <p class="description">Chọn để hiển thị editor trên trang.</p>
    <?php
}

// Sanitize checkbox value
function ml_sanitize_checkbox($input) {
    return ($input == 1) ? 1 : 0;
}