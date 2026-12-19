<?php
/**
 * L-02：内容审核工作台核心（帖子/评论/举报/附件四队列 + 批量处置）
 *
 * 所有写操作只接受白名单 tab/action 与 id 列表，逐条记录 before/after 快照并写审计；
 * 帖子状态与 zt 双写（zt 是前台可见性的唯一开关），评论采用软删以保留树结构。
 */
if (!function_exists('dg_moderation_tabs')) {
    function dg_moderation_tabs()
    {
        return array('post' => '帖子', 'comment' => '评论', 'report' => '举报', 'attachment' => '附件');
    }
}

if (!function_exists('dg_moderation_actions')) {
    function dg_moderation_actions($tab)
    {
        $common = array('approve' => '通过', 'reject' => '驳回', 'delete' => '删除');
        if ($tab === 'report') {
            return array('approve' => '举报成立', 'reject' => '举报不成立', 'delete' => '删除举报');
        }
        if ($tab === 'attachment') {
            return array('approve' => '恢复', 'reject' => '下架', 'delete' => '删除');
        }
        return $common;
    }
}

if (!function_exists('dg_moderation_status_options')) {
    function dg_moderation_status_options($tab)
    {
        if ($tab === 'attachment') {
            return array('active' => '正常', 'deleted' => '已下架', 'all' => '全部');
        }
        if ($tab === 'report') {
            return array('pending' => '待处理', 'handled' => '已成立', 'rejected' => '已驳回', 'all' => '全部');
        }
        return array('pending' => '待审', 'approved' => '已通过', 'rejected' => '已驳回', 'deleted' => '已删除', 'all' => '全部');
    }
}

if (!function_exists('dg_moderation_bind')) {
    function dg_moderation_bind($stmt, $types, $params)
    {
        $refs = array();
        $refs[] = &$types;
        foreach ($params as $k => $v) {
            $refs[] = &$params[$k];
        }
        return call_user_func_array(array($stmt, 'bind_param'), $refs);
    }
}

if (!function_exists('dg_moderation_rows')) {
    /** 返回当前页队列行，并把总数写回 $total */
    function dg_moderation_rows($conn, $tab, $status, $page, $perPage, &$total)
    {
        $total = 0;
        $limit = max(1, min(100, (int)$perPage));
        $offset = max(0, ((int)$page - 1) * $limit);
        $where = '1=1';
        $params = array();
        $types = '';
        if ($status !== 'all') {
            if ($tab === 'attachment') {
                $where = $status === 'deleted' ? 'q.deleted_at IS NOT NULL' : 'q.deleted_at IS NULL';
            } else {
                $where = 'q.status = ?';
                $params[] = $status;
                $types = 's';
            }
        }
        if ($tab === 'post') {
            $from = "FROM post q LEFT JOIN user u ON u.id = q.fromer";
            $cols = "q.id, q.phead AS title, q.fromer AS author_id, u.uname AS author, q.timei AS created_at, q.status, q.zt, q.class";
            $order = 'q.timei DESC, q.id DESC';
        } elseif ($tab === 'comment') {
            $from = "FROM comments q LEFT JOIN user u ON u.id = q.user_id";
            $cols = "q.cid AS id, q.comment AS title, q.user_id AS author_id, u.uname AS author, q.created_at, q.status, q.post_id, q.deleted_at";
            $order = 'q.created_at DESC, q.cid DESC';
        } elseif ($tab === 'report') {
            $from = "FROM report q LEFT JOIN user u ON u.id = q.reporter_id";
            $cols = "q.id, q.target_type, q.target_id, q.reason AS title, q.reporter_id AS author_id, u.uname AS author, q.status, q.created_at, q.handled_by";
            $order = 'q.created_at DESC, q.id DESC';
        } elseif ($tab === 'attachment') {
            $from = "FROM attachment q LEFT JOIN user u ON u.id = q.owner_id";
            $cols = "q.id, q.original_name AS title, q.owner_id AS author_id, u.uname AS author, q.path, q.mime, q.size, q.created_at, q.deleted_at,
                     CASE WHEN q.deleted_at IS NULL THEN 'approved' ELSE 'deleted' END AS status";
            $order = 'q.created_at DESC, q.id DESC';
        } else {
            return array();
        }
        $cntStmt = @$conn->prepare("SELECT COUNT(*) AS n $from WHERE $where");
        if (!$cntStmt) {
            return array();
        }
        if ($types !== '') {
            dg_moderation_bind($cntStmt, $types, $params);
        }
        $cntStmt->execute();
        $cr = $cntStmt->get_result();
        if ($cr && $crow = $cr->fetch_assoc()) {
            $total = (int)$crow['n'];
        }
        $cntStmt->close();
        $sql = "SELECT $cols $from WHERE $where ORDER BY $order LIMIT ? OFFSET ?";
        $stmt = @$conn->prepare($sql);
        if (!$stmt) {
            return array();
        }
        $allParams = $params;
        $allParams[] = $limit;
        $allParams[] = $offset;
        dg_moderation_bind($stmt, $types . 'ii', $allParams);
        $stmt->execute();
        $rs = $stmt->get_result();
        $rows = array();
        while ($rs && $r = $rs->fetch_assoc()) {
            $rows[] = $r;
        }
        $stmt->close();
        return $rows;
    }
}

if (!function_exists('dg_moderation_comment_descendants')) {
    function dg_moderation_comment_descendants($conn, $cid)
    {
        $ids = array((string)$cid);
        $queue = array((string)$cid);
        $seen = array();
        while (count($queue) && count($ids) < 200) {
            $cur = array_shift($queue);
            if (isset($seen[$cur])) {
                continue;
            }
            $seen[$cur] = true;
            $stmt = @$conn->prepare("SELECT cid FROM comments WHERE parent_id = ?");
            if (!$stmt) {
                break;
            }
            $stmt->bind_param('s', $cur);
            $stmt->execute();
            $rs = $stmt->get_result();
            while ($rs && $r = $rs->fetch_assoc()) {
                $child = (string)$r['cid'];
                if (!in_array($child, $ids, true)) {
                    $ids[] = $child;
                    $queue[] = $child;
                }
            }
            $stmt->close();
        }
        return $ids;
    }
}

if (!function_exists('dg_moderation_target_status')) {
    /** 举报成立时对被举报目标执行下架；返回变更摘要 */
    function dg_moderation_target_status($conn, $targetType, $targetId, $actor)
    {
        $targetId = (string)$targetId;
        if ($targetType === 'post') {
            $s = @$conn->prepare("UPDATE post SET status = 'rejected', zt = '0', reviewed_at = NOW(), reviewed_by = ? WHERE id = ?");
            if ($s) {
                $s->bind_param('ss', $actor, $targetId);
                $s->execute();
                $s->close();
            }
            return array('status' => 'rejected', 'zt' => '0');
        }
        if ($targetType === 'comment') {
            $s = @$conn->prepare("UPDATE comments SET status = 'rejected', reviewed_at = NOW(), reviewed_by = ? WHERE cid = ?");
            if ($s) {
                $s->bind_param('ss', $actor, $targetId);
                $s->execute();
                $s->close();
            }
            return array('status' => 'rejected');
        }
        if ($targetType === 'attachment') {
            $s = @$conn->prepare("UPDATE attachment SET deleted_at = NOW() WHERE id = ?");
            if ($s) {
                $s->bind_param('s', $targetId);
                $s->execute();
                $s->close();
            }
            return array('deleted_at' => 'now');
        }
        return array();
    }
}

if (!function_exists('dg_moderation_apply')) {
    /**
     * 批量处置。$ids 为字符串 id 数组，返回 array(ok, fail, errors)
     */
    function dg_moderation_apply($conn, $tab, $action, $ids, $actor)
    {
        $result = array('ok' => 0, 'fail' => 0, 'errors' => array());
        $tabs = dg_moderation_tabs();
        $actions = dg_moderation_actions($tab);
        if (!isset($tabs[$tab]) || !isset($actions[$action]) || !is_array($ids)) {
            $result['errors'][] = 'invalid_request';
            return $result;
        }
        $ids = array_slice(array_values(array_unique(array_filter(array_map('strval', $ids), function ($v) { return $v !== ''; }))), 0, 100);
        if (!count($ids)) {
            $result['errors'][] = 'empty_selection';
            return $result;
        }
        foreach ($ids as $id) {
            if (strlen($id) > 255) {
                $result['fail']++;
                continue;
            }
            $before = null;
            $actionLabel = $action;
            $auditAction = '';
            $targetType = $tab;
            if ($tab === 'post') {
                $s = @$conn->prepare("SELECT id, phead, zt, status FROM post WHERE id = ? LIMIT 1");
                $s->bind_param('s', $id);
                $s->execute();
                $before = $s->get_result()->fetch_assoc();
                $s->close();
                if (!$before) {
                    $result['fail']++;
                    continue;
                }
                $afterStatus = $action === 'approve' ? 'approved' : ($action === 'reject' ? 'rejected' : 'deleted');
                $zt = $action === 'approve' ? '1' : '0';
                $s = @$conn->prepare("UPDATE post SET status = ?, zt = ?, reviewed_at = NOW(), reviewed_by = ? WHERE id = ?");
                $s->bind_param('ssss', $afterStatus, $zt, $actor, $id);
                $s->execute();
                $s->close();
                if ($action === 'delete') {
                    foreach (array('post_tag', 'mention') as $t) {
                        $s = @$conn->prepare("DELETE FROM $t WHERE post_id = ?");
                        if ($s) {
                            $s->bind_param('s', $id);
                            $s->execute();
                            $s->close();
                        }
                    }
                    $s = @$conn->prepare("DELETE FROM unread WHERE scope_type = 'post' AND scope_id = ?");
                    if ($s) {
                        $s->bind_param('s', $id);
                        $s->execute();
                        $s->close();
                    }
                }
                $auditAction = $action === 'delete' ? 'post.delete' : 'post.review';
                $after = array('status' => $afterStatus, 'zt' => $zt, 'reviewed_by' => $actor);
            } elseif ($tab === 'comment') {
                $s = @$conn->prepare("SELECT cid, comment, status, deleted_at FROM comments WHERE cid = ? LIMIT 1");
                $s->bind_param('s', $id);
                $s->execute();
                $before = $s->get_result()->fetch_assoc();
                $s->close();
                if (!$before) {
                    $result['fail']++;
                    continue;
                }
                $idsToUpdate = $action === 'delete' ? dg_moderation_comment_descendants($conn, $id) : array($id);
                $afterStatus = $action === 'approve' ? 'approved' : ($action === 'reject' ? 'rejected' : 'deleted');
                $marks = implode(',', array_fill(0, count($idsToUpdate), '?'));
                $params = array($afterStatus, $actor);
                $types = 'ss';
                if ($action === 'delete') {
                    $sql = "UPDATE comments SET status = ?, deleted_at = NOW(), reviewed_by = ? WHERE cid IN ($marks)";
                } else {
                    $sql = "UPDATE comments SET status = ?, reviewed_at = NOW(), reviewed_by = ? WHERE cid IN ($marks)";
                }
                $params = array_merge($params, $idsToUpdate);
                $types .= str_repeat('s', count($idsToUpdate));
                $s = @$conn->prepare($sql);
                if ($s) {
                    dg_moderation_bind($s, $types, $params);
                    $s->execute();
                    $s->close();
                }
                $auditAction = $action === 'delete' ? 'comment.delete' : 'comment.review';
                $after = array('status' => $afterStatus, 'affected' => $idsToUpdate, 'reviewed_by' => $actor);
            } elseif ($tab === 'report') {
                $s = @$conn->prepare("SELECT id, target_type, target_id, reason, status FROM report WHERE id = ? LIMIT 1");
                $s->bind_param('s', $id);
                $s->execute();
                $before = $s->get_result()->fetch_assoc();
                $s->close();
                if (!$before) {
                    $result['fail']++;
                    continue;
                }
                $targetType = (string)$before['target_type'];
                if ($action === 'delete') {
                    $s = @$conn->prepare("DELETE FROM report WHERE id = ?");
                    $s->bind_param('s', $id);
                    $s->execute();
                    $s->close();
                    $auditAction = 'report.delete';
                    $after = array('deleted' => true);
                } else {
                    $reportStatus = $action === 'approve' ? 'handled' : 'rejected';
                    $after = array('status' => $reportStatus, 'handled_by' => $actor);
                    if ($action === 'approve') {
                        $after['target'] = dg_moderation_target_status($conn, $targetType, (string)$before['target_id'], $actor);
                    }
                    $s = @$conn->prepare("UPDATE report SET status = ?, handled_at = NOW(), handled_by = ? WHERE id = ?");
                    $s->bind_param('sss', $reportStatus, $actor, $id);
                    $s->execute();
                    $s->close();
                    $auditAction = 'report.handle';
                }
            } else {
                $s = @$conn->prepare("SELECT id, original_name, path, deleted_at FROM attachment WHERE id = ? LIMIT 1");
                $s->bind_param('s', $id);
                $s->execute();
                $before = $s->get_result()->fetch_assoc();
                $s->close();
                if (!$before) {
                    $result['fail']++;
                    continue;
                }
                if ($action === 'approve') {
                    $s = @$conn->prepare("UPDATE attachment SET deleted_at = NULL WHERE id = ?");
                    $auditAction = 'attachment.restore';
                    $after = array('deleted_at' => null);
                } else {
                    $s = @$conn->prepare("UPDATE attachment SET deleted_at = NOW() WHERE id = ?");
                    $auditAction = 'attachment.delete';
                    $after = array('deleted_at' => 'now');
                }
                if ($s) {
                    $s->bind_param('s', $id);
                    $s->execute();
                    $s->close();
                }
            }
            dg_audit($auditAction, $targetType, $id, $before, $after, $actor);
            $result['ok']++;
        }
        return $result;
    }
}

/* ---------------- L-03：成员封禁/踢出 ---------------- */

if (!function_exists('dg_user_ban_status')) {
    /** 返回仍在有效期内的封禁行（until 为空 = 永久），否则 null */
    function dg_user_ban_status($conn, $uid)
    {
        $uid = (string)$uid;
        if ($uid === '' || !($conn instanceof mysqli) || !empty($conn->connect_error)) {
            return null;
        }
        if (function_exists('dg_table_exists') && !dg_table_exists($conn, 'user_ban')) {
            return null;
        }
        $stmt = @$conn->prepare("SELECT user_id, kind, reason, until, created_by, created_at FROM user_ban WHERE user_id = ? AND (until IS NULL OR until > NOW()) LIMIT 1");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('s', $uid);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? $row : null;
    }
}

if (!function_exists('dg_user_ban_apply')) {
    /** kind=ban|kick；minutes 为空或 <=0 表示永久；写审计后返回状态行 */
    function dg_user_ban_apply($conn, $uid, $kind, $minutes, $reason, $actor)
    {
        $uid = (string)$uid;
        $kind = in_array($kind, array('ban', 'kick'), true) ? $kind : 'ban';
        $minutes = max(0, min(525600, (int)$minutes));
        $reason = mb_substr(trim((string)$reason), 0, 255, 'UTF-8');
        $before = dg_user_ban_status($conn, $uid);
        $until = $minutes > 0 ? date('Y-m-d H:i:s', time() + $minutes * 60) : null;
        $stmt = @$conn->prepare("INSERT INTO user_ban (user_id, kind, reason, until, created_by, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE kind = VALUES(kind), reason = VALUES(reason), until = VALUES(until), created_by = VALUES(created_by), created_at = NOW()");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('sssss', $uid, $kind, $reason, $until, $actor);
        $ok = $stmt->execute();
        $stmt->close();
        if ($ok) {
            dg_audit('user.ban', 'user', $uid, $before, array('kind' => $kind, 'reason' => $reason, 'until' => $until, 'actor' => $actor), $actor);
            return dg_user_ban_status($conn, $uid);
        }
        return false;
    }
}

if (!function_exists('dg_user_ban_clear')) {
    function dg_user_ban_clear($conn, $uid, $actor)
    {
        $uid = (string)$uid;
        $before = dg_user_ban_status($conn, $uid);
        $stmt = @$conn->prepare("DELETE FROM user_ban WHERE user_id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('s', $uid);
        $ok = $stmt->execute();
        $stmt->close();
        if ($ok) {
            dg_audit('user.unban', 'user', $uid, $before, array('banned' => false), $actor);
        }
        return (bool)$ok;
    }
}
