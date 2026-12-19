<?php
/**
 * 旧版本升级迁移脚本（仅命令行）
 * 用法：
 *   php install/migrate.php               # 升级表结构与索引、转换 InnoDB
 *   php install/migrate.php --reset-admin # 额外重置 admin 为随机口令并强制首登改密
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo 'CLI only';
    exit;
}
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

function migrate_query($conn, $sql, $ignoreError = true)
{
    $ok = $conn->query($sql);
    if (!$ok && !$ignoreError) {
        fwrite(STDERR, "SQL FAILED: $sql\n" . $conn->error . "\n");
        exit(1);
    }
    return $ok;
}

function migrate_column_exists($conn, $table, $column)
{
    $table = preg_replace('/[^A-Za-z0-9_]/', '', $table);
    $column = $conn->real_escape_string($column);
    $res = $conn->query("SHOW COLUMNS FROM `" . $table . "` LIKE '" . $column . "'");
    return $res && $res->num_rows > 0;
}

function migrate_index_exists($conn, $table, $index)
{
    $res = $conn->query("SHOW INDEX FROM `" . $table . "` WHERE Key_name = '" . $conn->real_escape_string($index) . "'");
    return $res && $res->num_rows > 0;
}

$tables = array('bar', 'comments', 'kami', 'mail', 'messages', 'notice_class', 'post', 'post_class', 'shop', 'shopspfllist', 'shopsplist', 'user', 'users');
foreach ($tables as $t) {
    migrate_query($conn, "ALTER TABLE `$t` ENGINE=InnoDB");
    echo "engine InnoDB: $t\n";
}

// users: must_change_pw 字段 + 密码列长度
if (migrate_column_exists($conn, 'users', 'password')) {
    migrate_query($conn, "ALTER TABLE `users` MODIFY `password` varchar(255) NOT NULL");
}
if (!migrate_column_exists($conn, 'users', 'must_change_pw')) {
    migrate_query($conn, "ALTER TABLE `users` ADD COLUMN `must_change_pw` tinyint(1) NOT NULL DEFAULT 1");
    echo "added users.must_change_pw\n";
}
if (!migrate_column_exists($conn, 'users', 'created_at')) {
    migrate_query($conn, "ALTER TABLE `users` ADD COLUMN `created_at` datetime DEFAULT CURRENT_TIMESTAMP");
}

// post.timei -> DATETIME + 索引
if (migrate_column_exists($conn, 'post', 'timei')) {
    migrate_query($conn, "UPDATE `post` SET `timei` = NULL WHERE `timei` IS NOT NULL AND `timei` NOT REGEXP '^[0-9]{4}-[0-9]{2}-[0-9]{2}'");
    migrate_query($conn, "ALTER TABLE `post` MODIFY `timei` datetime NULL DEFAULT NULL");
    echo "post.timei -> datetime\n";
}
// L-02：审核状态字段（旧库幂等补齐；已通过的帖子回填 approved，待审保持 pending）
$postReviewCols = array(
    'status' => "ADD COLUMN `status` varchar(16) NOT NULL DEFAULT 'pending'",
    'reviewed_at' => "ADD COLUMN `reviewed_at` datetime DEFAULT NULL",
    'reviewed_by' => "ADD COLUMN `reviewed_by` varchar(255) DEFAULT NULL",
);
foreach ($postReviewCols as $col => $ddl) {
    if (!migrate_column_exists($conn, 'post', $col)) {
        migrate_query($conn, "ALTER TABLE `post` " . $ddl, false);
        echo "added post.$col\n";
    }
}
migrate_query($conn, "UPDATE `post` SET `status` = 'approved' WHERE `zt` = '1' AND (`status` IS NULL OR `status` = '' OR `status` = 'pending')", false);
$postIndexes = array(
    'idx_post_class_timei' => "(`class`, `timei`)",
    'idx_post_timei' => "(`timei`)",
    'idx_post_fromer' => "(`fromer`)",
    'idx_post_zt' => "(`zt`)",
    'idx_post_status' => "(`status`, `timei`)",
);
foreach ($postIndexes as $name => $cols) {
    if (!migrate_index_exists($conn, 'post', $name)) {
        migrate_query($conn, "ALTER TABLE `post` ADD INDEX `$name` $cols");
        echo "added index post.$name\n";
    }
}
if (!migrate_index_exists($conn, 'user', 'idx_user_username')) {
    migrate_query($conn, "ALTER TABLE `user` ADD INDEX `idx_user_username` (`username`)");
}
if (migrate_column_exists($conn, 'user', 'password')) {
    migrate_query($conn, "ALTER TABLE `user` MODIFY `password` varchar(255) DEFAULT NULL");
}
if (migrate_column_exists($conn, 'user', 'bdmail')) {
    migrate_query($conn, "ALTER TABLE `user` MODIFY `bdmail` varchar(255) DEFAULT NULL");
}
// G-02：注册时间（验证等级的账户年龄判定依据）；旧账号按签到日期回填
if (!migrate_column_exists($conn, 'user', 'created_at')) {
    migrate_query($conn, "ALTER TABLE `user` ADD COLUMN `created_at` datetime DEFAULT NULL");
    migrate_query($conn, "UPDATE `user` SET `created_at` = COALESCE(STR_TO_DATE(`qddate`, '%Y-%m-%d'), '2020-01-01 00:00:00')");
    migrate_query($conn, "ALTER TABLE `user` MODIFY `created_at` datetime DEFAULT CURRENT_TIMESTAMP");
    echo "added user.created_at\n";
}
// L-02：评论审核状态与软删字段（旧库存量评论默认已通过）
$commentReviewCols = array(
    'status' => "ADD COLUMN `status` varchar(16) NOT NULL DEFAULT 'approved'",
    'deleted_at' => "ADD COLUMN `deleted_at` datetime DEFAULT NULL",
    'reviewed_at' => "ADD COLUMN `reviewed_at` datetime DEFAULT NULL",
    'reviewed_by' => "ADD COLUMN `reviewed_by` varchar(255) DEFAULT NULL",
);
foreach ($commentReviewCols as $col => $ddl) {
    if (!migrate_column_exists($conn, 'comments', $col)) {
        migrate_query($conn, "ALTER TABLE `comments` " . $ddl, false);
        echo "added comments.$col\n";
    }
}
$commentIndexes = array(
    'idx_comments_post' => "(`post_id`)",
    'idx_comments_user' => "(`user_id`)",
    'idx_comments_cid' => "(`cid`)",
    'idx_comments_from' => "(`from`)",
    'idx_comments_status' => "(`status`, `created_at`)",
    'idx_comments_deleted' => "(`deleted_at`)",
);
foreach ($commentIndexes as $name => $cols) {
    if (!migrate_index_exists($conn, 'comments', $name)) {
        migrate_query($conn, "ALTER TABLE `comments` ADD INDEX `$name` $cols");
    }
}
// E-04：树形评论 parent_id（旧数据按 from=cid 回填，仅回填同帖且目标存在的行）
if (!migrate_column_exists($conn, 'comments', 'parent_id')) {
    migrate_query($conn, "ALTER TABLE `comments` ADD COLUMN `parent_id` varchar(255) DEFAULT NULL", false);
    echo "added comments.parent_id\n";
}
if (!migrate_index_exists($conn, 'comments', 'idx_comments_parent')) {
    migrate_query($conn, "ALTER TABLE `comments` ADD INDEX `idx_comments_parent` (`post_id`, `parent_id`)", false);
    echo "added index comments.idx_comments_parent\n";
}
migrate_query($conn, "UPDATE `comments` c JOIN `comments` p ON p.cid = c.`from` AND p.post_id = c.post_id
    SET c.parent_id = p.cid
    WHERE (c.parent_id IS NULL OR c.parent_id = '')
      AND c.`from` IS NOT NULL AND c.`from` <> '' AND c.`from` <> 'null'", false);
$msgIndexes = array(
    'idx_messages_home' => "(`home`)",
    'idx_messages_tperson' => "(`tperson`)",
);
foreach ($msgIndexes as $name => $cols) {
    if (!migrate_index_exists($conn, 'messages', $name)) {
        migrate_query($conn, "ALTER TABLE `messages` ADD INDEX `$name` $cols");
    }
}

// 缺失表补齐
migrate_query($conn, "CREATE TABLE IF NOT EXISTS `shopsp` (`spname` varchar(255) DEFAULT NULL, `spjs` text, `spjg` varchar(255) DEFAULT NULL, `spkm` varchar(255) DEFAULT NULL, KEY `idx_shopsp_spkm` (`spkm`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
migrate_query($conn, "CREATE TABLE IF NOT EXISTS `dlgglist` (`id` int(11) NOT NULL AUTO_INCREMENT, `bt` varchar(255) DEFAULT NULL, `nr` longtext, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
migrate_query($conn, "CREATE TABLE IF NOT EXISTS `hit` (`id` int(11) NOT NULL AUTO_INCREMENT, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
migrate_query($conn, "CREATE TABLE IF NOT EXISTS `keybn` (`keyz` varchar(255) DEFAULT NULL, KEY `idx_keybn_keyz` (`keyz`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// 阶段1 领域模型扩展表 + 阶段4 附件表（role/permission/…/report/user_ban/attachment）
$ddlCount = 0;
foreach (array(__DIR__ . '/tables_ext.sql', __DIR__ . '/tables_upload.sql') as $extFile) {
    if (!is_file($extFile)) {
        continue;
    }
    $extRaw = file_get_contents($extFile);
    $stmts = array();
    $cur = '';
    foreach (preg_split('/\r\n|\r|\n/', $extRaw) as $line) {
        $trim = trim($line);
        if ($trim === '' || preg_match('/^(--|#)/', $trim)) {
            continue;
        }
        $cur .= $line . "\n";
        if (preg_match('/;\s*$/', $trim)) {
            $stmt = rtrim(trim($cur), "; \t\n\r");
            if ($stmt !== '') {
                $stmts[] = $stmt;
            }
            $cur = '';
        }
    }
    foreach ($stmts as $stmt) {
        migrate_query($conn, $stmt, false);
    }
    $ddlCount += count($stmts);
}
echo "domain tables ensured (" . $ddlCount . " DDL)\n";

// 默认角色种子（如不存在）
migrate_query($conn, "INSERT IGNORE INTO role (name, slug, color, position, is_default) VALUES ('成员', 'member', NULL, 0, 1), ('管理员', 'admin', '#5865F2', 100, 0)", false);

// R6（IA-01/G-01）：post_class 升级为 分类→板块 三级容器，并补默认授权
$pcColumns = array(
    'type' => "ADD COLUMN `type` varchar(16) NOT NULL DEFAULT 'board'",
    'parent_id' => "ADD COLUMN `parent_id` varchar(255) DEFAULT NULL",
    'slug' => "ADD COLUMN `slug` varchar(128) DEFAULT NULL",
    'position' => "ADD COLUMN `position` int(11) NOT NULL DEFAULT 0",
);
foreach ($pcColumns as $col => $ddl) {
    if (!migrate_column_exists($conn, 'post_class', $col)) {
        migrate_query($conn, "ALTER TABLE `post_class` " . $ddl, false);
        echo "added post_class.$col\n";
    }
}
// slug 回填：迁移时刻尚无自定义 slug，统一以 id 作为初始 slug（id 为主键必唯一）
if (migrate_column_exists($conn, 'post_class', 'slug')) {
    migrate_query($conn, "UPDATE `post_class` SET `slug` = `id` WHERE `slug` IS NULL OR `slug` = ''");
    if (!migrate_index_exists($conn, 'post_class', 'uniq_post_class_slug')) {
        migrate_query($conn, "ALTER TABLE `post_class` ADD UNIQUE KEY `uniq_post_class_slug` (`slug`)", false);
        echo "added unique index post_class.slug\n";
    }
}
// 默认授权种子（INSERT IGNORE 幂等）
migrate_query($conn, "INSERT IGNORE INTO permission (role_id, perm_key, allowed)
SELECT r.id, k.perm_key, 1 FROM role r
JOIN (SELECT 'content.post' AS perm_key UNION SELECT 'content.comment' UNION SELECT 'mod.delete_post' UNION SELECT 'mod.ban_user'
      UNION SELECT 'admin.panel' UNION SELECT 'admin.settings' UNION SELECT 'admin.boards' UNION SELECT 'admin.posts'
      UNION SELECT 'admin.roles' UNION SELECT 'admin.members' UNION SELECT 'admin.tags') k ON 1=1
WHERE r.slug = 'admin'", false);
migrate_query($conn, "INSERT IGNORE INTO permission (role_id, perm_key, allowed)
SELECT r.id, k.perm_key, 1 FROM role r
JOIN (SELECT 'content.post' AS perm_key UNION SELECT 'content.comment') k ON 1=1
WHERE r.slug = 'member'", false);

// 升级旧明文密码为哈希（不改变口令本身）
$res = $conn->query("SELECT username, password FROM users");
while ($row = $res->fetch_assoc()) {
    if (!dg_password_is_hashed($row['password'])) {
        $hash = dg_password_hash($row['password']);
        $up = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
        $up->bind_param('ss', $hash, $row['username']);
        $up->execute();
        $up->close();
        echo "hashed admin password: " . $row['username'] . "\n";
    }
}
$res2 = $conn->query("SELECT id, password FROM user");
while ($row = $res2->fetch_assoc()) {
    if ($row['password'] !== null && $row['password'] !== '' && !dg_password_is_hashed($row['password'])) {
        $hash = dg_password_hash($row['password']);
        $up = $conn->prepare("UPDATE user SET password = ? WHERE id = ?");
        $up->bind_param('ss', $hash, $row['id']);
        $up->execute();
        $up->close();
        echo "hashed user password: " . $row['id'] . "\n";
    }
}

$resetAdmin = in_array('--reset-admin', $argv, true);
if ($resetAdmin || !is_file(__DIR__ . '/../cofd/installed.lock')) {
    $pwd = dg_random_password(16);
    $hash = dg_password_hash($pwd);
    $stmt = $conn->prepare("UPDATE users SET password = ?, must_change_pw = 1 WHERE username = 'admin'");
    $stmt->bind_param('s', $hash);
    $stmt->execute();
    if ($stmt->affected_rows < 1) {
        $ins = $conn->prepare("INSERT INTO users (username, password, must_change_pw, created_at) VALUES ('admin', ?, 1, NOW())");
        $ins->bind_param('s', $hash);
        $ins->execute();
        $ins->close();
    }
    $stmt->close();
    $lock = __DIR__ . '/../cofd/installed.lock';
    if (!is_file($lock)) {
        @file_put_contents($lock, json_encode(array('migrated_at' => date('c'), 'version' => 'V1.53'), JSON_UNESCAPED_UNICODE));
    }
    echo "ADMIN_RESET admin / " . $pwd . "\n(首次登录后台必须修改密码)\n";
}

dg_log('install', 'migrate_done', array('reset_admin' => $resetAdmin ? 1 : 0));
echo "MIGRATION OK\n";
$conn->close();
