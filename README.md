# 熙鹤轻量论坛v1 — 部署与运维文档

## 版本定位

轻量论坛线的初始版本，形成于 2024-06-15，在十个版本目录中排第 1。程序为 PHP + MySQL 的传统多页面应用，无框架、无 Composer 依赖、无前端构建步骤，全部业务脚本可直接由 Web 服务器解释执行。本版本确立发帖审核流程，后续版本在此基础上扩展社交与商业化模块。

## 技术架构

**运行模型**：每个页面是一次独立 HTTP 请求，公共逻辑由 `cofd/common.php` 引入，`install/inl.sql` 建表。没有路由层，URL 对应真实文件路径。

**配置层**：`config.php` 只有 `$db_host`、`$db_user`、`$db_pass`、`$db_name` 四个变量，初始值为 `localhost / 555555 / 555555 / 555555`。本版本不存在 `setting.php`，站点名称等常量写在各页面内。`cofd/common.php` 以 `__DIR__.'/../config.php'` 引入配置，使用 `new mysqli` 建立连接，结果保存到全局变量 `$conn`，连接失败时直接 `die`。

**数据库层**：`install/inl.sql` 建 4 张表，均为 MyISAM，未声明字符集，未调用 `set_charset`：

| 表 | 关键字段 | 说明 |
|---|---|---|
| `users` | `username`, `password` | 后台账号表，种子数据 `admin/123456`，无主键 |
| `user` | `id`, `username`, `password`, `tximg`, `uname` | 前台用户表，`id` 为 `rand()` 生成的 7 位数字，`tximg` 存头像 URL |
| `post` | `id`, `phead`, `pbody`, `zt`, `fromer` | 帖子表，`zt='0'` 待审、`'1'` 通过，`fromer` 存发帖人 `user.id` |
| `mail` | `id`, `title`, `content`, `user_for` | 公告表，`user_for='0'` 表示全员 |

**会话与鉴权**：登录态由 Cookie `user_key` 与浏览器 `sessionStorage.user` 双载体构成，值均为 `user.id`。没有 `session_start()`，没有 token，密码明文存储与比对。`cofd/safetp.php` 引入 `cofd/blacklist.php` 做 IP 黑名单匹配，并把服务端 cookie 值注入页面，由前端比对 `sessionStorage.user`，不一致则跳 `/ban.php`。后台另用 `sessionStorage.users` 保存管理员名，`cofd/locokie.php` 负责校验。

**请求流程**：

1. 发帖：`user/zgsq.php` 表单 → `user/callplus.php?title=&content=&id=`，生成 8 位不重复帖子 ID，`INSERT` 时 `zt='0'`，跳转 `../user/`。
2. 详情：`user/gctdxq.php?id=`，`GET id` 直接拼入 SQL，`zt='0'` 时终止输出。
3. 登录：`user/login.php` → `user/calllog.php`，明文比对后写 `user_key` 与 sessionStorage，跳转 `./index.php`。
4. 后台登录：`admin/login.php` → `admin/call/calllog.php`，写 `sessionStorage.users`。

**文件存储**：无上传落盘逻辑，头像存外链 URL。写入操作包括 `ban.php` 写 `cofd/blacklist.php`、`install/call.php` 写 `config.php`、`admin/call/callbo.php` 等写 `admin/xuplwzxy/xydoc.php`，均无文件锁。`.htaccess` 与 `nginx.htaccess` 都是空文件，无伪静态规则。

## 运行环境

- PHP 7.4 及以上。`cofd/common.php` 用 `version_compare` 校验，低于 7.4.0 时输出"php版本必须是7.4及以上"并退出。
- MySQL，需支持 MyISAM。
- Web 服务器须允许 PHP 脚本执行；`user/`、`cofd/`、`admin/xuplwzxy/` 目录需对 Web 进程可写。
- 程序使用 `/ban.php`、`/wh.php` 等站点根绝对路径跳转，必须部署在域名根目录。

## 功能模块

- 用户注册：四位图形验证码，用户名上限 10 字符，`user/callreg.php` 以 `rand()` 生成数字 ID。
- 用户登录：`user/calllog.php` 明文比对口令，写 cookie 与 sessionStorage。
- 发帖与审核：`user/zgsq.php` 提交，`user/callplus.php` 落库并置待审，后台 `admin/set.php` 审核。
- 浏览与检索：`user/gctd.php` 列表分页，`user/callsearch.php` 标题搜索，`user/gctdxq.php` 只读详情。
- 资料修改：`user/forme.php`、`user/update.php` 更新用户名与头像外链。
- 站内通知：`user/notice.php` 读取 `mail` 表公告。
- 后台管理：`admin/set.php` 提供站点设置、帖子列表、帖子审核、公告管理。
- 管理员资料：`admin/call/callbo.php`、`admin/call/callxywz.php` 等将配置写入 `admin/xuplwzxy/xydoc.php`。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台入口、审核、站点设置 | `xuplwzxy/` 下的 PHP 配置文件需可写 |
| `api/` | 空目录或占位 | 后续版本用于聊天室配置 |
| `ast/` | 样式、脚本、字体 | 静态资源，可直接 CDN 化 |
| `cofd/` | 公共连接、黑名单、登录校验 | `blacklist.php` 需可写 |
| `install/` | 安装表单、SQL 导入、建表脚本 | 安装完成后须删除 |
| `pay/` | 支付占位 | 本版本无支付逻辑 |
| `user/` | 前台页面与处理脚本 | 部分脚本直接拼 SQL |
| `yhxplus/` | 鉴权资源占位 | 本版本未启用 |

## 部署

1. 将目录内容部署到站点根目录，确认可经由 `http://域名/index.php` 访问。
2. 创建 MySQL 数据库，将 `config.php` 四项参数改为实际凭据。
3. 访问 `/install/`，按表单填写数据库信息。`install/call.php` 逐行读取 `inl.sql` 执行，随后覆写 `config.php`。
4. 手工删除整个 `install/` 目录。本版本没有 `safebe.php` 自清理机制。
5. 修改 `users` 表与 `user` 表中的默认口令 `123456`。
6. 设置目录权限：`user/`、`cofd/`、`admin/xuplwzxy/` 可写，其余只读。
7. 验证：访问前台注册与登录，后台使用 `admin/123456` 登录并审核一篇测试帖。

## 版本变更

初始版本，无前序版本。

## 运维注意事项

**备份范围**：MySQL 整库（4 张表）；`config.php`；`cofd/blacklist.php`；`admin/xuplwzxy/xydoc.php`；静态资源目录。由于头像为外链，用户头像不在本地备份范围内。

**安全事项**：

- `ban.php` 被访问即把当前 IP 写入黑名单，无后台解封脚本。误触后需手工编辑 `cofd/blacklist.php` 删除对应 IP。
- 口令明文存储，业务脚本存在 SQL 拼接（`user/gctdxq.php`、`user/update.php`），不应暴露在公网环境而不加防护。
- `user_key` 未设置 HttpOnly、Secure、SameSite；退出只删除 `sessionStorage.user`，不清除 Cookie，浏览器关闭前仍会被识别为登录。
- 不要给 Web 用户整个源码目录的写权限，仅需上述三个目录可写。

**故障排查**：

- 页面显示"连接失败"：检查 `config.php` 凭据是否仍为占位值。
- 全站跳 `ban.php`：检查 `sessionStorage.user` 与 `user_key` 是否一致，以及 `cofd/blacklist.php` 是否误写本机 IP。
- 发帖后前台不可见：检查 `post.zt` 是否仍为 `0`，到后台审核。
- 安装后访问异常：确认 `install/` 已删除，`config.php` 已被正确覆写。

**外部依赖**：默认头像外链 `keaitupian.cn`、后台 QQ 头像 `q1.qlogo.cn`、前端 CDN `cdn.bootcss.com`、`fonts.googleapis.com`。离线环境下头像与字体不可用，但不影响业务功能。

## 已知限制

- 无回帖或评论模块，`post` 表不含回复记录。
- 无聊天室、私信、商城、签到、邮箱验证与在线支付。
- 密码明文，Cookie 无安全属性，退出不彻底。
- `.htaccess` 为空，无目录索引禁止与敏感文件保护。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
