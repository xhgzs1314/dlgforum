# 152 — 部署与运维文档

## 版本定位

形成于 2026-06-05，在十个版本目录中排第 10，为当前序列的最后一个版本。目录 Readme 与 `setting.php` 均标识为 `V1.52`。本版本完成鉴权脚本重写、首页动态化、安装流程单页化，并新增用户签名字段。

## 技术架构

**运行模型**：多页面 PHP 应用。根目录 `index.php`（约 23 KB 量级）为动态首页，在输出前查询数据库；数据库不可用时 `cofd/common.php` 先终止，示例数据不会生效。前台入口 `/user/`。

**配置层**：`config.php` 四字段，`setting.php` 版本字段 `V1.52`。`cofd/common.php` 的 PHP 7.2 检查、`shopspfllist` 探测与前版一致。`cofd/safetp.php` 有修复：`serverUserKey` 改为 `json_encode($currentUser)`，前端加 `try/catch` 空捕获；`cookie_checkuserinlist()` 逻辑本身未变。

**数据库层**：`install/inl.sql` 13 张表，MyISAM/utf8/`ROW_FORMAT=DYNAMIC`。相对 1.45 的 7 行改动：

1. 导出日期由 `27/09/2025 20:06:39` 改为 `05/06/2026 18:14:25`。
2. `user.bars` 字段行末补逗号。
3. 新增 `user.signature varchar(255)`，缺省 NULL。
4. 种子 `user` 行整体替换：`tximg` 改为 `222`，`uname` 改为"熙鹤"，`spkcin` 由 1784 改为 1684，`bdmail` 改为 `1466416773@qq.com`，`bars` 新增 `xEqHnRj`，末列写入示例签名。

`signature` 有实际使用：`user/update.php:41-43` 接收 `$_POST['signature']` 写库；`user/forme.php` 提供输入与 localStorage 缓存；`user/personnalinfo.php:370` 展示，缺省文案"帅哥从来不留签名"。

**会话与鉴权**：前台登录写 `user_key_<id>`、`user_key` Cookie 与 `sessionStorage`；后台仍为 `sessionStorage.users`，`admin/call/calllog.php` 与 1.45 逐字节相同。`admin/login.php` 仅改界面，标题为"灵境·登仙台 | 后台登录"，表单仍提交 `./call/calllog.php`。

`SilentValidator` 位于 `yhxplus/stable/authgame/auth1.1.js:6-215`，采集四类维度，每类封顶 30 分：

| 维度 | 采集内容 | 计分 |
|---|---|---|
| 浏览器指纹 | UA、语言、平台、分辨率、色深、时区、DoNotTrack、localStorage/sessionStorage/Cookie、Canvas、WebGL、字体 | 前三项各 +10，Canvas +15，WebGL +15，封顶 30 |
| 页面时序 | `performance.timing` 五项 | 加载耗时 100–10000ms +20，<5000ms 再 +10，封顶 30 |
| 交互行为 | 500ms 内 mousemove/keypress/click | 各 +10，封顶 30 |
| 环境检测 | `debugger` 耗时、iframe、console 方法 | 基础 20，DevTools 打开 -15，iframe -10，缺失 console 方法各 -5 |

阈值：level 1 → 50，level 3 → 80，默认 65。结果仅写入 `this.verified`、Promise 布尔值与 `console.log`，不发起服务端请求，不参与服务端会话校验。日志分母写死为 90/100，与实际满分 120 不一致。

兼容层：若 `window.auth_game` 未定义，注入 `auth_new(curlt, config)`，内部返回 `validator.verify(config === undefined ? 2 : config)`，即旧调用的第二参数被当作等级。静态检索到 16 处调用：`user/spcoins.php` 1 处、`user/lgreg.php` 2 处、`user/gctd.php` 1 处、`user/forme.php` 2 处、`user/other/j3.js` 1 处、`user/other/j4.js` 1 处、`user/fok/axsi.js` 8 处。

**动态首页查询**（`index.php:3-99`）：

- `post_class`：`SELECT id,names,describeion,levels FROM post_class ORDER BY levels ASC`，按板块名映射 Font Awesome 图标。
- 板块帖子数：`SELECT COUNT(*) FROM post WHERE class = '$forum_id'`。
- 最新帖：`SELECT id,phead,fromer,timei,poot,class FROM post ORDER BY timei DESC LIMIT 10`。
- 成员数：`SELECT COUNT(*) FROM user`；帖子数：`SELECT COUNT(*) FROM post`。
- 活跃率：`SELECT COUNT(DISTINCT fromer) FROM post WHERE timei >= DATE_SUB(NOW(), INTERVAL 7 DAY)`，与总用户数相除取整，缺省 98。
- 兜底：`forums`、`posts` 为空时分别用 4 个示例板块、3 条示例帖填充，但不覆盖数据库故障。

主题相对 1.45：删除 `:root` 变量声明，改用字面色值；栅格由 1200px 改为 1280px；结构改为 `.navbar`/`.nav-container`/`.hero-banner`/`.stats-row`/`.forums-grid`/`.posts-list` 等；滚动条由隐藏改为蓝色定制；标题追加"· 散修聚落"，版权年份 2026。

**单页安装向导**（`install/index.php`，约 23 KB）：

1. `init()` → 步骤 1/3 欢迎页（进度 10%）。
2. 点击"开始安装" → 步骤 2/3 数据库配置（进度 40%），四个字段 `dbHost/dbName/dbUsername/dbPassword`。
3. 点击"完成安装" → 前端非空校验 → 唯一一次 XHR `POST call.php`，`Content-Type: application/x-www-form-urlencoded`。
4. `call.php` 读 `inl.sql`、过滤注释、按分号执行并输出失败明细、覆写 `config.php`、输出 `success`。
5. 响应含 `success` 后清除 `loginperson` cookie、写入 `installilon` cookie（有效期 2033-12-31，path=/）→ 步骤 3/3 完成页（进度 100%）。

`install/` 目录只剩 `call.php`、`index.php`、`inl.sql`，`install.php` 与 `iacp.php` 已删除。

**文件存储**：`ast/phaser/` 8 个文件保留，但鉴权脚本已无任何 Phaser 引用，是本版唯一不使用 Phaser 的版本。聊天室 `user/send.php` → `lts.txt`；`send2.php`/`gavef2.php` → `$_COOKIE['address']`；`addtalk.php` → `api/message/<id>alx<id>.txt`。无上传落盘。IndexedDB 仍为点赞收藏状态载体。`user/other/j3.js`、`j4.js` 中的 `auth_game.auth_new(1,2)` 由兼容层接管。`.htaccess` 一行 `ErrorDocument 404 /404.php`，无 `nginx.htaccess`。

## 运行环境

- PHP 7.2 及以上。
- MySQL 5.7 及以上，支持 MyISAM/utf8。
- 可写目录：`user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
- 必须部署在站点根目录。安装向导的 `installilon`、`loginperson` cookie 限定 `path=/`，子目录部署会失配。
- 外网可访问 Google Fonts（首页、安装页、后台登录、多个前台页）、jsDelivr、cdnjs select2、易支付、QQ SMTP。

## 功能模块

- 静默验证：`SilentValidator` 四类采集、三档阈值，结果仅前端可见。
- 兼容层：`auth_game.auth_new` 转发到静默验证，覆盖 16 处旧调用。
- 动态首页：板块列表、帖子计数、最新帖、成员数、帖子数、活跃率。
- 深色主题：首页改为"散修聚落"风格，1280px 栅格与蓝色定制滚动条。
- 后台登录页：深色星空风格，标题"灵境·登仙台"，表单提交路径未变。
- 用户签名：新增 `user.signature` 字段及前后台读写。
- 单页安装向导：三步集中在一个页面，带进度提示。
- `cofd/safetp.php` 的 `serverUserKey` 改为 JSON 输出并加 try/catch。
- 继承帖子分版、勋谓、收藏点赞、评论、商城、签到、聊天室、私信、141 表情。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理，86 个文件 | 登录页仅界面变化，认证后端未改 |
| `ast/` | 前端资源 | 保留 `phaser/` 8 个文件，已无引用 |
| `cofd/` | 公共连接与校验 | `safetp.php` 已修复 JSON 输出 |
| `install/` | 单页安装向导，3 个文件 | 仅 `index.php`、`call.php`、`inl.sql` |
| `pay/` | 易支付接口 | 与 1.45 一致 |
| `safe-keep/` | 安装目录删除接口 | 装后删除 |
| `user/` | 前台页面，64 个文件 | 签名读写与静默验证调用 |
| `yhxplus/` | 静默验证与表情，148 个文件 | `auth1.1.js` 已重写 |

## 部署

1. 部署到站点根目录。
2. 创建数据库，填写 `config.php` 与 `setting.php`。
3. 访问 `/install/`，按三步向导填写数据库信息。向导通过 XHR 调用 `call.php`，响应含 `success` 即进入完成页。
4. 安装后核对 13 张表，确认 `user.signature` 列存在。
5. 删除 `install/` 与 `safe-keep/` 目录。
6. 修改 `users`、`user` 默认口令。
7. 设置写权限：`user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`。
8. 验证：首页显示真实板块与统计；分别操作一次发帖、点赞、签名修改；触发静默验证，确认不抛 `ReferenceError`；检查浏览器控制台输出 `[SilentValidator]` 日志。

## 版本变更

相对 1.45，本版本变更为：

1. 鉴权脚本由 Phaser 弹窗改为 `SilentValidator` 静默验证，保留 `auth_game.auth_new` 兼容层。
2. 首页由静态页改为数据库驱动，含示例数据兜底。
3. 首页主题改为深色风格，栅格由 1200px 改为 1280px。
4. 后台登录页重做，认证后端未改。
5. 安装流程改为单页向导，删除 `install/install.php` 与 `install/iacp.php`。
6. 新增 `user.signature` 字段与签名功能。
7. `cofd/safetp.php` 修复 `serverUserKey` 的 JSON 输出。
8. `setting.php` 版本字段更新为 `V1.52`。

## 运维注意事项

**备份范围**：数据库 13 张表（含 `user.signature`）；`config.php`、`setting.php`；`user/lts.txt`、`api/message/*.txt`；`yhxplus/stable/emoji/one/`。`localStorage` 中的 `user_signature_<id>` 属客户端数据，不在服务端备份范围。

**静默验证误判**：500ms 内无鼠标、键盘、点击事件时交互分为 0；DevTools 打开触发 `debugger` 扣分；iframe 场景 -10；无头浏览器缺 Canvas/WebGL。这些情况会导致客户端操作被 `Qmsg.error('人机验证失败')` 拦截，但不影响服务端接口本身。`SilentValidator` 结果不上传服务端，无法在服务端定位或关闭误判。

**首页数据库依赖**：首页每请求至少 3+N 次查询（N 为板块数），数据库成为首页单点。`timei` 为字符串却参与 `ORDER BY` 与 `DATE_SUB` 比较，格式不规范会导致排序与活跃率失真。`require('cofd/common.php')` 先于兜底逻辑执行，数据库故障或 `shopspfllist` 缺表时示例数据不会生效。

**安装判据**：XHR 以响应文本包含 `success` 为唯一成功判据，而 `call.php` 在部分 SQL 执行失败时仍会输出 `success`。安装后必须人工核对表结构，不能仅凭完成页判断。

**故障排查**：

- 操作被"人机验证失败"拦截：检查是否在 500ms 内产生交互、是否打开 DevTools、是否处于 iframe。
- 首页统计失真：检查 `post.timei` 格式是否为可比较的日期字符串。
- 首页报错：数据库连不上或 `shopspfllist` 缺表，兜底数据不覆盖此类故障。
- IndexedDB 被禁用：点赞收藏按钮高亮与计数错乱，服务端计数不受影响。
- 安装目录警告：`install/` 未删会持续触发 `safebe.php` 页面。

**安全事项**：`error_reporting(0)`、`die` 回显、无自建日志文件等问题延续。静默验证只影响客户端交互，服务端接口仅校验 AES token，不接收验证结果。

## 已知限制

- 静默验证结果不参与服务端校验，仅客户端拦截。
- 兼容层沿用旧参数顺序，第二参数被解释为验证等级。
- `ast/phaser/` 保留 8 个文件但无引用。
- 后台登录仅界面重做，认证后端未变。
- 首页示例数据兜底不覆盖数据库故障。
- 聊天室仍为轮询，支付仍仅易支付。
- 安装成功判据不可靠。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
