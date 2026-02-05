<?php
// 添加元框
add_action('add_meta_boxes', 'ledownlinks_add_meta_box');
add_action('save_post', 'ledownlinks_save_meta_data');

function ledownlinks_add_meta_box() {
    add_meta_box(
        'ledownlinks_buttons',
        '下载按钮设置',
        'ledownlinks_meta_box_html',
        'post',
        'normal',
        'high'
    );
}

function ledownlinks_meta_box_html($post) {
    wp_nonce_field('ledownlinks_save_meta', 'ledownlinks_nonce');
    
    $buttons = get_post_meta($post->ID, '_ledownlinks_buttons', true) ?: [];
    
    for ($i = 1; $i <= 4; $i++) {
        $name = $buttons[$i-1]['name'] ?? '';
        $url = $buttons[$i-1]['url'] ?? '';
        ?>
        <div style="margin-bottom: 15px;">
            <strong>按钮 <?php echo $i; ?>:</strong>
            <input type="text" 
                   name="ledownlinks_button_<?php echo $i; ?>_name" 
                   placeholder="按钮文字"
                   value="<?php echo esc_attr($name); ?>"
                   style="width: 200px; margin-right: 10px;">
            
            <input type="url" 
                   name="ledownlinks_button_<?php echo $i; ?>_url" 
                   placeholder="https://example.com"
                   value="<?php echo esc_url($url); ?>"
                   style="width: 400px;">
        </div>
        <?php
    }
}

function ledownlinks_save_meta_data($post_id) {
    if (!isset($_POST['ledownlinks_nonce']) || 
        !wp_verify_nonce($_POST['ledownlinks_nonce'], 'ledownlinks_save_meta')) {
        return;
    }

    $buttons = [];
    for ($i = 1; $i <= 4; $i++) {
        $name = sanitize_text_field($_POST["ledownlinks_button_{$i}_name"] ?? '');
        $url = esc_url_raw($_POST["ledownlinks_button_{$i}_url"] ?? '');
        
        if ($name && $url) {
            $buttons[] = [
                'name' => $name,
                'url' => $url
            ];
        }
    }

    update_post_meta($post_id, '_ledownlinks_buttons', $buttons);
}