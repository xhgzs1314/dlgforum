# RE&BT1.37-px（稳定版） — 部署与运维文档

## 版本定位

基于 RE&BT1.36 的补丁版本，形成于 2025-05-01，在十个版本目录中排第 8。版本编号小于 RE&BT1.4，但文件形成时间晚于 1.4；两者均由 1.36 分出，互不继承。本版本唯一实质改动是安装 SQL 导入器加固，另新增 8 个 Phaser 发行文件，其余与 1.36 一致。

## 技术架构

**运行模型**：多页面 PHP 应用，与 1.36 同构。`cofd/common.php` 负责数据库连接、PHP 7.2 检查与 `shopspfllist` 表探测，缺表跳 `/juk.html`。根目录 `index.php` 为静态页，不查库，入口跳 `/user/`。

**配置层**：`config.php` 四字段，初值 `localhost / 555555 / 555555 / 555555`。`setting.php` 中 `$version_array['version'] = 'RE&BT-V1.3.6'`，未随本版本更新。`safebe.php` 检测 `install/` 目录并显示安全警告页，POST 到 `safe-keep/install.php` 递归删除安装目录。

**数据库层**：`install/inl.sql` 与 RE&BT1.4 逐字节一致，13 张表，全部 `ENGINE=MyISAM CHARACTER SET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=Dynamic`：

| 表 | 关键字段 | 说明 |
|---|---|---|
| `post` | `id`, `phead`, `pbody`, `zt`, `fromer`, `encourage`, `likes`, `poot`, `timei`, `class` | 帖子与计数、分版 |
| `user` | `id`, `username`, `password`, `tximg`, `uname`, `spkcin`, `qddate`, `bdmail`, `bars` | 用户、穗币、勋谓 |
| `comments` | `comment`, `created_at`, `post_id`, `user_id`, `likes`, `from`, `cid` | 评论 |
| `post_class` / `bar` / `notice_class` | 见 RE&BT1.36 | 分版、勋谓、公告 |
| `shop` / `shopspfllist` / `kami` / `shopsplist` | 见轻量线 2.03 | 商城与支付 |
| `users` / `mail` / `messages` | 同前版 | 后台账号、公告、私聊 |

种子数据：`bar` 一条（`x01x_2`）、`shop` 一条改名卡（`gmk876`）、`shopspfllist` 一条（`ltzy`）、`users` 一条（`admin/123456`）、`user` 一条（`user/123456`，id `1675291`）。

**会话与鉴权**：登录写 `user_key_<id>` 与 `user_key` Cookie，以及 `sessionStorage.user/user_nm/sspng`。`cofd/safetp.php` 构造允许列表，前端比对 sessionStorage。鉴权仍为 Phaser 弹窗游戏，`auth_game.auth_new(config,curlt)`：`curlt=1` 用 `/yhxplus/environment/phaser/dist/phaser.min.js`，`curlt=2` 用 jsDelivr，CDN 失败回退 `/ast/phaser/phaser.min.js`。本版本 `ast/phaser/` 已有该文件，回退链可用。

**安装导入器**：`install/call.php` 由逐行执行改为逐行累积完整语句后按分号提交，跳过 `--`、`#` 注释，输出失败语句与 `$conn->error`，提示文件末尾未完成的语句。这是本版本相对 1.36 的唯一代码改动。

**请求流程**：发帖、点赞、收藏、登录、安装等链路与 RE&BT1.36 一致。安装顺序为 `install/index.php` → `install.php` → `call.php`（POST `dbHost/dbName/dbUsername/dbPassword`）→ 覆写 `config.php` → 输出 `success` → `iacp.php` 完成页。

**文件存储**：`ast/phaser/` 新增 8 个发行文件：`phaser.js`、`phaser.min.js`、`phaser.esm.js`、`phaser.esm.min.js`、`phaser-arcade-physics.js`、`phaser-arcade-physics.min.js`、`phaser-ie9.js`、`phaser-ie9.min.js`。其中只有 `phaser.min.js` 作为 CDN 回退被引用，其余 7 个无业务引用。聊天室 `user/send.php` 写 `lts.txt`，`send2.php` 以 `$_COOKIE['address']` 为路径，私聊文件在 `api/message/<id>alx<id>.txt`。`.htaccess` 一行 `ErrorDocument 404 /404.php`，无 `nginx.htaccess`。

## 运行环境

- PHP 7.2 及以上。
- MySQL 5.7 及以上，支持 MyISAM/utf8。
- 可写目录：`user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
- 必须部署在站点根目录。`$_SERVER['DOCUMENT_ROOT']` 用于 `user/safe.php` 与 `safe-keep/install.php`。
- 外网可访问 jsDelivr（Phaser）、Google Fonts、易支付网关、QQ SMTP。

## 功能模块

业务功能与 RE&BT1.36 完全一致：个人面板、勋谓、帖子分版、收藏点赞、评论、商城、签到、聊天室、私信、141 表情与彩蛋。

本版本专有能力：

- 安装 SQL 导入支持多行语句与注释过滤。
- 安装失败时输出具体 SQL 语句与 MySQL 错误，便于定位导入问题。
- `ast/phaser/` 提供本地回退文件，CDN 不可达时鉴权游戏仍可加载。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理，86 个文件 | 与 1.36 一致 |
| `ast/` | 前端资源，新增 `phaser/` 8 个文件 | 仅 `phaser.min.js` 被引用 |
| `cofd/` | 公共连接与校验 | `error_reporting(0)` 仍在使用 |
| `install/` | 安装入口与导入器 | `call.php` 为本版本核心改动 |
| `pay/` | 易支付接口 | `notify_url.php` 不发货 |
| `safe-keep/` | 安装目录删除接口 | 缺少鉴权，装后删除 |
| `user/` | 前台页面，59 个文件 | 与 1.36 一致 |
| `yhxplus/` | 鉴权与表情，148 个文件 | 与 1.36 一致 |

## 部署

1. 部署到站点根目录。
2. 创建数据库，填写 `config.php` 与 `setting.php`。
3. 访问 `/install/` 导入 `inl.sql`。导入器会过滤注释并按分号提交多行 `CREATE TABLE`，失败时页面会打印具体语句与 MySQL 错误。
4. 删除 `install/` 与 `safe-keep/` 目录。
5. 修改 `users`、`user` 默认口令。
6. 设置写权限：`user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
7. 验证：检查 13 张表是否全部建立；触发一次游戏验证，确认 jsDelivr 不可达时能从 `/ast/phaser/phaser.min.js` 回退；发帖、点赞、评论各操作一次。

## 版本变更

相对 RE&BT1.36，本版本变更为：

1. 重写 `install/call.php`：累积多行语句、过滤注释、输出失败明细、提示未完成语句。
2. 新增 `ast/phaser/` 下 8 个 Phaser 发行文件。
3. 首页、后台登录、鉴权脚本、根 Readme 与 1.36 完全一致。

## 运维注意事项

**备份范围**：数据库 13 张表；`config.php`、`setting.php`；`user/lts.txt`、`api/message/*.txt`；`yhxplus/stable/emoji/one/`；`ast/phaser/`。

**安装排查**：导入器虽然输出失败语句，但前端仍以响应文本包含 `success` 作为成功判据，且 `call.php` 在部分成功时也会输出 `success`。安装后必须手工核对 13 张表是否齐全，不能仅凭页面提示判断。

**安全事项**：

- `safe-keep/install.php` 仅校验请求方法，部署后应删除。
- `cofd/safetp.php` 使用 `error_reporting(0)`。
- AES 密钥与 token 硬编码于脚本中。
- `send2.php` 以客户端 cookie 决定写入路径。
- 全库 MyISAM，无事务。

**故障排查**：

- 安装后表不全：查看导入页面打印的失败语句，多为 SQL 语法或字符集问题。
- 游戏验证不弹出：确认 `/ast/phaser/phaser.min.js` 存在且可读。
- 全站跳 `/juk.html`：检查 `shopspfllist` 表是否建立。
- 表情不显示：检查 `yhxplus/stable/emoji/one/` 目录权限。

## 已知限制

- 8 个 Phaser 文件中仅 `phaser.min.js` 被引用，其余为冗余依赖。
- 未包含 RE&BT1.4 的板块页边界修复与界面调整。
- `setting.php` 与根 Readme 的版本字段仍为 1.3.6。
- 安装成功判据不可靠，需人工核对表结构。
- 首页为静态页，不查库。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
