# RE&BT1.36 — 部署与运维文档

## 版本定位

RE&BT 编号线的功能完成版本，形成于 2025-01-28，在十个版本目录中排第 6。版本标识 `RE&BT-V1.3.6`，构建标记 `BKUTA-02373`。本版本补齐上一版本的收藏、点赞、打赏处理，新增个人面板、勋谓、帖子分版与 141 个表情，是后续四个版本的共同基线。

## 技术架构

**运行模型**：多页面 PHP 应用。`cofd/common.php` 连接数据库并检查 `shopspfllist` 表，PHP 版本门槛 7.2。根目录 `index.php` 为静态落地页，不查库，入口跳转 `/user/`。

**配置层**：

- `config.php`：四字段数据库参数，初值 `localhost / 555555 / 555555 / 555555`。
- `setting.php`：`$version_array['version'] = 'RE&BT-V1.3.6'`，与目录编号一致；含 QQ SMTP 与站点信息。
- `cofd/safetp.php`：本版显著增强，开头 `error_reporting(0)`；新增 `cookie_checkuserinlist()`，遍历所有 cookie 收集以 `user_key_` 开头的项，验证当前 `user_key` 是否在白名单中；通过后 `$currentUser` 为账号 ID 数组，否则为 `[-1]`；向页面注入 JSON 数组的 `serverUserKey`，前端用 `JSON.parse(...).includes(sessionStorage.user)` 校验，失败跳 `/ban.php`。
- `safebe.php` 与 `safe-keep/install.php`：安装目录存在时展示警告页，POST 到 `safe-keep/install.php` 递归删除安装目录。

**数据库层**：`install/inl.sql` 建 13 张表，全部 MyISAM，utf8，`ROW_FORMAT = Dynamic`：

| 表 | 关键字段 | 说明 |
|---|---|---|
| `post_class` | `id PK`, `names`, `levels`, `describeion` | 新增；`levels` 为浏览等级门槛 |
| `post` | 新增 `timei`, `class`；`poot` 由 varchar 改 int | `class` 关联 `post_class.id`，缺省 `noclass` |
| `bar` | `names`, `describeion`, `id` | 新增；勋谓定义，种子 `x01x_2` |
| `user` | 新增 `bars text` | 存 JSON `{"x01x_2":"2021-1-21"}` |
| `notice_class` | `titlea`, `contentb`, `timei`, `fromw`, `id` | 新增；分类公告 |
| `comments` | `comment` 由 varchar(9999) 改 longtext | 字段加宽 |
| 其余 7 张 | 同 1.2.3 | `shop` 改名卡价格由 5 改为 100 |

**会话与鉴权**：登录脚本 `user/calllog.php:29-30` 同时写 `setcookie('user_key_'.$userId, ...)` 与 `setcookie('user_key', ...)`。每次登录追加一个以账号 ID 命名的 cookie，配合 `safetp.php` 的白名单实现同一浏览器多账号并存。后台仍为 `sessionStorage.users`。常量 `yhalpomxhys0183` 出现在 16 个脚本，`user/fok/axsi.js` 中同一字符串兼作 AES 密钥。

**IndexedDB 多账号状态**：

- 加载链：`user/gctdxq.php` 引入 `/ast/localforage/localforage.js` 与 `/ast/crypto-js/crypto-js.js`，再把 `user/fok/axsi.js` 内容注入前端 `eval`。
- 实例：`axsi.js` 用 `localforage.createInstance({driver: localforage.INDEXEDDB, name:'yhtalking_post', version:1.0, storeName:'yh_talk_data_'+sessionStorage.user})`，按用户 ID 分库。
- 状态键：顶层 `post_${post_id}`，内部布尔键 `likes`（帖子点赞）、`saves`（收藏）、`c_${comment_id}`（单条评论点赞）。
- 服务端 `post.likes`、`post.encourage`、`comments.likes` 只保存聚合计数，不记录操作者，个体状态完全存于浏览器。

**请求流程**：

1. 发帖：`user/callplus.php` POST `token/title/content/id/fromclass`，空 `fromclass` 写 `noclass`，生成 8 位 ID 后 `zt='0'` 落库。
2. 详情：`user/gctdxq.php` POST `token`、`id`、`search_content`，校验 `zt != 0` 且 `floor(user.spkcin/1000) >= post_class.levels` 才展示。
3. 点赞：`user/post_likes_o.php`、`post_likes_save.php` 接收 JSON `{cid,status,token,afx}`，AES 解密校验 token 后 `UPDATE post SET encourage|likes ±1`，返回 JSON，前端更新 DOM 与 IndexedDB。
4. 评论点赞：`user/post_likes_decp.php` 对 `comments.likes` 做同样处理。
5. 分版列表：`user/callsearch_class.php` POST `token`、`search_p`、`page`，每页 5 条，直接输出 HTML 片段供局部刷新。
6. 后台登录：`admin/login.php` → `admin/call/calllog.php`，明文比对 `users` 表。

**文件存储**：`yhxplus/` 由 7 增至 148 个文件，其中新增 `stable/emoji/one/` 下 141 个以 Unicode 码命名的 PNG，由 `gctdxq.php` 用 `opendir` 扫描输出。`ast/` 新增 `localforage/` 四个文件与彩蛋 `BnsFete/egg.js`，无 `phaser/` 目录。聊天室仍写 `lts.txt`，私聊 `send2.php` 以 `$_COOKIE['address']` 为路径。`.htaccess` 仅一行 `ErrorDocument 404 /404.php`，无 `nginx.htaccess`。

## 运行环境

- PHP 7.2 及以上。
- MySQL 5.7 及以上，支持 MyISAM/utf8。
- 可写目录：`user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
- 必须部署在站点根目录。大量脚本使用 `$_SERVER['DOCUMENT_ROOT']`，包括 `user/index.php`、`gctdxq.php`、`personnalinfo.php`、`zgsq.php`、`user/safe.php`、`safe-keep/install.php`、`admin/addmedal/index.php`、`admin/removemedal/index.php` 等十余处。
- 外网可访问 jsDelivr（Phaser）、QQ SMTP、易支付网关。

## 功能模块

- 个人面板：`user/personnalinfo.php` 展示等级（`spkcin/1000` 整除）、勋谓徽章、穗币、邮箱。
- 勋谓模块：`admin/addmedal/`、`admin/medalsget/`、`admin/removemedal/` 管理 `bar` 表与 `user.bars`。
- 帖子分版：`user/post_class.php`、`user/callsearch_class.php`，支持版限制、版公告与等级门槛。
- 收藏：`user/recpostf.php` 按 `GET sort`（`time`/`likes`/`encourage`）在 PHP 内排序。
- 点赞：`user/post_likes_o.php`、`post_likes_save.php`、`post_likes_decp.php`，返回 JSON。
- 评论：沿用 1.2.3 的 JSON + AES 流程，`comments.comment` 加宽为 longtext。
- 其他：穗币兑换 `user/post_coinexchange.php`、删帖 `user/deletepost.php`、分类公告 `notice_class`。
- 多标签多账号：`user_key_<id>` + IndexedDB 状态隔离。
- 表情：141 个 PNG，`user/gctdxq.php` 扫描目录渲染。
- 彩蛋：`ast/BnsFete/egg.js`。
- 继承聊天室、私信、商城、签到与支付。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理，86 个文件 | 含勋谓与分版管理目录 |
| `ast/` | 前端资源 | 新增 `localforage/`、`BnsFete/`，无 `phaser/` |
| `cofd/` | 公共连接、校验、黑名单 | `safetp.php` 启用 `error_reporting(0)` |
| `install/` | 安装入口与 13 表建表脚本 | 装后删除 |
| `pay/` | 易支付接口 | `notify_url.php` 不发货 |
| `safe-keep/` | 安装目录删除接口 | 缺少鉴权，装后删除 |
| `user/` | 前台页面，59 个文件 | `fok/axsi.js` 含 IndexedDB 逻辑 |
| `yhxplus/` | 鉴权与表情，148 个文件 | `emoji/one/` 需纳入备份 |

## 部署

1. 部署到站点根目录。
2. 创建数据库，填写 `config.php` 与 `setting.php`。
3. 访问 `/install/` 导入 `inl.sql`，确认 13 张表建立。
4. 删除 `install/` 与 `safe-keep/` 目录。
5. 修改 `users`、`user` 默认口令。
6. 设置 `user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/` 可写。
7. 验证：以两个账号分别登录，确认 `user_key_<id>` 累积；发帖时选择分版；点赞、收藏、评论后检查数据库计数与 IndexedDB 状态；检查 141 个表情是否正常渲染。

## 版本变更

相对 RE&BT-1.2.3，本版本变更为：

1. 补齐详情页全部模块，收藏、点赞、打赏由展示改为完整实现。
2. 新增 `post_class` 分版、`bar` 勋谓、`notice_class` 分类公告三张表及对应前后台脚本。
3. 新增个人面板 `personnalinfo.php`。
4. 多账号改为 `user_key_<id>` cookie 白名单 + IndexedDB 状态隔离。
5. 新增 141 个表情 PNG 与彩蛋脚本。
6. `comments.comment` 加宽为 longtext，`post` 新增 `timei`、`class` 字段。
7. `.htaccess` 写入 `ErrorDocument 404 /404.php`。

## 运维注意事项

**备份范围**：数据库 13 张表；`config.php`、`setting.php`；`user/lts.txt`、`api/message/*.txt`；`yhxplus/stable/emoji/one/`；静态资源。IndexedDB 状态在客户端，不在服务端备份范围。

**状态一致性**：服务端只保存聚合计数，个体点赞/收藏状态在浏览器 IndexedDB。换设备、清除浏览器数据或禁用 IndexedDB 后，客户端状态丢失而服务端计数不回退，可能出现重复点赞。排查时需在浏览器删除 `yhtalking_post` 数据库（对应 `yh_talk_data_<userId>` store），服务端只能直接修正计数字段。

**安全事项**：

- `cofd/safetp.php`、`gctdxq.php`、`admin/medalsget/index.php` 使用 `error_reporting(0)`，故障时无错误输出。
- `send2.php` 以客户端 cookie 决定文件写入路径。
- `safe-keep/install.php` 仅校验请求方法，任何 POST 都能触发删除安装目录，部署后应删除。
- AES 密钥与 token 硬编码，公开仓库下等同于失效。
- 全库 MyISAM，无事务与外键。`kami` 发货流程无事务包裹。
- Phaser 依赖 jsDelivr，本地回退路径 `/ast/phaser/phaser.min.js` 不存在，CDN 不可达时鉴权弹窗无法启动。

**故障排查**：

- 点赞状态错乱：按上述 IndexedDB 说明清理客户端状态，再核对 `post.likes`、`post.encourage`、`comments.likes`。
- 分版页空白：检查 `post_class` 表是否存在、`post.class` 是否写入有效版 ID。
- 详情页提示等级不足：核对 `user.spkcin` 与目标版 `post_class.levels`。
- 表情不显示：检查 `yhxplus/stable/emoji/one/` 目录可读，`gctdxq.php` 的 `opendir` 有权限。

## 已知限制

- 多账号状态存于浏览器，无法跨设备同步，服务端不能读取或清理。
- `send2.php` 的写入路径来自客户端 cookie。
- 多处 `error_reporting(0)` 抑制错误输出。
- 本地 Phaser 回退文件缺失。
- 首页为静态页，不查库。
- MyISAM 无事务，存在超卖与重复发货风险。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
