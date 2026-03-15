<?php
// 注册设置菜单
add_action('admin_menu', 'ledownlinks_add_admin_menu');
add_action('admin_init', 'ledownlinks_settings_init');

function ledownlinks_add_admin_menu() {
    add_options_page(
        'LeDownLinks 设置',
        'LeDownLinks',
        'manage_options',
        'ledownlinks',
        'ledownlinks_options_page'
    );
}

function ledownlinks_settings_init() {
    register_setting('ledownlinks_settings', 'ledownlinks_styles');

    add_settings_section(
        'ledownlinks_styles_section',
        '按钮样式设置',
        'ledownlinks_styles_section_callback', // 这里需要定义回调函数
        'ledownlinks_settings'
    );

    for ($i = 1; $i <= 4; $i++) {
        add_settings_field(
            'ledownlinks_button_' . $i . '_style',
            '按钮 ' . $i . ' 样式',
            'ledownlinks_button_style_render',
            'ledownlinks_settings',
            'ledownlinks_styles_section',
            ['button_index' => $i]
        );
    }
}

// 添加缺失的回调函数
function ledownlinks_styles_section_callback() {
    echo '<p>在这里设置每个按钮的 CSS 样式。你可以为每个按钮单独设置样式。<a href="https://www.laojiang.me/6090.html">插件介绍</a>（公众号：老蒋朋友圈）</p>';
}

function ledownlinks_button_style_render($args) {
    $index = $args['button_index'];
    $options = get_option('ledownlinks_styles');
    $style = $options['button_' . $index] ?? '';
    ?>
    <textarea name="ledownlinks_styles[button_<?php echo $index; ?>]" 
              rows="5" cols="50"><?php echo esc_textarea($style); ?></textarea>
    <p class="description">示例：background: #00a0d2; color: #fff; padding: 8px;font-size:12px;</p>
    <?php
}

function ledownlinks_options_page() {
    ?>
    <div class="wrap">
        <h2>LeDownLinks设置</h2>
        <form action="options.php" method="post">
            <?php
            settings_fields('ledownlinks_settings');
            do_settings_sections('ledownlinks_settings');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}