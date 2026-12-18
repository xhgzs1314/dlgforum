# 1.45 — 部署与运维文档

## 版本定位

形成于 2025-09-27，在十个版本目录中排第 9。目录 Readme 标题写作 1.42，`setting.php` 停留在 `RE&BT-V1.3.6`，均为旧文本未更新。本版本恢复 `/user/` 入口，重写首页样式，并将安装导入器升级为 1.37-px 的多行版本。根目录 `index.php` 为静态页，不查库；动态首页从 152 才开始。

## 技术架构

**运行模型**：多页面 PHP 应用。根目录 `index.php`（7.16 KB）为静态宣传页，仅 `require('setting.php')` 输出标题，对 `SELECT`、`mysqli`、`common.php` 的检索结果为 0。入口跳转 `/user/`。数据库不可用时首页仍可渲染，内页因 `cofd/common.php` 失败。

**配置层**：`config.php` 四字段，`setting.php` 版本字段仍为 `RE&BT-V1.3.6`。`cofd/common.php`、`safebe.php`、`safe-keep/install.php` 与 1.37-px、1.4 一致。`user/safe.php` 定义 `openss` 与 `__ROOT__`，`setting.php` 缺失时终止；`install/` 存在时引入 `safebe.php`。其 `md5_allfile_put()` 会把目录下所有文件的绝对路径与 MD5 写入 JSON，作为完整性快照，需关注写入目标权限。

**数据库层**：`install/inl.sql` 13 张表，字段与 1.4 相同，无增删。变化在导出头与种子数据：导出日期 `27/09/2025 20:06:39`；13 处 `ROW_FORMAT = Dynamic` 改为 `ROW_FORMAT = DYNAMIC`（仅大小写）；种子 `user` 行 `username` 由 `user` 改为 `user_testajsx`，`uname` 改为"你好"，`qddate` 改为 `2025-09-27`，`spkcin=1784`，`tximg` 尾段改为 `23.jpg`。

**会话与鉴权**：登录写 `user_key_<id>`、`user_key` Cookie 与 `sessionStorage.user/user_nm/sspng`。`cofd/safetp.php` 与 1.36、1.37-px、1.4 逐字节一致，仍含数组字符串拼接问题。鉴权脚本为 Phaser 弹窗游戏，含 CDN 回退 `/ast/phaser/phaser.min.js`。

**安装导入器**：`install/call.php` 采用 1.37-px 的多行导入实现：累积完整语句、过滤 `--`/`#` 注释、逐条输出失败 SQL 与 `$conn->error`、提示文件末尾未完成语句，随后覆写 `config.php` 输出 `success`。前端 `install/index.php` 跳 `install.php`，完成后进入 `iacp.php`。

**请求流程**：发帖、点赞、收藏、登录链路与 1.37-px 相同，目录为 `/user/`。`callplus.php`、`post_likes_o.php`、`post_likes_save.php` 的参数与 SQL 未变。

**文件存储**：`ast/phaser/` 8 个文件保留。聊天室 `user/send.php` → `lts.txt`；`send2.php`、`gavef2.php` 用 `$_COOKIE['address']`；`addtalk.php` 写 `api/message/*.txt`。无 `move_uploaded_file`、`$_FILES`、`mkdir`、`chmod` 调用。

**首页设计系统**：`:root` 定义 `--primary: #3b82f6`、`--primary-light`、`--primary-dark`、`--secondary`、`--dark`、`--light`、`--gray`、`--shadow`、`--transition`。1200px 栅格、sticky 渐变顶栏、`.hero`、`.features`、`.feature-card`、768px 断点、`::-webkit-scrollbar{display:none}`。引入 Google Fonts Inter。

**新增 UI 文件的引用关系**：

- `user/other/j2.js` → `user/post_class.php:251`
- `user/other/j3.js` → `user/forme.php:245`
- `user/other/j4.js` → `user/zgsq.php:456`
- `user/other/t.js` → `user/recpostf.php:418`
- `user/other/jukks.css` → `user/gctdxq.php:80`

这些文件主要把 1.4 的内联脚本与字体声明外置，不单独构成新功能。`.htaccess` 一行 `ErrorDocument 404 /404.php`；`nginx.htaccess` 被删除，但原文件为 0 字节，删除不产生规则变化。

## 运行环境

- PHP 7.2 及以上。
- MySQL 5.7 及以上，支持 MyISAM/utf8。
- 可写目录：`user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
- 必须部署在站点根目录。约 15 个 PHP 文件使用 `$_SERVER['DOCUMENT_ROOT']`，包括 `user/safe.php`、`user/zgsq.php`、`admin/call/calllog.php` 等。
- 外网可访问 Google Fonts（首页）、jsDelivr（Phaser）、易支付、QQ SMTP。受限网络下 Google Fonts 会阻塞首屏渲染。

## 功能模块

业务功能与 1.37-px 一致：个人面板、勋谓、帖子分版、收藏点赞、评论、商城、签到、聊天室、私信、141 表情与彩蛋。

本版本专有变更：

- 首页样式重写：CSS 变量、栅格布局、sticky 顶栏、卡片网格、悬浮动效、响应式断点。
- 前台入口由 `/dexful/` 恢复为 `/user/`。
- 安装导入器升级为多行语句版本，输出失败明细。
- 新增 5 个 UI 文件，外置内联脚本与字体声明。
- `user/safe.php` 具备文件完整性快照能力。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理，86 个文件 | 与 1.37-px 一致 |
| `ast/` | 前端资源 | 保留 `phaser/`，首页引入 Google Fonts |
| `cofd/` | 公共连接与校验 | `safetp.php` 仍含非 JSON 输出问题 |
| `install/` | 安装入口与多行导入器 | 支持注释过滤与失败明细 |
| `pay/` | 易支付接口 | 与 1.37-px 一致 |
| `safe-keep/` | 安装目录删除接口 | 装后删除 |
| `user/` | 前台页面，64 个文件 | 新增 5 个 UI 资源文件 |
| `yhxplus/` | 鉴权与表情，148 个文件 | 与 1.37-px 一致 |

## 部署

1. 部署到站点根目录。
2. 创建数据库，填写 `config.php` 与 `setting.php`。
3. 访问 `/install/` 导入 `inl.sql`。导入器输出失败语句时需逐条核对，不要仅凭 `success` 判断。
4. 删除 `install/` 与 `safe-keep/` 目录。
5. 修改 `users`、`user` 默认口令。
6. 设置写权限：`user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
7. 验证：首页可打开且与数据库状态无关；前台入口为 `/user/`；发帖、点赞、评论通过 `auth_game.auth_new(1,2)` 验证后正常提交；检查 5 个新 UI 文件是否被对应页面加载。

## 版本变更

相对 RE&BT1.4，本版本变更为：

1. 首页样式重写，建立 CSS 变量与栅格系统。
2. 前台入口由 `/dexful/` 恢复为 `/user/`。
3. 安装脚本升级为 1.37-px 的多行导入实现。
4. 新增 5 个 UI 文件，外置既有内联脚本。
5. 删除 1.4 的 0 字节 `nginx.htaccess`。
6. 目录 Readme 标题仍写作 1.42，属于旧文本未更新。

## 运维注意事项

**备份范围**：数据库 13 张表；`config.php`、`setting.php`；`user/lts.txt`、`api/message/*.txt`；`yhxplus/stable/emoji/one/`；`user/safe.php` 生成的 MD5 快照 JSON。

**首页与数据库边界**：首页不查库，数据库故障时首页仍可渲染，但内页会因 `cofd/common.php` 失败。排查时应分别测试首页与 `/user/` 入口，避免误判整体可用。

**故障排查**：

- 首屏加载慢：Google Fonts Inter 为外部阻塞依赖，受限网络下会延迟渲染。
- 鉴权弹窗不启动：确认 jsDelivr 可达，`/ast/phaser/phaser.min.js` 存在。
- 点赞收藏状态错乱：IndexedDB（`user/fok/axsi.js`）被禁用或清除后，客户端状态与服务端计数不一致，需在浏览器删除 `yhtalking_post` 数据库后重载。
- 前端一致性校验异常：`cofd/safetp.php` 的 `serverUserKey` 非合法 JSON，前端 `JSON.parse` 失败。
- 安装失败：查看导入页面打印的失败 SQL 与 MySQL 错误。

**安全事项**：`error_reporting(0)`、`send2.php` 的 cookie 可控写入、MyISAM 无事务、安装目录删除接口缺少鉴权等问题与 1.36 一致。文件完整性快照写出的 JSON 需限制访问权限。

## 已知限制

- 首页为静态页，不查库。
- 新增的 5 个 UI 文件主要外置既有逻辑，不单独构成新功能。
- `setting.php` 与根 Readme 的版本字段与目录编号不一致。
- `cofd/safetp.php` 的 `serverUserKey` 输出不兼容 `JSON.parse`。
- Google Fonts 为外部阻塞依赖。
- 无动态首页，无示例数据兜底机制。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
