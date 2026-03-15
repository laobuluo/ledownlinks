# LeDownLinks

一款适用于 WordPress 文章页的多下载渠道插件，支持在单篇文章底部添加最多 4 个自定义下载按钮。

---

## 功能特性

- **多下载渠道**：每篇文章最多支持 4 个下载按钮
- **自定义按钮样式**：在后台为每个按钮单独设置 CSS 样式
- **自定义按钮文字**：每个按钮可设置独立的显示名称和下载链接
- **文章级控制**：仅在需要展示下载链接的文章中配置即可
- **新标签页打开**：下载链接默认在新标签页中打开

---

## 环境要求

| 项目 | 要求 |
|------|------|
| WordPress | 4.5.0 及以上 |
| PHP | 7.0 及以上 |
| 测试版本 | WordPress 6.7.2 |

---

## 安装步骤

1. 将 `ledownlinks` 文件夹上传到 `/wp-content/plugins/` 目录
2. 在 WordPress 后台 **插件** 列表中激活 **LeDownLinks**
3. 进入 **设置 → LeDownLinks** 配置按钮样式

---

## 使用说明

### 1. 全局按钮样式设置

路径：**设置 → LeDownLinks**

为 4 个按钮分别设置 CSS 样式，例如：

```css
background: #00a0d2; color: #fff; padding: 8px; font-size: 12px;
```

激活插件时会应用默认样式（蓝、青、绿、紫等配色）。

### 2. 文章内下载按钮配置

在编辑文章时，在右侧或下方找到 **下载按钮设置** 元框：

- **按钮文字**：显示在按钮上的文本（如「百度网盘」「123 网盘」）
- **下载链接**：对应的下载地址 URL

仅填写了文字和链接的按钮会在前端显示。

### 3. 前端展示

配置完成后，下载按钮会自动显示在**单篇文章**正文内容底部。

---

## 文件结构

```
ledownlinks/
├── ledownlinks.php          # 主插件文件，入口与激活逻辑
├── includes/
│   ├── admin-settings.php   # 后台设置页面（按钮样式）
│   ├── post-meta.php        # 文章编辑页元框（按钮内容）
│   └── frontend-display.php # 前端按钮展示与样式输出
├── readme.txt               # WordPress 官方 readme
└── README.md                # 本说明文档
```

---

## 技术说明

- **数据存储**：按钮样式保存在 `ledownlinks_styles` 选项中；每篇文章的按钮数据保存在 `_ledownlinks_buttons` 文章元数据中
- **安全**：使用 `wp_nonce_field` 和 `wp_verify_nonce` 校验保存请求
- **输出**：使用 `esc_url()`、`esc_html()`、`esc_attr()` 等函数进行输出转义

---

## 插件团队和技术支持

[老蒋](https://www.laojiang.me/)（老蒋和他的伙伴们），本着资源共享原则，在运营网站过程中用到的或者是有需要用到的主题、插件资源，有选择的免费分享给广大的网友站长，希望能够帮助到你建站过程中提高效率。

感谢团队成员，以及网友提出的优化工具的建议，才有后续产品的不断迭代适合且满足用户需要。不能确保100%的符合兼容网站，我们也仅能做到在工作之余不断的接近和满足你的需要。

| 类目            | 信息                                                         |
| --------------- | ------------------------------------------------------------ |
| 插件更新地址    | https://www.laojiang.me/6090.html                            |
| 团队成员        | [老蒋](https://www.laojiang.me/)、老赵、[CNJOEL](https://www.rakvps.com/)、木村 |
| 支持网站        | [乐在云](https://www.lezaiyun.com/)、主机评价网              |
| 建站资源推荐    | [便宜VPS推荐](https://www.zhujipingjia.com/pianyivps.html)、[美国VPS推荐](https://www.zhujipingjia.com/uscn2gia.html)、[外贸建站主机](https://www.zhujipingjia.com/wordpress-hosting.html)、[SSL证书推荐](https://www.zhujipingjia.com/two-ssls.html)、[WordPress主机推荐](https://www.zhujipingjia.com/wpblog-host.html) |
| 提交WP官网（F） |                                                              |



![](wechat.png)

---

## 更新日志

### 1.0.0
- 首次发布
- 支持 4 个下载按钮
- 支持自定义按钮样式与链接

---

## 许可证

GPLv2 或更高版本
