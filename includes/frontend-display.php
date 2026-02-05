<?php
// 在前端显示按钮
add_filter('the_content', 'ledownlinks_show_buttons');
add_action('wp_head', 'ledownlinks_add_styles');

function ledownlinks_show_buttons($content) {
    if (!is_single()) return $content;
    
    $buttons = get_post_meta(get_the_ID(), '_ledownlinks_buttons', true);
    if (empty($buttons)) return $content;
    
    $output = '<div class="ledownlinks-buttons" style="margin: 20px 0;">';
    foreach ($buttons as $index => $button) {
        $btn_number = $index + 1;
        $output .= sprintf(
            '<a href="%s" class="ledownlinks-btn ledownlinks-btn-%d" target="_blank">%s</a>',
            esc_url($button['url']),
            $btn_number,
            esc_html($button['name'])
        );
    }
    $output .= '</div>';
    
    return $content . $output;
}

function ledownlinks_add_styles() {
    $styles = get_option('ledownlinks_styles') ?: [];
    
    echo '<style>';
    // 默认按钮样式
    echo '.ledownlinks-btn { 
        padding: 10px 20px; 
        border-radius: 5px; 
        text-decoration: none; 
        display: inline-block;
        background-color:#79bbff;
        color:#ffffff;
        margin: 5px; 
        transition: opacity 0.3s;
    }
    .ledownlinks-btn:hover {
        opacity: 0.9;
    }';

    // 每个按钮的单独样式
    foreach ($styles as $key => $css) {
        $btn_number = str_replace('button_', '', $key);
        echo ".ledownlinks-btn-{$btn_number} { {$css} }\n";
    }
    echo '</style>';
}