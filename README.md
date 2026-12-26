# 孜然导航系统 V3.3

> 一套 PHP + MySQL 的网址导航（目录站）系统：前台模板、用户中心、后台管理、采集任务、在线充值支付与在线安装器一应俱全，解压即用，不依赖 Composer。
>
> 作者：**孜然 (Cumin)**　｜　协议：**MIT**　｜　版本：**V3.3**（`ZR_VERSION`）

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-5.6%20~%207.4-777bb3.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.6%2B-4479a1.svg)](https://www.mysql.com/)

- GitHub：<https://github.com/2937978586/zr_nav_v3>
- Gitee：<https://gitee.com/qq2937978586/zr_nav_v3>
- 作者主页：<https://github.com/2937978586>

---

## 简介

孜然导航系统是一套老派的 PHP 单入口网址目录站：`index.php` 负责把 `?mod=xxx` 路由到 `template/dao/` 下对应的模板文件，`common/` 是核心层（连库、缓存、模板引擎、函数库、AJAX 接口），`admin/` 与 `user/` 分别是管理员后台和普通用户中心，`other/` 是各种收款渠道的对接文件。

系统采用自研的轻量结构（`ZrWeb` + `Mudao` 表名前缀），没有使用任何 PHP 框架，PHP 5.6 环境即可跑起来，方便二次开发和魔改。

> 演示/默认文案里的“木木导航”是早期模板遗留的占位字样，安装后可在后台「网站配置」里改成自己的站名。

---

## 功能特性

### 前台（`template/dao/`）

- 首页置顶推荐、站点分类、站点详情、文章资讯、排行榜
- 全站搜索、收录申请、关于我们、排行榜页
- 站点统计：总浏览 / 月浏览 / 日浏览，点击跳转计数（`goto.php`）
- 自动生成 `sitemap.xml` / `sitemap.txt`（`common/Api/sitemap/`）
- 在线获取站点 TDK（`common/Api/zr_tdk.php`）
- 模板配置可在后台切换或修改（`template/dao/MuBanSet/`）

### 用户中心（`user/`）

- 注册 / 登录 / QQ 扫码登录（`qrlogin.php`）、验证码（`code.php`）
- 站点与文章投稿、待审管理、个人站点列表、编辑
- 广告投放与购买、余额充值、权限自助升级、签到
- 站内消息、在线聊天（`chat.php`）
- 支付跳转入口（`user/ZR_pay.php`）

### 后台管理（`admin/`）

| 模块 | 能力 |
|---|---|
| 控制面板 | 站点概览、在线聊天、前台入口 |
| 数据管理 | 支付订单、发信记录、运行日志 |
| 用户管理 | 用户列表、添加用户、用户配置 |
| 站点管理 | 分类列表 / 添加分类、站点列表 / 添加站点、待审站点 |
| 文章管理 | 文章分类、文章列表 / 发布文章、待审文章 |
| 采集管理 | 采集规则、采集任务、采集监控 |
| 拓展管理 | 友链、广告、黑白名单、站点克隆 |
| 系统管理 | 前台模板、模板配置、导航列表、网站配置、邮箱发信、支付接口 |
| 服务管理 | 模板商店、推广词汇、静态规则（伪静态一键复制）、版本检测 |

### 在线支付（`other/`）

- 支付宝：当面付（`f2fpay`）、PC/手机（`alipay`）
- 微信：Native 扫码（`wxpay`）、H5（`wxwap`）、JSAPI（`wxjspay`）、小微商户（`micro`）
- QQ 钱包：Native / 公众号（`qqpay`、`qqwappay`）
- 易支付（`epay`）、码支付（`codepay`）
- 所有渠道的商户号、密钥均存放在数据库配置表里（后台「系统设置 → 支付接口」填写），**源码里不含任何真实密钥**

### 邮件

- `common/PHPMailer/` 内置 PHPMailer，后台「邮箱发信」配置 SMTP，用于注册验证码、找回密码等

---

## 运行环境

| 项 | 要求 | 说明 |
|---|---|---|
| PHP | **5.6 ~ 7.2（推荐）**，7.3 / 7.4 可用 | `common/common.php` 启动即检测版本：`> 7.4` 或 `< 5.6` 直接终止；安装器推荐 PHP 5.6–7.2 |
| MySQL | 5.6+ | 字符集 utf8，表前缀 `mudao_` |
| 扩展 | mysqli / pdo_mysql、curl、gd、mbstring | 无扩展框架依赖，无需 Composer |
| Web 服务器 | Nginx（推荐）或 Apache | Nginx 伪静态见下文；Apache 可在后台「服务管理 → 静态规则」复制 |

---

## 安装步骤

1. 上传全部文件到站点根目录（建议站点根目录直接就是项目根目录）
2. 配置伪静态（见下方 Nginx 规则）
3. 浏览器访问 `http://你的域名/install/`，按 6 步在线安装器操作：
   1. 同意服务协议
   2. 检查安装环境
   3. 填写数据库信息（会写入 `config.php`）
   4. 创建数据表（导入 `install/sql.sql`）
   5. 填写站长 QQ
   6. 完成安装（自动生成 `install/common.lock`）
4. 安装完成后进入后台：`/admin/login.php`

> **默认管理员账号**：`admin` / `123456`（写入自 `install/sql.sql` 的初始配置）。
> 上线前请务必在后台「账户信息」里修改，并删除或重命名 `install/` 目录。

### Nginx 伪静态

`ngix.txt` 即完整规则，直接贴进 `server {}`：

```nginx
if (!-d $request_filename){
    set $rule_0 1$rule_0;
}
if (!-f $request_filename){
    set $rule_0 2$rule_0;
}
if ($rule_0 = "21"){
 rewrite ^/site_([0-9]+)\.html$ /?mod=site&id=$1;
}
 rewrite ^/sort_([0-9]+)\.html$ /?mod=sort&id=$1;
 rewrite ^/class_([0-9]+)\.html$ /?mod=class&id=$1;
 rewrite ^/post_([0-9]+)\.html$ /?mod=post&id=$1;
 rewrite ^/vip_([0-9]+)\.html$ /?mod=vip&id=$1;
 rewrite ^/sitemap.xml$ /common/Api/sitemap/sitemap.php;
 rewrite ^/sitemap.txt$ /common/Api/sitemap/sitemap2.php;
 rewrite ^/([a-zA-Z0-9_-]+).html$ /index.php?mod=$1;
```

后台「服务管理 → 静态规则」会按当前 Web 服务器给出对应的 Nginx / Apache 规则，可直接复制。

### Apache

```apache
<IfModule mod_rewrite.c>
  Options +FollowSymlinks
  RewriteEngine On
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteCond %{REQUEST_FILENAME} !-f
  ErrorDocument 404 /?mod=404
  RewriteRule ^site_([0-9]+)\.html$ ?mod=site&id=$1
  RewriteRule ^sort_([0-9]+)\.html$ ?mod=sort&id=$1
  RewriteRule ^class_([0-9]+)\.html$ ?mod=class&id=$1
  RewriteRule ^post_([0-9]+)\.html$ ?mod=post&id=$1
  RewriteRule ^vip_([0-9]+)\.html$ ?mod=vip&id=$1
  RewriteRule ^sitemap.xml$ common/Api/sitemap/sitemap.php
  RewriteRule ^sitemap.txt$ common/Api/sitemap/sitemap2.php
  RewriteRule ^([a-zA-Z0-9_-]+).html$ index.php?mod=$1
</IfModule>
```

---

## 目录结构

```
├── index.php               单入口，按 ?mod= 路由到模板
├── goto.php                外链跳转与点击计数
├── cron.php                采集任务触发入口（?zr=Collect&cronkey=配置里的密钥）
├── config.php              数据库配置（安装器写入；仓库内为空占位）
├── ngix.txt                Nginx 伪静态规则
├── 404.html                静态 404 页
├── admin/                  后台管理
│   ├── login.php           后台登录
│   ├── index.php           后台框架 / 菜单
│   ├── view.php            控制面板
│   ├── site_list.php       站点与分类
│   ├── post_list.php       文章与分类
│   ├── collect_list.php    采集规则与任务
│   ├── ad_list.php         广告管理
│   ├── link_list.php       友情链接
│   ├── user_list.php       用户管理
│   ├── nav_list.php        导航管理
│   ├── md_list.php         黑白名单
│   ├── set_zrdao.php       网站配置 / 模板 / 邮箱 / 支付
│   ├── ZrWeb.php           静态规则 / 版本检测 / 服务
│   ├── edi_zrdao.php       内容编辑器（大文件）
│   ├── list.php            订单 / 发信 / 日志列表
│   ├── chat.php            在线聊天
│   ├── ajax.php            后台 AJAX 接口
│   └── page/               后台页面模板
├── user/                   用户中心（结构与后台对应）
├── template/dao/           默认前台模板
│   ├── index.php  sort.php  site.php  class.php  post.php  vip.php  apply.php  ...
│   └── MuBanSet/           模板配置与模板函数库
├── common/                 核心层（原 ZR/ 目录）
│   ├── common.php          引导：常量、会话、连库、配置
│   ├── db.class.php        数据库封装
│   ├── cache.class.php     配置缓存
│   ├── function.php        工具函数
│   ├── member.php          登录态校验
│   ├── sysmsg.php          提示页
│   ├── ajax.php            前台 AJAX 接口
│   ├── ValidateCode.class.php  验证码
│   ├── Muban/              模板引擎
│   ├── PHPMailer/          邮件库
│   ├── Api/                TDK 抓取与 sitemap
│   └── ico/                站点图标抓取与 favicon
├── other/                  支付渠道与异步回调
│   ├── alipay/ f2fpay/ wxpay/ qqpay/ epay/ codepay/
│   ├── alipay.php wxpay.php wxwap.php wxwappay.php wxjspay.php
│   ├── qqpay.php qqwappay.php epay_* codepay_* micro_*
│   └── inc.php             支付公共引导
├── assets/                 静态资源（layui、jQuery、layer、ECharts、TinyMCE 等）
└── install/                在线安装器
    ├── index.php           安装向导
    ├── ajax.php            安装接口
    ├── sql.sql             建表脚本（20 张表 + 初始配置）
    ├── agreen.php          服务协议
    ├── update.php          更新日志页
    └── db.class.php        安装期数据库类
```

---

## 数据表

表前缀 `mudao_`，共 21 张，全部在 `install/sql.sql`：

| 表 | 用途 |
|---|---|
| `mudao_config` | 系统配置（键值对：站名、SEO、模板、支付、邮箱等） |
| `mudao_site` | 站点列表（含总/月/日浏览） |
| `mudao_sort_site` | 站点分类 |
| `mudao_post` / `mudao_sort_post` | 文章 / 文章分类 |
| `mudao_nav` | 导航栏 |
| `mudao_pay` | 支付订单 |
| `mudao_link` | 友情链接 |
| `mudao_ad` | 广告位 |
| `mudao_user` | 用户 |
| `mudao_check_site` / `_post` / `_link` / `_ad` | 四类待审队列 |
| `mudao_collect_rule` / `mudao_collect_task` | 采集规则 / 任务 |
| `mudao_mingdan` | 黑白名单 |
| `mudao_mistake` | 报错站点 |
| `mudao_log` | 运行日志 |
| `mudao_code` | 邮箱验证码 |
| `mudao_chat` | 在线聊天 |
| `mudao_qiandao` | 签到奖励 |

---

## 第三方组件

以下组件随源码分发，版权与授权归原作者，具体条款见各自文件头：

| 组件 | 位置 | 授权 |
|---|---|---|
| Layui | `assets/libs/layui/`、`assets/module/` | MIT |
| jQuery | `assets/js/jquery.min.js`、`assets/libs/jquery/` | MIT |
| layer | `assets/layer/` | MIT |
| ECharts | `assets/libs/echarts/` | Apache-2.0 |
| TinyMCE | `assets/libs/tinymce/` | MIT（部分 LGPL） |
| FullCalendar | `assets/libs/fullcalendar/` | MIT |
| Font Awesome 4.7.0 | `assets/css/font-awesome-4.7.0/` | SIL OFL 1.1 / MIT |
| PHPMailer | `common/PHPMailer/` | LGPL-2.1 |
| 支付宝当面付 SDK | `other/f2fpay/` | 支付宝开放平台示例代码 |
| 微信支付 PHP SDK | `other/wxpay/` | 微信支付官方示例代码 |
| QQ 钱包 SDK | `other/qqpay/` | 腾讯官方示例代码 |
| 码支付 / 易支付对接文件 | `other/codepay/`、`other/epay/` | 对应服务商示例代码 |

---

## 本期开源整理

- 目录重命名后的路径修正：`ZR/` → `common/`、`template/ZR/` → `template/dao/`（前台申请、TDK 获取、验证码、favicon、sitemap 伪静态、支付配置引导等 14 个文件 28 处引用）
- 修复用户充值成功后跳转地址 `../ZR/ZR_pay.php` → `../user/ZR_pay.php`
- 修复后台登录 Cookie 的非法 path 参数（`";\r\n"` → `"/"`），登录态在浏览器与 7.4 下都能正常写入
- 兼容 PHP 7.4：`get_magic_quotes_gpc()` 调用加版本判断，避免废弃提示污染 AJAX 的 JSON 输出
- 补回 `common/common.php` 中被清理掉的 `checkCode()` 函数与 `$ZR_uid` 变量，`common/Api/zr_tdk.php`（申请页自动获取 TDK）恢复可用；同时修掉该接口的未定义下标提示、不带协议头的域名也能查询
- 补充 `LICENSE`（MIT）、`README.md`、`.gitignore`
- 除上述路径与兼容性修复外，未改动业务逻辑、模板与数据库结构

---

## 版权与许可

```
@Author      : 孜然
@Url         : zrv7.com
@Qq          : 2937978586
@Product     : 孜然导航系统 V3.3
@Copyright   : (c) 2023-2026 孜然 (Cumin)
```

本项目以 **MIT** 协议开源，详见 [LICENSE](LICENSE)。第三方组件的授权归各自作者所有。
