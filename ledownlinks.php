<?php
/*
Plugin Name: LeDownLinks
Plugin URI: https://www.lezaiyun.com/872.html
Description: WordPress自定义下载按钮到文章页底部。公众号：老蒋朋友圈。
Version: 1.0
Author: 老蒋和他的伙伴们
Author URI: https://www.lezaiyun.com/
Requires PHP: 7.0
*/

if (!defined('ABSPATH')) exit;

// 包含必要文件
require_once plugin_dir_path(__FILE__) . 'includes/admin-settings.php';
require_once plugin_dir_path(__FILE__) . 'includes/post-meta.php';
require_once plugin_dir_path(__FILE__) . 'includes/frontend-display.php';

// 插件激活时设置默认样式
register_activation_hook(__FILE__, 'ledownlinks_set_default_styles');

function ledownlinks_set_default_styles() {
    $default_styles = [
        'button_1' => 'background: #0073aa; color: #fff; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block; margin: 5px;',
        'button_2' => 'background: #00a0d2; color: #fff; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block; margin: 5px;',
        'button_3' => 'background: #46b450; color: #fff; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block; margin: 5px;',
        'button_4' => 'background: #826eb4; color: #fff; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block; margin: 5px;',
    ];

    // 如果还没有设置样式，则保存默认样式
    if (!get_option('ledownlinks_styles')) {
        update_option('ledownlinks_styles', $default_styles);
    }
}