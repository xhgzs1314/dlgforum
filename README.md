# 熙鹤轻量论坛-星空1.76 — 部署与运维文档

## 版本定位

轻量论坛线的第二个版本，形成于 2024-07-02，在十个版本目录中排第 2。本版本在初始版本基础上增加公共聊天室与个人私信，前台界面改为星空主题，运行环境门槛由 PHP 7.4 降至 7.2。

## 技术架构

**运行模型**：沿用多页面 PHP 应用结构，公共入口为 `cofd/common.php`，无路由层、无框架。`new mysqli` 建立连接并保存为全局 `$conn`。

**配置层**：`config.php` 仍为四个数据库变量，初值 `localhost / 555555 / 555555 / 555555`。本版本不存在 `setting.php`。站点级参数分散在：

- `api/config.json`：数组形式，首项为聊天室人数上限（示例值 5000），第二项为公共聊天室公告。
- `api/config2.json`：首项为私信条数上限（示例值 2000），第二项为私信提示文本。
- `admin/xuplwzxy/xydoc.php`：管理员昵称、QQ、简介，由后台表单写回。

**数据库层**：`install/inl.sql` 建 5 张表，比 v1 增加 `messages`，并扩宽 `post.fromer`：

| 表 | 关键字段 | 说明 |
|---|---|---|
| `users` | `username`, `password` | 后台账号，明文 `admin/123456` |
| `user` | `id`, `username`, `password`, `tximg`, `uname` | 前台用户 |
| `post` | `id`, `phead`, `pbody`, `zt`, `fromer VARCHAR(400)` | `fromer` 由 100 扩为 400，为私聊留出路径字段空间 |
| `mail` | `id`, `title`, `content`, `user_for` | 公告 |
| `messages` | `id INT AUTO_INCREMENT PRIMARY KEY`, `home`, `homelink`, `tperson` | 私聊会话索引；`homelink` 指向会话记录文件，`tperson` 以 `A|B`/`B|A` 双写防重复 |

**会话与鉴权**：与 v1 相同，`user_key` Cookie + `sessionStorage.user/user_nm/sspng`。`cofd/safetp.php` 做 IP 黑名单与前端一致性校验，`ban.php` 访问即封 IP。口令明文，无 token，无 `user_key_*` 多账号机制。

**请求流程**：

1. 发帖：与 v1 一致，`user/zgsq.php` → `user/callplus.php?title=&content=&id=`，`zt='0'` 待审。
2. 详情：`user/gctdxq.php?id=`，SQL 直接拼接，`zt='0'` 拒绝访问，本版增加作者 ID 复制按钮。
3. 公共聊天：`user/send.php` 接收 `POST message/username/userid/png`，以 `FILE_APPEND` 追加到相对路径 `lts.txt`；`user/gavef.php` 读取并渲染记录。
4. 私聊会话：`user/addtalk.php` 在 `api/message/{id}alx{id}.txt` 创建会话文件并写 `messages`；`user/deltalk.php` 按 `homelink` 删除文件与记录，用 HTTP 状态码 250/400/600 表示业务结果。
5. 私聊消息：`user/message.php` 读取 `api/config2.json`，写 cookie `address` 为会话文件路径；`user/send2.php` 按 `$_COOKIE['address']` 写入消息。

**文件存储**：聊天室与私聊全部基于文件，不使用数据库存消息。写文件点包括 `user/lts.txt`、`api/message/*.txt`、`cofd/blacklist.php`、`admin/xuplwzxy/xydoc.php`、`api/config.json`。所有写入均无 `flock()`，高并发下 JSON 行可能交错。`send2.php` 的目标路径来自客户端 cookie，属可控写入面。`.htaccess` 与 `nginx.htaccess` 为空文件。

## 运行环境

- PHP 7.2 及以上，`cofd/common.php` 用 `version_compare(phpversion(),'7.2.0')` 校验。
- MySQL，支持 MyISAM。
- 可写目录：`user/`（聊天记录）、`api/` 与 `api/message/`（私聊会话）、`cofd/`（黑名单）、`admin/xuplwzxy/`（管理员配置）。
- 必须部署在站点根目录，业务跳转使用 `/ban.php`、`/wh.php` 等根绝对路径。

## 功能模块

- 继承 v1 的注册登录、发帖审核、搜索详情、资料修改、站内通知与后台管理。
- 公共聊天室：`user/lts.php` 读取 `api/config.json` 加载界面，`user/lts/chatpublic.js` 轮询拉取 `user/gavef.php`，后台配置入口 `admin/lts-pz.php`、`admin/call/calllts.php`。
- 个人私信：会话列表 `user/sxp.php`、创建 `user/addtalk.php`、查找对象 `user/dopi.php`、消息读写 `user/message.php` 与 `user/send2.php`、删除 `user/deltalk.php`。
- 详情辅助：帖子详情页显示作者 ID 并提供复制到剪贴板，用于发起私聊。
- 星空主题：`user/index.php`、`user/zgsq.php`、`user/forme.php` 使用深色渐变、荧光绿导航、星体动画。
- 表单校验：发帖与资料表单增加空值检查。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理与聊天室配置 | `call/calllts.php` 写 `api/config.json` |
| `api/` | `config.json`、`config2.json`、`message/` 会话文件 | 需可写，需纳入备份 |
| `ast/` | 前端资源，新增 `lts.css` | 静态文件 |
| `cofd/` | 公共连接与登录校验 | `blacklist.php` 需可写 |
| `install/` | 安装入口与建表脚本，新增 `messages` 表 | 安装后删除 |
| `user/` | 前台页面，新增 `lts/` 与私信脚本 | `lts.txt` 需可写 |

## 部署

1. 部署到站点根目录。
2. 创建数据库并填写 `config.php` 四项参数。
3. 访问 `/install/`，导入 `inl.sql`，确认 `messages` 表已建立。
4. 创建 `api/message/` 目录并赋予 Web 用户写权限。
5. 删除 `install/` 目录。
6. 修改 `users` 与 `user` 表默认口令。
7. 验证：分别以两个账号登录，创建私聊会话并发送消息；打开公共聊天室发送一条消息，检查 `user/lts.txt` 是否增长。

## 版本变更

相对 v1，本版本变更为：

1. 新增公共聊天室，含前台页面、轮询脚本与后台配置入口。
2. 新增个人私信，建表脚本增加 `messages` 表与 `api/message/` 文件目录。
3. 帖子详情页增加作者 ID 复制。
4. 前台页面改为星空主题，表单增加空值校验。
5. PHP 版本门槛由 7.4 降至 7.2。

## 运维注意事项

**备份范围**：数据库 5 张表；`config.php`；`api/config.json`、`api/config2.json`；`api/message/*.txt`；`user/lts.txt`；`cofd/blacklist.php`；`admin/xuplwzxy/xydoc.php`。

**安全事项**：

- `user/send2.php` 以 `$_COOKIE['address']` 为写入路径，客户端可构造该 cookie 指向其他可写文件，部署时应限制 Web 用户写权限范围。
- 口令明文；`ban.php` 误触即永久封 IP，需手工编辑黑名单解除。
- 私聊用 HTTP 250/400/600 表示业务结果，部分代理或 CDN 会改写非标准状态码，导致前端判断失效。
- 聊天与配置写入均无文件锁，高并发场景可能出现行交错或配置写空。

**故障排查**：

- 聊天室无消息：检查 `user/lts.txt` 是否存在且可写，确认 `api/config.json` 格式正确。
- 私聊创建失败：检查 `api/message/` 权限，以及 `messages.homelink` 是否写入正确路径。
- 清空 cookie 后私聊写失败：`address` cookie 丢失，`send2.php` 无目标路径。
- 页面跳 `ban.php`：检查黑名单文件与 `sessionStorage.user` 一致性。

**外部依赖**：头像外链 `keaitupian.cn`、后台 QQ 头像 `q1.qlogo.cn`、CDN `cdn.jsdelivr.net/npm/layui-src`、`cdn.bootcss.com`、`fonts.googleapis.com`、`cdnjs.cloudflare.com`。无邮件组件。

## 已知限制

- `gavef.php`、`gavef2.php` 为聊天与私信记录读取脚本，不是赠送功能。
- 聊天与私信以文件存储，依赖目录写权限，无数据库事务与并发控制。
- 帖子表结构未变，无回帖或评论模块。
- 口令明文，Cookie 无安全属性，退出不彻底。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
