<?php
/**
 * 回复评论（N-01/N-03/N-05）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/unread.php';
require_once __DIR__ . '/../cofd/mention.php';

function reply_tree_depth($conn, $parentCid, $max = 6)
{
    $depth = 1;
    $seen = array();
    $cur = (string)$parentCid;
    while ($cur !== '' && $cur !== 'null' && !isset($seen[$cur])) {
        $seen[$cur] = true;
        $stmt = $conn->prepare("SELECT parent_id, `from` FROM comments WHERE cid = ? LIMIT 1");
        if (!$stmt) break;
        $stmt->bind_param('s', $cur);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row) break;
        $next = trim((string)($row['parent_id'] ?? ''));
        if ($next === '' || $next === 'null') $next = trim((string)($row['from'] ?? ''));
        if ($next === '' || $next === 'null') break;
        $depth++;
        if ($depth >= $max) return $max;
        $cur = $next;
    }
    return $depth;
}

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    dg_json_response(array('type' => 'error', 'message' => '非法请求'), 405);
}
$rawData = file_get_contents('php://input');
$data = json_decode((string)$rawData, true);
if (!is_array($data)) {
    dg_json_response(array('type' => 'error', 'message' => '非法请求'), 400);
}
dg_require_post_aes_token($data);
$sess = dg_require_user_api();
$userid = (string)$sess['uid'];
$plnr = isset($data['plnr']) ? trim((string)$data['plnr']) : '';
$postid = isset($data['postid']) ? (string)$data['postid'] : '';
$befrom = isset($data['from']) ? (string)$data['from'] : '';
$parentId = isset($data['parent_id']) ? trim((string)$data['parent_id']) : '';
if ($parentId === '' || $parentId === 'null') $parentId = $befrom;
if ($plnr === '' || $postid === '' || $befrom === '' || $parentId === '') {
    dg_json_response(array('type' => 'error', 'message' => '参数错误'), 400);
}
if (mb_strlen($plnr) > 2000) {
    $plnr = mb_substr($plnr, 0, 2000);
}
/* E-04：父评论必须存在且属于同一帖子，避免跨帖挂载；深度上限 6 */
$pstmt = $conn->prepare("SELECT cid, user_id, post_id FROM comments WHERE cid = ? LIMIT 1");
$pstmt->bind_param('s', $parentId);
$pstmt->execute();
$parentRow = $pstmt->get_result()->fetch_assoc();
$pstmt->close();
if (!$parentRow || (string)$parentRow['post_id'] !== $postid) {
    dg_json_response(array('type' => 'error', 'code' => 'invalid_parent', 'message' => '被回复的评论不存在或不属于该帖子'), 400);
}
if (reply_tree_depth($conn, $parentId) >= 6) {
    dg_json_response(array('type' => 'error', 'code' => 'reply_depth_limit', 'message' => '回复层级已达上限，请直接回复该楼'), 400);
}
$chk = $conn->prepare("SELECT class FROM post WHERE id = ? LIMIT 1");
$chk->bind_param('s', $postid);
$chk->execute();
$postRow = $chk->get_result()->fetch_assoc();
$chk->close();
if (!$postRow) {
    dg_json_response(array('type' => 'error', 'message' => '帖子不存在'), 404);
}
/* G-01：楼中楼回复同受板块回复权限约束 */
$postBoard = (string)($postRow['class'] ?? '');
if ($postBoard !== '' && $postBoard !== 'noclass') {
    if (!dg_perm_board($conn, $userid, $postBoard, 'reply', false)) {
        dg_log('perm', 'comment_reply_denied', array('uid' => $userid, 'post_id' => $postid, 'board' => $postBoard));
        dg_json_response(array('type' => 'error', 'message' => '没有在该板块回复的权限'), 403);
    }
} elseif (!dg_perm_has($conn, $userid, 'content.comment', false)) {
    dg_log('perm', 'comment_reply_denied_global', array('uid' => $userid, 'post_id' => $postid));
    dg_json_response(array('type' => 'error', 'message' => '没有发表评论的权限'), 403);
}
/* G-02/G-03：禁言 → 验证等级 → AutoMod → 慢模式 */
$mute = dg_mute_gate($conn, $userid);
if ($mute) {
    dg_json_response($mute, 403);
}
$verify = dg_verify_gate($conn, $userid);
if ($verify) {
    dg_json_response($verify, 403);
}
$automod = dg_automod_evaluate($conn, $userid, array(
    'comment' => array('text' => $plnr, 'html' => false),
), 'comment', 'comment:reply');
if ($automod['blocked']) {
    dg_json_response(array('type' => 'error', 'code' => 'automod_blocked', 'message' => $automod['message']), 403);
}
$plnr = (string)$automod['fields']['comment'];
$slow = dg_slowmode_check($conn, 'comment', $userid);
if (!$slow['allowed']) {
    dg_json_response(array(
        'type' => 'error',
        'code' => 'slow_mode',
        'message' => $slow['message'],
        'retry_after' => $slow['retry_after'],
        'seconds' => $slow['seconds'],
    ), 429);
}
$cid_fr = '';
do {
    $cid_fr = '';
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    for ($i = 0; $i < 8; $i++) {
        $cid_fr .= $chars[random_int(0, strlen($chars) - 1)];
    }
    $s = $conn->prepare("SELECT 1 FROM comments WHERE cid = ? LIMIT 1");
    $s->bind_param('s', $cid_fr);
    $s->execute();
    $exists = $s->get_result()->num_rows > 0;
    $s->close();
} while ($exists);
$timenow = date('Y-m-d H:i:s');
$ttt = '0';
$stmt = $conn->prepare("INSERT INTO `comments` (`comment`, `created_at`, `post_id`, `user_id`, `likes`, `from`, `cid`, `parent_id`) VALUES (?,?,?,?,?,?,?,?)");
$stmt->bind_param('ssssssss', $plnr, $timenow, $postid, $userid, $ttt, $befrom, $cid_fr, $parentId);
if ($stmt->execute()) {
    $stmt->close();
    // H-01：帖子作者 + 本帖历史评论者 + 被回复的评论作者累加未读（排除回复者本人）
    try {
        $watchers = array();
        $postAuthor = '';
        $pa = $conn->prepare("SELECT fromer FROM post WHERE id = ? LIMIT 1");
        if ($pa) {
            $pa->bind_param('s', $postid);
            $pa->execute();
            $parow = $pa->get_result()->fetch_assoc();
            $pa->close();
            if ($parow) {
                $postAuthor = (string)$parow['fromer'];
                $watchers[] = $postAuthor;
            }
        }
        $w = $conn->prepare("SELECT DISTINCT user_id FROM `comments` WHERE post_id = ? AND user_id <> ? LIMIT 200");
        if ($w) {
            $w->bind_param('ss', $postid, $userid);
            $w->execute();
            $wres = $w->get_result();
            while ($wr = $wres->fetch_assoc()) {
                $watchers[] = (string)$wr['user_id'];
            }
            $w->close();
        }
        if ($befrom !== '') {
            $rf = $conn->prepare("SELECT user_id FROM `comments` WHERE cid = ? LIMIT 1");
            if ($rf) {
                $rf->bind_param('s', $befrom);
                $rf->execute();
                $rfrow = $rf->get_result()->fetch_assoc();
                $rf->close();
                if ($rfrow && (string)$rfrow['user_id'] !== '') {
                    $watchers[] = (string)$rfrow['user_id'];
                }
            }
        }
        $watchers = array_values(array_unique(array_diff($watchers, array($userid))));
        dg_unread_bump($conn, $watchers, 'post', $postid);
        // F-03：@提及解析与落库（is_read=0 即未读，徽章直接统计该表）
        dg_mentions_create($conn, $userid, 'comment', $postid, $cid_fr, $plnr);
    } catch (Throwable $e) {
        dg_log('unread', 'comment_reply_unread_failed', array('error' => $e->getMessage()));
    }
    dg_log('content', 'comment_reply_created', array('post_id' => $postid, 'uid' => $userid));
    dg_audit('comment.create', 'comment', $cid_fr, null, array('post_id' => $postid, 'uid' => $userid, 'reply_to' => $befrom, 'parent_id' => $parentId, 'excerpt' => mb_substr($plnr, 0, 120)));
    $response = array('type' => 'success', 'message' => '评论成功', 'cid' => $cid_fr, 'parent_id' => $parentId);
} else {
    $response = array('type' => 'error', 'message' => '评论失败');
}
$conn->close();
dg_json_response($response);
