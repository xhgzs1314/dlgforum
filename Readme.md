# RE1.06-20250116 — 部署与运维文档

## 版本定位

RE 编号线的起点版本，形成于 2025-01-16，在十个版本目录中排第 4。版本标识 `RE-V1.06`，构建标记 `BKUTA-01823`。本版本为稳定性修复版，功能沿用轻量线 2.03，不引入新业务模块，主要解决卡顿、页面失效、移动端适配与安全性问题。

## 技术架构

**运行模型**：多页面 PHP 应用，无框架。`cofd/common.php` 为公共入口，连接建立后执行 `SHOW TABLES LIKE 'shopspfllist'`，缺表跳 `/juk.html`；PHP 版本低于 7.2 时输出提示并退出。

**配置层**：

- `config.php`：四项数据库变量，初值 `localhost / 555555 / 555555 / 555555`。
- `setting.php`：QQ SMTP 参数（`smtp.qq.com:465/ssl`，账号与授权码均为 `1`）；站点数组含标题"熙鹤-轻量论坛"、管理员"熙鹤啊"、联系邮箱 `1466416773@qq.com`。本文件没有 `$version_array`。
- `cofd/safetp.php`：IP 黑名单匹配，读取 `user_key`，向页面注入 `serverUserKey`，前端比对 `sessionStorage.user`。

本版本不存在 `safebe.php` 与 `safe-keep/`，没有安装目录自动清理机制。

**数据库层**：`install/inl.sql` 建 9 张表，与轻量线 2.03 一致，全部 MyISAM，无显式字符集声明：

| 表 | 关键字段 | 说明 |
|---|---|---|
| `users` | `username`, `password` | 后台账号，明文 |
| `user` | `id`, `username`, `password`, `tximg`, `uname`, `spkcin`, `qddate`, `bdmail` | 前台用户与穗币 |
| `post` | `id`, `phead`, `pbody`, `zt`, `fromer` | 帖子，无计数字段 |
| `mail` | `id`, `title`, `content`, `user_for` | 公告 |
| `messages` | `id`, `home`, `homelink`, `tperson` | 私聊会话 |
| `shop` / `shopspfllist` / `kami` / `shopsplist` | 见轻量线 2.03 | 商城与支付 |

无 `comments`、`post_class`、`bar`、`notice_class`，`post` 无 `encourage`/`likes`/`poot`/`timei`/`class` 字段。

**会话与鉴权**：登录脚本 `user/calllog.php` 校验 POST 与 token 后明文比对口令，成功写 `setcookie('user_key', $userId, 0, '/')` 与 `sessionStorage.user/user_nm/sspng`，跳转 `./index.php`。仅支持单账号，无 `user_key_*` 多账号机制。

**人机验证**：`yhxplus/stable/authgame/auth1.1.js` 提供 `auth_game.auth_new(config,curlt)`，返回 `Promise<boolean>`。文件头注释写"参数 curlt 为验证模式、config 为难度"，实际函数签名顺序相反。难度决定敌人数与时间：简单 2 敌/7 秒、中等 4 敌/12 秒、困难 6 敌/17 秒。`curlt=1` 从 `/yhxplus/environment/phaser/dist/phaser.min.js` 加载，`curlt=2` 从 jsDelivr 加载，失败回退 `/ast/phaser/phaser.min.js`。调用点均为 `auth_game.auth_new(1,2)`，分布在 `user/zgsq.php`、`user/spcoins.php`、`user/lgreg.php`、`user/gctd.php`、`user/forme.php`。本版本目录内两个本地 Phaser 回退路径均不存在，仅 CDN 路径可用。

**请求流程**：

1. 发帖：`user/callplus.php` 仅接受 POST，参数 `token`、`title`、`content`、`id`，生成 8 位数字 ID 后 `zt='0'` 落库，跳转 `../user/`。
2. 聊天：`user/send.php` 接收 `message/username/userid/png`，以 `FILE_APPEND` 写 `lts.txt`。
3. 登录：`user/login.php` → `user/calllog.php`。
4. 后台登录：`admin/login.php` → `admin/call/calllog.php`，写 `sessionStorage.users`。

**常量**：`yhalpomxhys0183` 以 `define('token',...)` 出现在 `user/update.php`、`callsearch.php`、`callreg.php`、`callplus.php`、`calllog.php` 五个脚本。

## 运行环境

- PHP 7.2 及以上。
- MySQL，支持 MyISAM。
- 可写目录：`user/`（聊天记录）、`cofd/`（黑名单）、`admin/xuplwzxy/`（管理员配置）。
- 必须部署在站点根目录。多处使用 `$_SERVER['DOCUMENT_ROOT']`：`user/juslr/mailsend.php`、`admin/plugin/call/smtp.php`、`admin/plugin/call/simple.php`、`admin/call/calllog.php`。
- 外网可访问 jsDelivr（Phaser）、QQ SMTP、易支付网关。

## 功能模块

- 发帖与后台审核、标题搜索与详情、资料修改、站内通知。
- 公共聊天室与私信，文件存储方式，轮询读取。
- 商城、穗币、签到、邮箱注册字段、易支付。
- 移动端适配：各页面包含 `viewport` 声明与响应式样式。
- 安全性调整：修复页面卡顿与功能失效问题，提升程序整体安全性。
- 游戏式人机验证：Phaser 弹窗小游戏，结果仅前端 Promise，不参与服务端校验。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理，66 个文件 | 登录脚本使用 `DOCUMENT_ROOT` 绝对路径 |
| `ast/` | 前端资源，2477 个文件 | 无 `phaser/`、无 `localforage/` |
| `cofd/` | 公共连接、黑名单、登录校验 | `common.php` 负责安装完整性探测 |
| `install/` | 安装入口与 9 表建表脚本 | 安装后手工删除 |
| `pay/` | 易支付接口与回调 | `notify_url.php` 不发货 |
| `user/` | 前台页面，44 个文件 | `lts.txt` 需可写 |
| `yhxplus/` | 鉴权资源，7 个文件 | 无表情、无本地 Phaser |

## 部署

1. 部署到站点根目录。
2. 创建数据库，填写 `config.php`；按需修改 `setting.php` 的 SMTP 参数。
3. 访问 `/install/` 导入 `inl.sql`，确认 `shopspfllist` 表建立。
4. 手工删除 `install/` 目录。本版本无 `safebe.php` 自清理。
5. 修改 `users`、`user` 默认口令。
6. 确认 `user/` 与 `cofd/` 目录可写。
7. 验证：前台发帖、登录、聊天，后台审核；触发一次游戏验证，确认 jsDelivr 可达。

## 版本变更

相对轻量线 2.03，本版本变更为：

1. 修复卡顿问题。
2. 修复页面与功能失效问题。
3. 适配手机屏幕，补充 `viewport` 与响应式样式。
4. 提升程序整体安全性。
5. 新增 `setting.php` 的 SMTP 配置结构与 `cofd/safetp.php` 校验逻辑。

## 运维注意事项

**备份范围**：数据库 9 张表；`config.php`、`setting.php`；`user/lts.txt`；`api/message/*.txt`；静态资源。

**鉴权可用性**：Phaser 依赖 jsDelivr。本版本目录内没有本地 Phaser 回退文件，`/yhxplus/environment/phaser/dist/phaser.min.js` 与 `/ast/phaser/phaser.min.js` 都不存在。CDN 不可达时弹窗无法启动，用户无法完成发帖、签到等操作。建议预先将 Phaser 放入 `/ast/phaser/phaser.min.js`。

**安全事项**：

- 口令明文，token 常量硬编码在五个脚本中。
- `ban.php` 误触即永久封 IP，需手工编辑 `cofd/blacklist.php`。
- 多个脚本使用 `DOCUMENT_ROOT` 绝对路径，子目录部署会失效。
- 数据库连接错误直接回显 `$conn->connect_error`。

**故障排查**：

- 页面提示"php版本必须是7.2及以上"：升级 PHP 或修改 `common.php` 的门槛。
- 全站跳 `/juk.html`：`shopspfllist` 表缺失或数据库连不上。
- 游戏验证无法弹出：检查 jsDelivr 可达性与本地 Phaser 回退文件。
- 聊天失效：检查 `user/lts.txt` 权限。

## 已知限制

- 无回帖或评论模块，帖子详情为只读。
- 不支持多账号并存。
- 本地 Phaser 回退文件缺失，验证强依赖 CDN。
- 无安装目录自清理机制。
- `setting.php` 无版本字段，无法从代码识别版本。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
