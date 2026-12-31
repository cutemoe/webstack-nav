# WebStack-Nav

WebStack 网址导航 Typecho 主题（二次开发版）。

基于 [LightAPIs/WebStackTypechoTheme](https://github.com/LightAPIs/WebStackTypechoTheme) v1.4.0 复制改名而来，原主题不动，本仓库作为后续迭代的基板。

## 与上游 v1.4.0 的初始差异

- 主题名改为 `WebStack-Nav`（目录名、主题信息、设置页标题）
- 设置页「关于主题」增加本项目地址，保留上游致谢
- 默认 LOGO / Favicon 地址改为跟随当前主题目录，不再写死 `/usr/themes/WebStack/...`

## 安装

把整个目录上传到站点 `usr/themes/WebStack-Nav`，然后到 Typecho 后台「外观」启用。

主题设置是跟着主题名走（`theme:WebStack-Nav`），和原 `WebStack` 的设置互不影响，可以随时切换对比。

## 依赖

- Typecho 1.2.x / 1.3.x
- 可选：[EnablePostsOrder](https://github.com/LightAPIs/EnablePostsOrder)（文章排序）

## 数据约定

导航结构沿用 WebStack 的习惯：

- 一个导航链接 = 一篇 `post` 类型的文章，自定义字段 `url`、`text`、`logo`
- 一个分组 = 一个分类；分类的缩略名（slug）即 Font Awesome 图标名，前台显示为 `fa-<slug>`

## 致谢

- [WebStack](https://github.com/WebStackPage/WebStackPage.github.io)
- [WebStack_钻芒二开版](https://github.com/wclk/WebStack_ZMKI)
- [LightAPIs/WebStackTypechoTheme](https://github.com/LightAPIs/WebStackTypechoTheme)
