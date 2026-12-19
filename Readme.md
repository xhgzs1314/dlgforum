# dgforum

## 项目定义

dgforum 是以原生 PHP 与 MySQLi 实现的轻量社区论坛，经以 RE-GEFS 为代号的十轮对标重构后定型。系统保留 PHP 多页面结构，前端以 History API 外壳统一承载跳转，已移除 iframe。内容按「分类—板块—帖子—线程」层级组织，配套角色权限矩阵、服务端治理、内容审核与运营看板。

定型后的关键特征：

- 分类与板块构成两级容器，板块具备 slug、排序、等级门槛与独立权限覆盖。
- 权限采用 Discord 语义：自身角色覆盖优先于 @everyone，覆盖内拒绝优先于允许，最终回落全局授权。
- 发帖、评论、聊天与私信统一经过服务端门禁，顺序为禁言、验证等级、AutoMod、慢模式。
- 鉴权基于 HMAC 签名 Cookie 与服务端会话；封禁状态每次请求校验，已签发会话即时失效。
- 前端外壳、Markdown 渲染、图表与今日运势均为本地实现，不依赖第三方接口。

## 系统架构

### 运行模型

入口分为三处：根目录 `index.php` 为未登录首页，`/user/` 为登录后应用外壳，`/admin/` 为管理后台。页面主体为 PHP 直接输出，交互通过 `fetch` 局部更新。

`ast/dg/shell.js` 实现前端路由：拦截站内链接，以 `pushState` 更新地址，拉取目标页面片段注入 `#contentHost`，按序执行内联脚本并注入模块样式。切页时清理全局监听与定时器，脚本按 `loadedLibs` 去重。库级样式存放于常驻层 `#dgLibraryAssets`，不随切页清空，避免 layui.css 等被移除后弹层失样。

### 配置与密钥

- `config.php`：数据库主机、库名、用户名、密码四项。
- `setting.php`：站点名称、管理员标识、联系方式。
- `cofd/secrets.php`：集中定义 `DG_APP_TOKEN`、`DG_AES_KEY`、`DG_COOKIE_SECRET`、`DG_PAY_KEY`。优先读取环境变量或 `cofd/secrets.local.php`，首次使用时随机生成；`secrets.local.php` 由 `.gitignore` 与 `.htaccess` 双重排除。
- `cofd/bootstrap.php`：公共引导，加载密钥、日志、会话、权限、角色色、站点设置、审计、审核、验证等级与 AutoMod，统一关闭页面错误显示、写入错误日志、注册异常处理器并输出安全响应头。

响应头包含 `X-Content-Type-Options: nosniff`、`X-Frame-Options: SAMEORIGIN`、`Referrer-Policy: strict-origin-when-cross-origin`、`Permissions-Policy` 与 `X-XSS-Protection`。

### 数据层

全部表使用 InnoDB 与 utf8mb4。建表脚本分为三份：`install/inl.sql` 为基础表，`install/tables_ext.sql` 为扩展表，`install/tables_upload.sql` 为附件表；后两者使用 `CREATE TABLE IF NOT EXISTS`，供全新安装与旧库迁移共用。摘要如下：

| 分组 | 表 |
|---|---|
| 内容与分类 | `post`、`post_class`、`comments`、`tag`、`post_tag`、`reaction`、`mention`、`unread` |
| 用户与身份 | `user`、`users`、`role`、`permission`、`user_role`、`board_overwrite`、`keybn` |
| 治理与审核 | `site_setting`、`automod_rule`、`user_mute`、`rate_limit`、`audit_log`、`report`、`user_ban` |
| 消息与关系 | `message`、`messages`、`relationship` |
| 商城与积分 | `shop`、`shopsp`、`shopspfllist`、`shopsplist`、`kami`、`mail`、`dlgglist`、`hit`、`bar` |
| 附件与通知 | `attachment`、`notice_class` |

`post_class` 以 `type`（category/board）、`parent_id`、`slug`、`position` 表达两级容器；`comments` 以 `parent_id` 表达线程；`post` 与 `comments` 各带 `status`、`reviewed_at`、`reviewed_by`，评论另有 `deleted_at`。

`install/migrate.php` 提供幂等升级：补列、补索引、回填 slug、按 `zt='1'` 回填帖子审核状态、按旧 `from=cid` 回填评论父级，并升级口令哈希。`--reset-admin` 可重置为随机初始口令。

### 会话与鉴权

- 前台登录后签发 HMAC 签名 Cookie `dg_user`，后台签发 `dg_admin`；属性为 `HttpOnly`、`SameSite=Lax`，HTTPS 或本机回环时附加 `Secure`，有效期分别为 7 天与 12 小时。旧明文 `user_key_*` 停止签发。
- `dg_user_session()` 每次请求先查 `user_ban`：命中即清除会话，页面跳转 `/ban.php`，接口返回 403 `user_banned`。该判断位于静态缓存命中之前，保证已签发 Cookie 即时失效。
- JSON 接口以 AES-256-CBC 加密 token 校验；密钥来自外部配置，前端从 `window.DG_TOKEN` 与 `window.DG_AES_KEY` 取值。
- `cofd/admin_guard.php` 与 `cofd/auth.php` 为后台可执行 PHP 统一守卫，仅登录入口、支付回调与数据文件免鉴权；`sessionStorage.users` 不再作为权限依据。
- 安装时随机生成 16 位后台初始口令，bcrypt 入库并置 `must_change_pw=1`；首登强制改密，改密前其它后台页返回 302 或 403，改密后清除会话要求重新登录。

### 路由

语义路由由 `router.php`（PHP 内置服务器）、`.htaccess` 与 `nginx.htaccess` 共同提供：

- `/user/`、`/user/feed`、`/user/channels`、`/user/search`、`/user/chat`、`/user/compose`、`/user/notices`、`/user/messages`、`/user/profile`、`/user/checkin`、`/user/shop`、`/user/me`、`/user/inbox`
- `/user/t/<post>`、`/user/c/<slug>`

`.htaccess` 拒绝直接访问 `cofd/`、`docs/`、`vendor/`、`phpmailer/`、`api/message/`、`user/lts.txt`、`admin/lib/`、`admin/logs/`，并拒绝 `.env`、`*.sql`、`*.log`、`*.lock`、`secrets.local.php` 等敏感文件。

### 前端外壳与主题

`ast/dg/theme.js` 提供 `auto`、`light`、`dark` 三档主题，以 `localStorage` 键 `dg-theme` 持久化，`data-theme` 写入根元素并同步 `theme-color`。同时提供 `DG.toast`、`DG.confirm`、`DG.copy` 与内联 SVG 图标集。

公共样式在 `ast/dg/tokens.css`，模块样式按域拆分：`shell.css`、`home.css`、`pages.css`、`post-detail.css`、`inbox.css`、`profile.css`、`results.css`、`shop.css`、`calendar.css`、`private.css`、`composer` 相关逻辑在 `composer.js`。模块页的 `body.dg-*` 内边距不得污染外壳，`shell.css` 以 `body.shell { padding:0 !important }` 固定外壳栅格；图标字体亦由外壳规则固定，防止模块 CSS 的通用选择器覆盖。

## 安全体系

- SQL 参数化：用户端接口与后台数据库调用全面改用 `prepare` 与绑定参数；安装脚本仅执行受信 SQL 文件；搜索对标题、正文与评论做参数化匹配。
- 输出转义与净化：`dg_e` 处理 HTML 上下文，`dg_js` 处理脚本上下文并禁用 `</script>` 逃逸，富文本经 `dg_sanitize_html()` 白名单净化，移除脚本、内联事件与危险协议。
- 密钥外部化：令牌、AES 密钥、Cookie 签名密钥与支付密钥不落仓库。
- 后台守卫：后台可执行 PHP 统一校验会话与权限，低权限账号访问后台 URL 一律拒绝。
- 日志：`cofd/logger.php` 写入 `cofd/logs/app-YYYY-MM-DD.log`（JSON Lines）与 `php-error.log`；登录、注册、发帖、评论、删帖、后台操作、守卫拒绝与安装均有记录。`cofd/audit.php` 另将结构化变更写入 `audit_log` 表，含操作者、IP、UA、目标与变更前后快照。
- 安装事务化：InnoDB 事务逐条执行，失败回滚并校验核心表；`var_export` 原子写入配置；生成 `cofd/installed.lock` 阻止重复安装；`safe-keep/install.php` 需后台登录且仅接受 POST。

## 功能

### 内容与板块

- 后台可建分类与板块两级树，支持 slug 生成与唯一校验、排序、等级门槛；分类含子板块时拒绝删除，删板块同步清理覆盖行。旧库无容器列时前台自动退化为平铺。
- 侧栏按分类折叠，板块链接使用 slug；板块总览按分类分组，等级不足渲染为不可点锁卡并标注所需道行。
- 权限强制贯穿服务端：详情、发帖、评论、搜索均按可见板块白名单过滤；被拒详情页返回等效 404，不泄露内容。
- 标签为全链路能力：发帖 chips 多选（上限 5 个，按原始输入个数判定），板块列表按 `?tag=slug` 筛选且计数一致，详情展示并在返回时保留筛选；后台提供标签管理与帖子编辑同步。
- 评论为树形结构：服务端递归渲染，支持折叠与深度类名，楼中楼校验同帖归属，最深 6 层；被拒回复不占用慢模式水位。

### 编辑器与富媒体

发布页提供富文本与 Markdown 双模式，切换时内容互迁。`ast/dg/md.js` 自研渲染，先全量转义再插标记，URL 仅放行 http、https 与相对路径，支持标题、引用、列表、围栏代码块、行内代码、图片、链接、粗斜删与分隔线，并附带 js、ts、php、python、go、java、c、sql、css、bash、json 十一种语言的高亮与复制按钮。

`user/api_upload.php` 处理附件：双重鉴权、`$_FILES` 校验、扩展名与 finfo MIME 双白名单、SVG 脚本过滤、5 MB 上限、随机文件名与 `realpath` 前缀校验；元数据写入 `attachment` 表并记日志。`uploads/.htaccess` 关闭索引与脚本执行。

### 通知与未读

- `cofd/unread.php` 统一未读读写，全部静默容错。帖子未读以 `unread` 表为准，提及未读以 `mention.is_read=0` 为单一数据源，避免双记账。
- `user/inbox.php` 聚合 @提及流与本人帖子新回复流，按时间倒序合并，按帖子粒度维护已读水位，支持 tab 筛选与一键已读；外壳提供徽章、30 秒轮询、`window.focus` 刷新与 `Ctrl+I` 快捷键。
- @提及提取先去标签再匹配中英文用户名，上限 10 人并排除作者本人；`ast/dg/mention.js` 提供三态自动补全、键盘导航、文本节点高亮与 MutationObserver 兜底。浮层为 `position:fixed` 独立框，不挤压页面布局。

### 搜索

`user/api_search.php` 对标题、正文与评论做参数化 LIKE，转义通配符，限制 60 字，按时间倒序返回 8 条摘要，正文先去标签再截断。外壳级弹层由 `Ctrl/Cmd+K` 唤起，180 ms 防抖并以请求序号防竞态，结果仅用文本节点渲染并安全高亮，支持上下键选择、回车打开、Esc 关闭与查看全部。标题栏快捷搜索保持原有直达行为。

### 身份与角色

- `cofd/role_color.php` 校验 `#RGB` 与 `#RRGGBB` 色值，按 `uid[]` 批量取色，默认角色人人持有，多角色按 `position DESC, role.id ASC` 取色，旧库无角色表时静默回落。色值贯通外壳用户卡、首页作者、详情作者与树形评论、收件箱动作人、个人面板、聊天与私信联系人；详情页与资料页在样式表末尾追加覆盖，压过既有 `!important` 字色规则。后台改色前台即时跟随，非法色值回落默认字色。
- 身份体系保留签名、勋谓与道行等级。`user.signature` 由 `user/update.php` 写入、`user/forme.php` 编辑、个人面板展示。

### 治理

- 验证等级五档：`0` 无限制，`1` 绑定邮箱，`2` 注册满 5 分钟，`3` 注册满 10 分钟且绑定邮箱，`4` 注册满 30 分钟、绑定邮箱且道行达标。后台设置页保存并写入审计，发言链路服务端强制。
- AutoMod 支持关键词、正则与链接三类规则，作用域覆盖全站、帖子、评论、公共聊天与私信；动作包括拦截、替换、告警与禁言。替换仅改文本节点，不破坏 HTML。非法正则在保存时校验。
- 慢模式按 `(scope, user_id)` 计时，返回 429 与 `retry_after`；状态更新置于 AutoMod 放行之后、内容落库之前，被拒内容不推进水位。`api/config.json[0]` 与 `site_setting.slowmode_chat` 双向同步。
- 禁言写入 `user_mute`，在到期前拒绝全部发言；后台提供规则管理、慢模式设置与禁言名单。
- 审计日志覆盖登录成败、改密、帖子编辑与删除、评论、角色与权限变更、成员角色分配、板块与覆盖变更、验证等级与 AutoMod 设置、以及自动审核动作；后台查询页支持按操作者、动作前缀、目标类型、目标 ID 与日期区间过滤，并展示变更前后快照。

### 审核

`cofd/moderation.php` 提供帖子、评论、举报、附件四个队列的分页查询与批量处置。帖子通过与 `zt` 双写，删除同步清理 `post_tag`、`mention` 与 `unread`；评论软删递归处理子树；举报成立联动目标下架；附件下架与恢复均记录快照。后台 `admin/moderation.php` 与 `admin/call/callmoderate.php` 以四个 tab 承接操作。

`user/api_report.php` 要求登录与令牌双鉴权，校验目标类型与存在性，对同人同目标待审举报去重。详情页为帖子与每条评论提供主题化举报弹窗，含字数校验、统计与键盘关闭。

### 成员管理

`admin/members.php` 与五个处理器覆盖角色分配、限时禁言、解除禁言、封禁踢出与解除封禁。角色分配沿用默认角色忽略语义。封禁写入 `user_ban`，`until` 为空表示永久；踢出以 `kind=kick` 落库，保留内容不物理删除用户，避免外键孤儿。

### 数据看板

`admin/stats.php` 按 `DATE()` 聚合近 7 或 30 天的 DAU、新增成员、发帖、评论与举报，以本地 `ast/js/lay-module/echarts/echarts.js` 绘制折线图，并附五张汇总卡与逐日数据表。无脚本时表格仍可读，`?days=7|30` 切换区间。

### 今日运势

`cofd/fortune.php` 为本地运势引擎，无外部接口依赖。年干支按 `(年-3) mod 60` 计算，日干支按儒略日推算，月干支按节气近似；随机源为线性同余发生器，种子取 `date` 与用户 ID 的 SHA256，同一用户同一天结果确定。输出星级、宜忌、幸运色、幸运数、喜用方位与感情、事业、财运文案。

`user/api_fortune.php` 要求登录，接受 `Y-m-d` 日期并校验合法性与前后 366 天范围。签到页 `user/daydate.php` 以 `AbortController` 加 5 秒超时拉取，使用 `textContent` 与 `createElement` 安全渲染，失败时展示兜底文案。

### 继承能力

保留帖子分版、勋谓、收藏与点赞、公告、积分商城、卡密订单、易支付、邮件 SMTP、签到加币、公共聊天室、私信与表情资源。点赞收藏状态仍存于客户端 IndexedDB。

## 目录结构

| 目录 | 用途 |
|---|---|
| `admin/` | 后台页面与处理器，含角色、权限、成员、审核、看板、治理、标签与审计 |
| `admin/call/` | 后台表单处理器 |
| `api/` | 前端配置与聊天文件目录；敏感路径已被路由拒绝直访 |
| `ast/dg/` | 前端外壳、主题、模块样式与脚本 |
| `ast/js/` | jQuery、Bootstrap、layui、ECharts 等本地库 |
| `cofd/` | 连接、鉴权、权限、审计、审核、治理与运势公共模块 |
| `docs/` | 差距分析、重构执行记录与验证脚本、截图 |
| `docs/verify/` | `e2e.mjs`、`capture.mjs`、`seed.php` 及各轮执行输出与截图 |
| `install/` | 单页安装向导、SQL、迁移脚本 |
| `pay/`、`phpmailer/` | 支付与邮件依赖 |
| `safe-keep/` | 安装目录清理接口，部署后删除 |
| `uploads/` | 附件落盘目录，禁止脚本执行 |
| `user/` | 前台页面、接口与资源 |
| `yhxplus/` | 静默验证脚本与表情资源 |

## 部署

### 环境要求

- PHP 7.2 及以上，需 MySQLi 与 openssl 扩展。
- MySQL 5.7 及以上，支持 InnoDB 与 utf8mb4。
- 可写目录：`user/`、`api/`、`api/message/`、`cofd/`、`uploads/`、`admin/xuplwzxy/`。
- 必须部署在站点根目录。安装向导的 Cookie 限定 `path=/`，子目录部署会失配。

### 安装

1. 将代码部署至站点根目录，创建数据库。
2. 访问 `/install/`，按三步向导填写数据库信息。向导以 XHR 调用 `call.php`，解析 JSON 响应并展示一次性初始口令。
3. 核对基础表、扩展表与附件表已建立，确认 `user.signature` 与审核状态列存在。
4. 使用初始口令登录后台，按提示强制改密。
5. 删除 `install/` 与 `safe-keep/` 目录。
6. 设置上述目录写权限，确认 `cofd/installed.lock` 已生成。

### 旧库迁移

执行 `php install/migrate.php` 完成幂等升级。脚本补齐容器列、slug 唯一索引、审核状态与索引、评论父级、注册时间，并回填历史数据。重复执行不产生副作用。

### 验证

- `php -l` 全量检查 PHP 文件，`node --check` 检查维护中的 JS 文件。
- `php install/migrate.php` 幂等执行两次，确认无结构漂移。
- `node docs/verify/e2e.mjs` 运行端到端套件。
- `node docs/verify/capture.mjs light|dark|mobile` 采集三档截图。

## 验证体系

`docs/verify/seed.php` 提供确定性测试数据，覆盖板块树、角色与覆盖、帖子与评论、标签、未读与提及、标签筛选与审核队列。`docs/verify/e2e.mjs` 共 496 条断言，覆盖登录注册、发帖评论与标签、权限矩阵、治理门禁、审核处置、成员封禁、看板数据、角色色与移动端路由。各轮记录如下：

| 阶段 | 断言总数 | 结果 |
|---|---|---|
| 安全地基 | 140 | 140 PASS / 0 FAIL |
| 收件箱与编辑器 | 182 | 182 PASS / 0 FAIL |
| 附件上传 | 205 | 205 PASS / 0 FAIL |
| 全局搜索 | 219 | 219 PASS / 0 FAIL |
| 三级容器与权限矩阵 | 277 | 277 PASS / 0 FAIL |
| 验证等级与治理 | 399 | 399 PASS / 0 FAIL |
| 标签与树形评论 | 441 | 441 PASS / 0 FAIL |
| 角色色、审核、成员与看板 | 496 | 496 PASS / 0 FAIL |

第十轮加入本地运势后断言总数仍为 496。最后一次完整执行记录为 495 PASS / 1 FAIL，唯一失败项为遗留后台页 `admin/keylist.php` 的 Bootstrap tooltip 依赖 Popper.js，与十轮新增功能无关。`docs/verify/capture.mjs` 以 light、dark、mobile 三档采集，记录均无未预期控制台错误。

## 已知限制

- `admin/keylist.php` 的 Bootstrap tooltip 依赖 Popper.js，本地资源未提供该依赖，触发运行时错误。该页为改造前遗留页面。
- 公共聊天室仍为 3 秒轮询，未引入长连接。
- 静默验证脚本仅作客户端采集，结果不上传服务端，不参与服务端会话校验。
- 点赞与收藏状态存于客户端 IndexedDB，禁用后按钮高亮与计数异常，服务端计数不受影响。
- 支付通道仅易支付，邮件 SMTP 使用 QQ 邮箱配置。
- 首页示例数据兜底不覆盖数据库故障：数据库连接失败或核心表缺失时，公共引导先行终止，兜底数据不生效。

## 许可

采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
