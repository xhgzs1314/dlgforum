# RE&BT1.4 — 部署与运维文档

## 版本定位

RE&BT 编号线的优化版本，形成于 2025-01-30，在十个版本目录中排第 7。目录编号大于 1.37-px，但两者均由 1.36 分出，本版本不含 1.37-px 的安装导入修复。版本标识沿用 `RE&BT-V1.3.6`，未随目录编号更新。本版本以板块页逻辑修复与界面调整为主，不新增业务模块。

## 技术架构

**运行模型**：多页面 PHP 应用，与 1.36 同构。根目录 `index.php` 为静态页，入口由 `/user/` 改为 `/dexful/`。

**配置层**：`config.php` 四字段，`setting.php` 版本字段仍为 `RE&BT-V1.3.6`。`cofd/common.php` 的 PHP 7.2 检查与 `shopspfllist` 探测与 1.36 一致。`safebe.php`、`safe-keep/install.php` 同样保留。

**数据库层**：`install/inl.sql` 与 1.36、1.37-px 完全一致，13 张表、字段、种子数据、导出日期均相同。本版本无数据库结构变更。

**会话与鉴权**：Cookie `user_key_<id>` 与 `user_key`、`sessionStorage` 机制同 1.36。前台入口目录改为 `/dexful/`，首页跳转同步修改。

`cookie_checkuserinlist()` 在本版本有两处实现：`dexful/post_class.php:2-16` 与 `cofd/safetp.php:4-18`。逻辑为：`$_COOKIE` 为空返回 `[false,-1]`；遍历所有 cookie，键名以 `user_key_` 开头即收集其值，遇到与传入值相等者返回 `[true, $listss]`（整个列表）；遍历结束返回 `[false, $listss]`。`dexful/post_class.php` 取 `user_key` 调用该函数，成功后以 `$currentUser[0]` 查 `user.spkcin` 计算等级；无 cookie 或值为 `-1` 时等级置 0，不查库。

注意：`cofd/safetp.php` 将数组以字符串拼接方式输出为 `var serverUserKey =Array;`，与前端 `JSON.parse` 期待的 JSON 数组不兼容，`error_reporting(0)` 掩盖了 Notice。该问题到 152 才用 `json_encode` 修复。

**安装导入器**：`install/call.php:11-20` 为逐行执行，仅对以 `;` 结尾的行调用 `query`，不累积多行语句、不过滤 `--` 注释、不输出失败语句。`successCount>0` 即写 `config.php` 并输出 `success`。这是本版本与 1.37-px、1.45、152 的关键差异。

**请求流程**：发帖、点赞、收藏、登录链路与 1.36 相同，路径前缀从 `/user/` 换成 `/dexful/`。安装顺序为 `install/index.php` → `install/install.php` → `call.php` → `config.php` 覆写 → `iacp.php`。

**文件存储**：`ast/phaser/` 8 个文件全部存在，仅 `phaser.min.js` 作为 CDN 回退被引用。聊天室与私聊脚本位于 `dexful/`：`send.php` 写 `lts.txt`，`send2.php` 用 `$_COOKIE['address']`，`addtalk.php` 写 `api/message/*.txt`。无上传落盘。`.htaccess` 一行 `ErrorDocument 404 /404.php`；新增 `nginx.htaccess`，但文件为 0 字节，不含任何规则。

## 运行环境

- PHP 7.2 及以上。
- MySQL 5.7 及以上，支持 MyISAM/utf8。
- 可写目录：`dexful/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
- 必须部署在站点根目录，且需同步修改首页与站内链接指向 `/dexful/`。
- 外网可访问 jsDelivr（Phaser）、Google Fonts、易支付网关、QQ SMTP。

## 功能模块

业务功能与 RE&BT1.36 一致：个人面板、勋谓、帖子分版、收藏点赞、评论、商城、签到、聊天室、私信、141 表情与彩蛋。

本版本专有变更：

- 板块页多账号判定：`cookie_checkuserinlist()` 统一处理多标签 cookie 与未登录状态，未登录用户等级置 0 且不查库。
- 界面调整：板块卡片圆角由 8px 增至 12px，增加悬浮位移、阴影过渡与 768px 响应式规则。
- 入口目录由 `/user/` 改为 `/dexful/`。
- 新增 8 个 Phaser 发行文件与空的 `nginx.htaccess`。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理，86 个文件 | 与 1.36 一致 |
| `ast/` | 前端资源，新增 `phaser/` 8 个文件 | 仅 `phaser.min.js` 被引用 |
| `cofd/` | 公共连接与校验 | `safetp.php` 输出非 JSON 数组 |
| `dexful/` | 前台页面，对应其他版本的 `user/`，59 个文件 | 入口路径变更需同步站内链接 |
| `install/` | 安装入口与逐行导入器 | 不支持多行 SQL |
| `pay/` | 易支付接口 | 与 1.36 一致 |
| `safe-keep/` | 安装目录删除接口 | 装后删除 |
| `yhxplus/` | 鉴权与表情，148 个文件 | 与 1.36 一致 |

## 部署

1. 部署到站点根目录。
2. 创建数据库，填写 `config.php` 与 `setting.php`。
3. 访问 `/install/` 导入 `inl.sql`。本版导入器按行执行，仅处理以 `;` 结尾的行；导入后必须核对 13 张表是否齐全。
4. 删除 `install/` 与 `safe-keep/` 目录。
5. 修改 `users`、`user` 默认口令。
6. 检查首页 `index.php` 与站内链接均指向 `/dexful/`，否则会出现 404。
7. 设置写权限：`dexful/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
8. 验证：以未登录状态访问板块页，确认等级为 0 且无数据库错误；登录后确认等级正确；触发一次鉴权游戏。

## 版本变更

相对 RE&BT1.36，本版本变更为：

1. 板块页引入 `cookie_checkuserinlist()`，修复多标签多账号的 cookie 判定与未登录边界处理。
2. 板块卡片与列表样式调整，增加悬浮效果与响应式断点。
3. 前台目录由 `user/` 改为 `dexful/`。
4. 新增 8 个 Phaser 发行文件及一个 0 字节的 `nginx.htaccess`。
5. 根 Readme、`setting.php`、鉴权脚本与后台登录页沿用 1.36 内容。

## 运维注意事项

**备份范围**：数据库 13 张表；`config.php`、`setting.php`；`dexful/lts.txt`、`api/message/*.txt`；`yhxplus/stable/emoji/one/`；`ast/phaser/`。

**升级注意**：从 1.36 或 1.37-px 升级到本版本时，必须同步修改首页跳转与所有站内链接中的 `/user/` 为 `/dexful/`。本版本不含 1.37-px 的安装导入修复，若数据库导入失败，需回退使用 1.37-px 的 `install/call.php`。

**故障排查**：

- 板块页空白或报错：检查 `dexful/post_class.php` 的 `cookie_checkuserinlist()` 返回值，以及 `$currentUser[0]` 是否为 `-1`。
- 前端一致性校验异常：`cofd/safetp.php` 输出的 `serverUserKey` 不是合法 JSON，前端 `JSON.parse` 会失败。本版无 try/catch，页面可能中断。
- 安装后表不全：逐行导入器无法处理跨行 `CREATE TABLE`，需换用 1.37-px 或 1.45 的导入器。
- 站内 404：检查链接是否仍指向 `/user/`。

**安全事项**：`error_reporting(0)`、`send2.php` 的 cookie 可控写入、MyISAM 无事务、安装目录删除接口缺少鉴权等问题与 1.36 相同。

## 已知限制

- 安装导入器不支持多行 SQL，建表可能失败但仍输出 `success`。
- `safetp.php` 的 `serverUserKey` 非 JSON，可能导致前端校验脚本异常。
- `nginx.htaccess` 为空文件，不含规则。
- `setting.php` 与根 Readme 的版本字段仍为 1.3.6。
- 入口目录与其他版本不同，混用文件会导致路径错误。
- 首页为静态页，不查库。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
