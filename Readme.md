# 熙鹤轻量论坛-2.03 — 部署与运维文档

## 版本定位

轻量论坛线的第三个版本，形成于 2024-07-05，在十个版本目录中排第 3。本版本在社交功能之上引入商城、签到、穗币与易支付，重做登录注册与帖子详情页面，是轻量线功能最完整的版本。

## 技术架构

**运行模型**：多页面 PHP 应用，无框架。`cofd/common.php` 在数据库连接后执行 `SHOW TABLES LIKE 'shopspfllist'`，表不存在即跳转 `/juk.html`，以此作为"已完成安装"的判定条件。

**配置层**：`config.php` 四个数据库变量。本版本不存在 `setting.php`，配置分散在：

- `admin/xuplwzxy/xydoc.php`：站点标题、公告、版权文本。
- `api/config.json`、`api/config2.json`：聊天室与私信参数。
- `admin/plugin/pay/ccywm.php`：三项密文数组，由 `cofd/functions.php` 的 `encrypt()` 以密钥 `xhpayencrypt` 加解密；`pay/epay.config.php` 解密后得到 `$epay_config['apiurl'/'pid'/'key']`。

**数据库层**：`install/inl.sql` 建 9 张表，全部 MyISAM，无显式字符集声明，无 UNIQUE 约束：

| 表 | 关键字段 | 说明 |
|---|---|---|
| `users` | `username`, `password` | 后台账号，明文 `admin/123456` |
| `user` | `id`, `username`, `password`, `tximg`, `uname`, `spkcin`, `qddate`, `bdmail` | 新增穗币余额 `spkcin`（默认 999）、签到日期 `qddate`、绑定邮箱 `bdmail` |
| `post` | `id`, `phead`, `pbody`, `zt`, `fromer VARCHAR(400)` | 帖子 |
| `mail` | `id`, `title`, `content`, `user_for` | 公告 |
| `messages` | `id`, `home`, `homelink`, `tperson` | 私聊会话 |
| `shop` | `spname`, `spjs`, `spprice`, `spht`, `flid`, `spkm` | 商品；种子为改名卡，`spht='changename'`，`spkm='gmk876'` |
| `shopspfllist` | `id`, `flm`, `flkey` | 商品分类，默认 `ltzy` |
| `kami` | `id`, `km`, `gs` | 卡密池，`gs` 关联 `shop.spkm` |
| `shopsplist` | `ddh`, `ddname`, `spkey`, `lxfs` | 已发订单，`lxfs` 存买家 user id |

**会话与鉴权**：`user_key` Cookie + `sessionStorage`。登录参数改为 `GET account2/password2`，旧 `user/login.php` 仍 POST `account/password`，参数已不匹配，属遗留入口。口令明文。无多账号、无 token、无服务端邮件校验。

**请求流程**：

1. 登录：`user/lgreg.php` → `user/calllog.php?account2=&password2=` → 写 `user_key` → `./index.php`。
2. 注册：`lgreg.php` 邮箱验证码由前端 `XMLHttpRequest` 调用第三方接口生成并比对，`callreg.php` 只写入 `bdmail`，不接收验证码。
3. 商城：`user/spcoins.php` → `user/other/shop.js` → `user/getshop.php?flid=` 返回商品 JSON → 选择支付方式 → `pay/epayapi.php`。
4. 支付：`pay/epayapi.php` 由 `$_SERVER['HTTPS']`、`HTTP_HOST`、`REQUEST_URI` 拼出 `notify_url` 与 `return_url`，调用 `EpayCore::pagePay()` 生成跳转表单。
5. 发货：`pay/return_url.php` 验签后拆 `param` 为商品键、买家 ID、商品名，从 `kami` 随机取一条写入 `shopsplist` 并物理删除该卡密。
6. 订单查询：`user/getshop2.php?searchid=` 按 `shopsplist.lxfs` 返回结果。
7. 穗币支付旁路：`user/money.php` 扣减 `spkcin` → `user/changename.php` 改名，不经易支付。

**文件存储**：聊天室 `user/lts.txt`、私聊 `api/message/*.txt`、后台配置 `admin/xuplwzxy/xydoc.php`、支付配置 `admin/plugin/pay/ccywm.php`。无上传落盘。`.htaccess` 与 `nginx.htaccess` 为空文件。

## 运行环境

- PHP 7.2 及以上。
- MySQL，支持 MyISAM。
- 可写目录：`user/`、`api/`、`api/message/`、`cofd/`、`admin/xuplwzxy/`、`admin/plugin/pay/`。
- 必须部署在站点根目录。根绝对路径 `/juk.html` 必须存在，否则未建 `shopspfllist` 表时全站跳转失败。
- 外网可访问 `v.api.aa1.cn`（邮箱验证码）、`api.suxun.site`（星座）、易支付网关。

## 功能模块

- 继承星空版的发帖审核、搜索详情、聊天室与个人私信。
- 论坛商城：`user/spcoins.php` 展示穗币与分类，`user/getshop.php` 读取商品，`user/money.php` 扣款，`user/changename.php` 发放改名卡。
- 每日签到：`user/qd.php` 拦截重复签到，每次 +100 穗币；`user/daydate.php` 提供日历、农历与星座运势。
- 易支付：`pay/` 目录提供接口、回调与卡密发放；后台 `admin/plugin/pay/` 管理商品、分类、卡密与订单。
- 注册邮箱：`user/lgreg.php` 增加邮箱字段与验证码输入，登录注册合并为该页面。
- 页面改版：帖子详情页与登录注册页使用渐变与毛玻璃样式；论坛中心导航重组为个人中心、聊天室、发帖、商城四组。
- 等级称号：`user/other/func.php` 按穗币数量计算称号与折扣。
- 支付配置加密：`cofd/functions.php` 的 `encrypt()`/`decrypt()` 以 `xhpayencrypt` 密钥保护易支付参数。

## 目录结构

| 目录 | 用途 | 运维关注 |
|---|---|---|
| `admin/` | 后台管理、商品管理 | `plugin/pay/ccywm.php` 含支付密钥密文，需纳入备份 |
| `api/` | 聊天室配置与私聊记录 | 需可写 |
| `ast/` | 前端资源 | 静态文件 |
| `cofd/` | 公共连接、加解密函数、黑名单 | `functions.php` 含密钥常量 |
| `install/` | 安装入口与 9 表建表脚本 | 安装后删除 |
| `pay/` | 易支付接口与回调 | `notify_url.php` 不发货，见运维章节 |
| `user/` | 前台页面、商城与签到 | `lts.txt` 需可写 |
| `yhxplus/` | 鉴权资源占位，7 个文件 | 本版本未启用游戏验证 |

## 部署

1. 部署到站点根目录，确认 `/juk.html` 可访问。
2. 创建数据库，填写 `config.php`。
3. 访问 `/install/` 导入 `inl.sql`，确认 9 张表全部建立，特别是 `shopspfllist`。
4. 创建 `api/message/` 并赋予写权限。
5. 删除 `install/` 目录。本版本无自动清理机制。
6. 修改 `users`、`user` 默认口令。
7. 在 `admin/plugin/pay/zfjk.php` 配置易支付域名、商户 ID 与 Key，提交后检查 `admin/plugin/pay/ccywm.php` 是否生成密文。
8. 在 `admin/plugin/pay/kami.php` 录入卡密，`kami.gs` 必须与 `shop.spkm` 一致（默认 `gmk876`）。
9. 验证：注册一个账号，签到检查 `spkcin` 增加 100；使用穗币购买改名卡；使用易支付完成一笔小额订单，确认 `shopsplist` 新增记录且 `kami` 减少一条。

## 版本变更

相对星空 1.76，本版本变更为：

1. 新增商城、穗币余额、商品分类、卡密池与订单表。
2. 新增每日签到与签到日历。
3. 新增易支付插件与支付回调。
4. 注册页增加邮箱字段，登录注册合并为 `lgreg.php`，旧 `login.php`/`reg.php` 移除。
5. 帖子详情页与登录注册页改版，论坛中心导航重组。
6. 资料修改仅保留头像，改名转由商城改名卡完成。
7. `cofd/common.php` 增加 `shopspfllist` 表存在性检查。

## 运维注意事项

**备份范围**：数据库 9 张表；`config.php`；`api/config.json`、`api/config2.json`；`api/message/*.txt`；`user/lts.txt`；`cofd/blacklist.php`；`admin/xuplwzxy/xydoc.php`；`admin/plugin/pay/ccywm.php`。卡密池 `kami` 与订单 `shopsplist` 属于资金相关数据，应单独定期备份。

**支付链路风险**：

- `pay/notify_url.php` 验签成功后仅输出 `success`，`TRADE_SUCCESS` 分支为空，异步通知不发货。发货完全依赖浏览器跳转的 `return_url.php`。用户支付后未跳回或关闭页面会导致付款成功但不发货，需人工按易支付后台订单号补单。
- 发货流程为"随机取一条卡密 → 写订单 → 物理删除卡密"，无事务包裹，并发回调可能重复发货或超卖。
- `pay/epayapi.php` 用 Host 头与 HTTPS 判定拼回调地址，反向代理或 HTTPS 卸载场景可能生成错误 URL。
- `pay/EpayCore.class.php` 的 cURL 关闭了证书校验（`CURLOPT_SSL_VERIFYPEER=false`）。
- `user/money.php` 使用客户端传入的 `nmoney` 参与余额扣款，存在余额篡改风险。

**注册与鉴权**：

- 邮箱验证码由前端调用第三方接口生成并比对，`callreg.php` 不校验验证码，不能作为有效的身份验证手段。
- 登录参数走 GET，口令会出现在访问日志与 Referer 中。
- 口令明文存储；`ban.php` 误触即永久封 IP。

**故障排查**：

- 全站跳 `/juk.html`：`shopspfllist` 表缺失或 `common.php` 未连上数据库。
- 支付成功不发货：检查 `return_url.php` 是否被执行、`kami` 表是否有对应 `gs` 记录、`shopsplist` 是否写入。
- 聊天或私聊失效：检查 `lts.txt`、`api/message/` 权限及 `address` cookie。
- 星座运势不显示：`api.suxun.site` 使用明文 HTTP，可能被浏览器或网络策略拦截。

**外部依赖**：`v.api.aa1.cn` 邮箱验证码、`api.suxun.site` 星座接口、易支付网关、`keaitupian.cn` 头像、`q1.qlogo.cn`、`cdn.jsdelivr.net`、`cdn.bootcss.com`、`fonts.googleapis.com`、`cdnjs.cloudflare.com`。

## 已知限制

- 邮箱验证只在前端完成，服务端无强制校验。
- 支付异步通知不发货，发货依赖同步跳转。
- `money.php` 的余额参数来自客户端，缺少服务端校验。
- `send2.php` 以 cookie 决定文件写入路径。
- 无任何文件写入锁。
- 帖子表仍无回复字段，无回帖或评论模块。
- 无自动清理安装目录的机制。

## 许可

本项目采用 MIT 许可证，详见 `LICENSE`。第三方组件保留各自许可文件。
