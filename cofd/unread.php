<?php
/**
 * 未读计数核心（H-01）
 * 数据表：unread(user_id, scope_type, scope_id, last_read_id, last_read_at, unread_count, muted_until)
 * scope_type 约定：
 *   post    → scope_id = 帖子 id，表示"该帖有我未看过的回复"
 *   mention → scope_id = 'mentions'，表示"我有未读的 @提及"
 * 所有函数静默容错：未读模块故障不得影响主业务。
 */

if (!function_exists('dg_unread_bump')) {

    /** 给一组用户累加未读（排除空值，由调用方排除触发者本人） */
    function dg_unread_bump($conn, array $userIds, $scopeType, $scopeId)
    {
        $userIds = array_values(array_unique(array_filter(array_map('strval', $userIds), function ($v) {
            return (string)$v !== '';
        })));
        if (!$userIds) {
            return false;
        }
        $ok = true;
        $stmt = $conn->prepare(
            "INSERT INTO `unread` (`user_id`, `scope_type`, `scope_id`, `unread_count`, `last_read_at`)
             VALUES (?,?,?,1,NULL)
             ON DUPLICATE KEY UPDATE `unread_count` = `unread_count` + 1"
        );
        if (!$stmt) {
            return false;
        }
        foreach ($userIds as $uid) {
            $stmt->bind_param('sss', $uid, $scopeType, $scopeId);
            if (!$stmt->execute()) {
                $ok = false;
            }
        }
        $stmt->close();
        return $ok;
    }

    /** 清除某个 scope 的未读并记录已读时间 */
    function dg_unread_mark_read($conn, $uid, $scopeType, $scopeId)
    {
        $uid = (string)$uid;
        if ($uid === '') {
            return false;
        }
        $stmt = $conn->prepare(
            "INSERT INTO `unread` (`user_id`, `scope_type`, `scope_id`, `unread_count`, `last_read_at`)
             VALUES (?,?,?,0,NOW())
             ON DUPLICATE KEY UPDATE `unread_count` = 0, `last_read_at` = NOW()"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('sss', $uid, $scopeType, $scopeId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** 一键全部已读：unread 清零 + 未读提及标记已读 */
    function dg_unread_mark_all($conn, $uid)
    {
        $uid = (string)$uid;
        if ($uid === '') {
            return false;
        }
        $ok = true;
        $stmt = $conn->prepare("UPDATE `unread` SET `unread_count` = 0, `last_read_at` = NOW() WHERE `user_id` = ?");
        if ($stmt) {
            $stmt->bind_param('s', $uid);
            if (!$stmt->execute()) {
                $ok = false;
            }
            $stmt->close();
        }
        $stmt2 = $conn->prepare("UPDATE `mention` SET `is_read` = 1 WHERE `mentioned_user_id` = ? AND `is_read` = 0");
        if ($stmt2) {
            $stmt2->bind_param('s', $uid);
            if (!$stmt2->execute()) {
                $ok = false;
            }
            $stmt2->close();
        }
        return $ok;
    }

    /**
     * 徽章计数：['post' => n, 'mention' => n, 'total' => n]
     * post 未读以 unread 表为准；mention 未读直接以 mention.is_read=0 计数为准
     * （进入帖子时 dg_mentions_mark_post_read 会同步清零，单一数据源避免不同步）
     */
    function dg_unread_badges($conn, $uid)
    {
        $uid = (string)$uid;
        $badges = array('post' => 0, 'mention' => 0, 'total' => 0);
        if ($uid === '') {
            return $badges;
        }
        $stmt = $conn->prepare(
            "SELECT `scope_type`, SUM(`unread_count`) AS c FROM `unread`
             WHERE `user_id` = ? AND `unread_count` > 0 AND `scope_type` <> 'mention' GROUP BY `scope_type`"
        );
        if ($stmt) {
            $stmt->bind_param('s', $uid);
            if ($stmt->execute()) {
                $res = $stmt->get_result();
                while ($row = $res->fetch_assoc()) {
                    $n = (int)$row['c'];
                    $badges[(string)$row['scope_type']] = $n;
                    $badges['total'] += $n;
                }
            }
            $stmt->close();
        }
        $stmt2 = $conn->prepare(
            "SELECT COUNT(*) AS c FROM `mention` WHERE `mentioned_user_id` = ? AND `is_read` = 0"
        );
        if ($stmt2) {
            $stmt2->bind_param('s', $uid);
            if ($stmt2->execute()) {
                $row2 = $stmt2->get_result()->fetch_assoc();
                $badges['mention'] = $row2 ? (int)$row2['c'] : 0;
                $badges['total'] += $badges['mention'];
            }
            $stmt2->close();
        }
        return $badges;
    }

    /** 某 scope 上次已读时间（无记录返回 null，由调用方兜底窗口期） */
    function dg_unread_last_read_at($conn, $uid, $scopeType, $scopeId)
    {
        $stmt = $conn->prepare("SELECT `last_read_at` FROM `unread` WHERE `user_id` = ? AND `scope_type` = ? AND `scope_id` = ? LIMIT 1");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('sss', $uid, $scopeType, $scopeId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? $row['last_read_at'] : null;
    }
}
