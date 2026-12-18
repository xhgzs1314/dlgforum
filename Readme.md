# RE&BT-1.2.3 — 部署与运维文档

## 版本定位

RE&BT 编号线的首个版本，形成于 2025-01-19，在十个版本目录中排第 5。版本标识 `RE&BT-V1.2.3`，构建标记 `BKUTA-02103`。本版本新增评论系统，补齐帖子详情页的交互内容，收藏、打赏、点赞以前端展示为主。

## 技术架构

**运行模型**：多页面 PHP 应用。`cofd/common.php` 的数据库连接、PHP 7.2 门槛、`shopspfllist` 探测逻辑与 RE1.06 一致。

**配置层**：`config.php` 四字段。`setting.php` 新增 `$version_array['version'] = 'Beta-RE 1.45.2'`，与目录编号 1.2.3 不一致，不可据此识别版本。本版本新增 `safebe.php` 与 `safe-keep/install.php`：前者检测 `install/` 目录是否存在，存在则展示安全警告页并发起 POST 到后者；后者以 `__ROOT__ = $_SERVER['DOCUMENT_ROOT'].'/'` 递归删除安装目录。

**数据库层**：`install/inl.sql` 建 10 张表，Navicat 导出，MySQL 5.7.26，utf8/MyISAM：

| 表 | 关键字段 | 说明 |
|---|---|---|
| `comments` | `comment LONGTEXT/ varchar(9999)`, `created_at`, `post_id`, `user_id`, `likes`, `from`, `cid` | 本版本新增；`cid` 为评论唯一 ID，`from` 用于二级回复关联 |
| `post` | 在 RE1.06 基础上新增 `encourage`, `likes`, `poot` | 分别对应点赞数、收藏数、打赏数 |
| 其余 8 张 | 同 RE1.06 | 无 `post_class`、`bar`、`notice_class`，`post` 无 `timei`/`class` |

**会话与鉴权**：登录写 `user_key` Cookie 与 `sessionStorage.user/user_nm/sspng`，仅支持单账号。评论类脚本接受 JSON 请求体，字段 `token` 经 AES-256-CBC 加密，密钥 `39mfxfcb91482b04ha17s24829lo1ab7`，IV 取 `data.afx` 的 hex 解码；常量 `yhalpomxhys0183` 出现在 9 个脚本。鉴权游戏 `auth_game.auth_new(1,2)` 的调用点扩展到详情页。

**请求流程**：

1. 发帖：`user/callplus.php` 与 RE1.06 一致，POST `token/title/content/id`，`zt='0'`，无分版字段。
2. 一级评论：`user/postcomment.php`，请求体为 JSON，字段 `token`、`userid`、`plnr`（评论内容）、`postid`；生成唯一 `cid` 后写 `comments`，并向 `mail` 表写入给帖主的提醒，返回 JSON。
3. 二级回复：`user/postcomment2.php` 写 `from`/`cid` 关联。
4. 删除评论：`user/deletecomment.php`。
5. 读取评论：`user/getcomment.php` 被 `gctdxq.php` 引入。
6. 点赞与收藏：仅前端展示，`gctdxq.php` 读取 `encourage`/`likes`，无 `post_likes_*.php` 处理脚本。

**文件存储**：`user/fok/axsi.js` 由约 833 字节扩展到约 21.75 KB，为混淆后的评论交互逻辑。聊天室仍为 `user/send.php` → `lts.txt`。无服务端上传，无 IndexedDB。`.htaccess` 与 `nginx.htaccess` 均为空文件。

## 运行环境

- PHP 7.2 及以上。
- MySQL 5.7 及以上，支持 utf8/MyISAM。
- 可写目录：`user/`、`cofd/`、`admin/xuplwzxy/`。
- 必须部署在站点根目录。
- 外网可访问 jsDelivr（Phaser）、QQ SMTP、易支付网关。

## 功能模块

- 评论系统：一级评论、二级回复、单条点赞显示、单条删除。
- 帖子详情页改版：由约 3.98 KB 扩展到约 13.17 KB，集成评论列表、点赞数、收藏数、打赏输入框。
- 安全模块：新增 `user/safe.php`。
- 操作引导：详情页提供评论操作提示。
- 继承 RE1.06 的发帖审核、聊天室、私信、商城、签到与支付。
- 收藏、打赏、点赞仅在详情页展示计数与输入框，后端处理未实现。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理，66 个文件 | `safebe.php` 触发安装目录清理 |
| `ast/` | 前端资源，2534 个文件 | 无 `phaser/`、无 `localforage/` |
| `cofd/` | 公共连接与校验 | 与 RE1.06 逐行相同 |
| `install/` | 安装入口与 10 表建表脚本 | 可通过 `safebe.php` 清理 |
| `pay/` | 易支付接口 | `notify_url.php` 不发货 |
| `safe-keep/` | 安装目录删除接口 | 部署完成后应删除该目录 |
| `user/` | 前台页面，50 个文件 | `fok/axsi.js` 为混淆代码 |
| `yhxplus/` | 鉴权资源，7 个文件 | 本地 Phaser 回退文件缺失 |

## 部署

1. 部署到站点根目录。
2. 创建数据库，填写 `config.php`；按需修改 `setting.php` 的 SMTP 参数。
3. 访问 `/install/` 导入 `inl.sql`，确认 `comments` 表建立。
4. 删除 `install/` 目录。可通过前台安全警告页调用 `/safe-keep/install.php` 完成，也可手工删除。
5. 删除 `safe-keep/` 目录。`safe-keep/install.php` 只校验请求方法，任何 POST 都能触发删除操作。
6. 修改 `users`、`user` 默认口令。
7. 验证：发帖后发表一级评论与二级回复，确认 `comments` 表写入；检查详情页点赞数与收藏数显示。

## 版本变更

相对 RE1.06，本版本变更为：

1. 新增 `comments` 表与四个评论处理脚本，支持一二级回复、单条点赞显示与删除。
2. 帖子详情页由约 4 KB 扩展到约 13 KB，集成评论、点赞、收藏、打赏内容。
3. 新增 `user/safe.php`。
4. `user/fok/axsi.js` 扩展为混淆后的评论交互逻辑。
5. `post` 表新增 `encourage`、`likes`、`poot` 三个计数字段。
6. `setting.php` 新增版本字段，但取值与目录编号不一致。

## 运维注意事项

**备份范围**：数据库 10 张表，其中 `comments` 为本版本核心数据；`config.php`、`setting.php`；`user/lts.txt`；`api/message/*.txt`。

**安全事项**：

- AES 密钥 `39mfxfcb91482b04ha17s24829lo1ab7` 与 token `yhalpomxhys0183` 硬编码在业务脚本中，公开仓库下等同于失效。
- `safe-keep/install.php` 只判断请求方法，任何 POST 请求都能触发安装目录删除，部署后应删除该目录。
- 口令明文；`ban.php` 误触即永久封 IP。
- Phaser 依赖 jsDelivr，本地回退路径 `/ast/phaser/phaser.min.js` 不存在。

**故障排查**：

- 评论提交失败：检查请求体 JSON 格式、`token` 加密字段与 `data.afx` 的 IV 值，服务端返回"解密失败"表示加密参数不匹配。
- 点赞或收藏点击无反应：本版本只有计数展示，没有处理脚本，属设计限制，不是故障。
- 详情页空白：检查 `gctdxq.php` 是否因 `error_reporting(0)` 抑制了错误，可临时打开错误输出定位。
- 版本判断错误：不要依据 `setting.php` 的 `Beta-RE 1.45.2` 判断版本，该字段未更新。

## 已知限制

- 收藏、打赏、点赞没有后端处理脚本，点击不会产生真实数据变更。
- 多账号机制尚未引入，仅单个 `user_key`。
- 无 IndexedDB，点赞收藏状态没有本地记录机制。
- `setting.php` 版本字段与目录编号不一致。
- 本地 Phaser 回退文件缺失。
- `safe-keep/install.php` 缺少鉴权。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
