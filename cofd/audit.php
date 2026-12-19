<?php
/**
 * 审计日志（G-05）
 * - 落库 audit_log（后台可查 + 作为 mod-log 使用）
 * - 同时写入 cofd/logs/app-YYYY-MM-DD.log 保持文件日志连续
 * - 任何异常都不阻塞主业务
 */
if (!function_exists('dg_audit_ensure_table')) {
    function dg_audit_ensure_table($conn)
    {
        if (dg_table_exists($conn, 'audit_log')) {
            return true;
        }
        $ok = @$conn->query("CREATE TABLE IF NOT EXISTS `audit_log` (
            `id` bigint(20) NOT NULL AUTO_INCREMENT,
            `actor_id` varchar(255) DEFAULT NULL,
            `action` varchar(64) NOT NULL,
            `target_type` varchar(32) DEFAULT NULL,
            `target_id` varchar(255) DEFAULT NULL,
            `before_json` longtext,
            `after_json` longtext,
            `ip` varchar(64) DEFAULT NULL,
            `user_agent` varchar(255) DEFAULT NULL,
            `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_audit_actor_time` (`actor_id`, `created_at`),
            KEY `idx_audit_action_time` (`action`, `created_at`),
            KEY `idx_audit_target` (`target_type`, `target_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        return (bool)$ok;
    }
}

if (!function_exists('dg_audit_actor')) {
    function dg_audit_actor()
    {
        $admin = dg_admin_session();
        if ($admin && isset($admin['u'])) {
            return 'admin:' . (string)$admin['u'];
        }
        $user = dg_user_session();
        if ($user && isset($user['uid'])) {
            return (string)$user['uid'];
        }
        return 'system';
    }
}

if (!function_exists('dg_audit_json')) {
    function dg_audit_json($value)
    {
        if ($value === null) {
            return null;
        }
        if (is_array($value) || is_object($value)) {
            $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            return $json === false ? null : $json;
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        return (string)$value;
    }
}

if (!function_exists('dg_audit')) {
    /**
     * 写入一条审计日志
     * @param string $action 动作键（如 role.update / post.delete / automod.block）
     * @param string|null $targetType 目标类型（post/comment/role/user/board/setting/automod）
     * @param string|null $targetId 目标 id
     * @param mixed $before 变更前快照（数组/字符串/null）
     * @param mixed $after 变更后快照
     * @param string|null $actor 显式操作者（默认自动识别后台/前台会话）
     */
    function dg_audit($action, $targetType = null, $targetId = null, $before = null, $after = null, $actor = null)
    {
        $action = trim((string)$action);
        if ($action === '') {
            return false;
        }
        if ($actor === null || $actor === '') {
            $actor = dg_audit_actor();
        }
        $actor = (string)$actor;
        $action = substr($action, 0, 64);
        $targetType = $targetType === null ? null : substr((string)$targetType, 0, 32);
        $targetId = $targetId === null ? null : substr((string)$targetId, 0, 255);
        $beforeJson = dg_audit_json($before);
        $afterJson = dg_audit_json($after);
        $ip = isset($_SERVER['REMOTE_ADDR']) ? substr((string)$_SERVER['REMOTE_ADDR'], 0, 64) : '';
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? substr((string)$_SERVER['HTTP_USER_AGENT'], 0, 255) : '';

        dg_log('audit', $action, array(
            'actor' => $actor,
            'target_type' => $targetType,
            'target_id' => $targetId,
        ));

        $conn = dg_perm_conn();
        if (!$conn || !empty($conn->connect_error)) {
            return false;
        }
        if (!dg_table_exists($conn, 'audit_log') && !dg_audit_ensure_table($conn)) {
            return false;
        }
        $stmt = @$conn->prepare("INSERT INTO audit_log (actor_id, action, target_type, target_id, before_json, after_json, ip, user_agent) VALUES (?,?,?,?,?,?,?,?)");
        if (!$stmt) {
            dg_log('audit', 'audit_insert_prepare_failed', array('error' => $conn->error));
            return false;
        }
        $stmt->bind_param('ssssssss', $actor, $action, $targetType, $targetId, $beforeJson, $afterJson, $ip, $ua);
        $ok = @$stmt->execute();
        if (!$ok) {
            dg_log('audit', 'audit_insert_failed', array('error' => $stmt->error));
        }
        $stmt->close();
        return (bool)$ok;
    }
}

if (!function_exists('dg_audit_action_labels')) {
    function dg_audit_action_labels()
    {
        return array(
            'admin.login' => '后台登录',
            'admin.login_failed' => '后台登录失败',
            'admin.password_changed' => '后台修改密码',
            'admin.password_change_rejected' => '后台改密被拒',
            'post.create' => '发布帖子',
            'post.update' => '编辑帖子',
            'post.review' => '审核帖子',
            'post.delete' => '删除帖子',
            'comment.create' => '发表评论',
            'comment.review' => '审核评论',
            'comment.delete' => '删除评论',
            'report.create' => '提交举报',
            'report.handle' => '处理举报',
            'report.delete' => '删除举报',
            'attachment.delete' => '删除附件',
            'attachment.restore' => '恢复附件',
            'user.ban' => '封禁用户',
            'user.unban' => '解除封禁',
            'role.create' => '创建角色',
            'role.update' => '修改角色',
            'role.delete' => '删除角色',
            'role.permissions' => '修改角色权限',
            'user.roles' => '分配成员角色',
            'user.mute' => '禁言用户',
            'user.unmute' => '解除禁言',
            'board.create' => '创建分类/板块',
            'board.update' => '修改分类/板块',
            'board.delete' => '删除分类/板块',
            'board.permissions' => '修改板块权限',
            'mail.update' => '更新站内通知',
            'settings.update' => '修改治理设置',
            'settings.verify' => '修改验证等级',
            'settings.slowmode' => '修改慢模式',
            'automod.rule.create' => '新建自动审核规则',
            'automod.rule.update' => '修改自动审核规则',
            'automod.rule.delete' => '删除自动审核规则',
            'automod.block' => '自动审核·拦截',
            'automod.replace' => '自动审核·替换',
            'automod.alert' => '自动审核·告警',
            'automod.mute' => '自动审核·禁言',
        );
    }
}

if (!function_exists('dg_audit_action_label')) {
    function dg_audit_action_label($action)
    {
        $labels = dg_audit_action_labels();
        $action = (string)$action;
        return isset($labels[$action]) ? $labels[$action] : $action;
    }
}
