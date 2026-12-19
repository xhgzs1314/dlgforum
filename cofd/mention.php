<?php
/**
 * @提及核心（F-03 / H-05）
 * 数据表：mention(message_id, post_id, comment_cid, mentioned_user_id, mentioned_role_id, actor_id, is_read, created_at)
 * 规则：
 *   - 从纯文本中提取 @名字（先 strip_tags，避免把属性值当提及）
 *   - 名字先按登录名 username 精确匹配，再按昵称 uname 精确匹配；取先命中者
 *   - 每条内容最多解析 10 个提及（对齐 Discord 上限）
 *   - 不给作者本人发提及（@自己静默忽略）
 */

if (!function_exists('dg_mention_extract_names')) {

    if (!defined('DG_MENTION_MAX')) {
        define('DG_MENTION_MAX', 10);
    }

    /** 从（可能是 HTML 的）内容中提取被 @ 的名字列表 */
    function dg_mention_extract_names($text)
    {
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$text)));
        $names = array();
        if ($plain !== '' && preg_match_all('/@([A-Za-z0-9_\-\x{4e00}-\x{9fff}]{1,32})/u', $plain, $m)) {
            foreach ($m[1] as $n) {
                $names[] = $n;
            }
        }
        return array_values(array_unique($names));
    }

    /**
     * 名字 → 用户 id 列表（去重、排除作者本人、上限 10）
     * 返回 array<string uid>
     */
    function dg_mention_resolve_users($conn, array $names, $excludeUid = null)
    {
        $names = array_slice(array_values(array_unique(array_filter($names, 'strlen'))), 0, DG_MENTION_MAX);
        if (!$names) {
            return array();
        }
        $excludeUid = ($excludeUid === null) ? null : (string)$excludeUid;
        $found = array();
        foreach (array('username', 'uname') as $field) {
            $missing = array();
            foreach ($names as $n) {
                if (!isset($found[$n])) {
                    $missing[] = $n;
                }
            }
            if (!$missing) {
                break;
            }
            $placeholders = implode(',', array_fill(0, count($missing), '?'));
            $types = str_repeat('s', count($missing));
            $stmt = $conn->prepare("SELECT id, {$field} AS f FROM `user` WHERE `{$field}` IN ({$placeholders}) LIMIT 20");
            if (!$stmt) {
                continue;
            }
            $stmt->bind_param($types, ...$missing);
            $stmt->execute();
            $res = $stmt->get_result();
            $hitNames = array();
            while ($row = $res->fetch_assoc()) {
                $uid = (string)$row['id'];
                if ($excludeUid !== null && $uid === $excludeUid) {
                    continue;
                }
                if (isset($found[$row['f']])) {
                    continue;
                }
                $found[(string)$row['f']] = $uid;
                $hitNames[] = (string)$row['f'];
            }
            $stmt->close();
        }
        // 保序去重：按 names 出现顺序输出
        $out = array();
        $seen = array();
        foreach ($names as $n) {
            if (isset($found[$n])) {
                $uid = $found[$n];
                if (!isset($seen[$uid])) {
                    $seen[$uid] = true;
                    $out[] = $uid;
                }
            }
        }
        return $out;
    }

    /**
     * 为一条内容创建提及记录
     * $kind: 'post'（$postId 有效）| 'comment'（$postId + $commentCid 有效）
     * 返回被提及的 uid 列表
     */
    function dg_mentions_create($conn, $actorUid, $kind, $postId, $commentCid, $text)
    {
        $actorUid = ($actorUid === null) ? null : (string)$actorUid;
        $names = dg_mention_extract_names($text);
        if (!$names) {
            return array();
        }
        $uids = dg_mention_resolve_users($conn, $names, $actorUid);
        if (!$uids) {
            return array();
        }
        $stmt = $conn->prepare(
            "INSERT INTO `mention` (`post_id`, `comment_cid`, `mentioned_user_id`, `actor_id`, `is_read`)
             VALUES (?,?,?,?,0)"
        );
        if (!$stmt) {
            return array();
        }
        foreach ($uids as $uid) {
            $stmt->bind_param('ssss', $postId, $commentCid, $uid, $actorUid);
            $stmt->execute();
        }
        $stmt->close();
        return $uids;
    }

    /** 清除某用户在某帖下的未读提及（进入帖子详情时调用） */
    function dg_mentions_mark_post_read($conn, $uid, $postId)
    {
        $stmt = $conn->prepare(
            "UPDATE `mention` SET `is_read` = 1
             WHERE `mentioned_user_id` = ? AND `post_id` = ? AND `is_read` = 0"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ss', $uid, $postId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
