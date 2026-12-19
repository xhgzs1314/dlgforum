<?php
/**
 * 回复评论（N-01/N-03/N-05）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/unread.php';
require_once __DIR__ . '/../cofd/mention.php';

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
if ($plnr === '' || $postid === '' || $befrom === '') {
    dg_json_response(array('type' => 'error', 'message' => '参数错误'), 400);
}
if (mb_strlen($plnr) > 2000) {
    $plnr = mb_substr($plnr, 0, 2000);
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
$stmt = $conn->prepare("INSERT INTO `comments` (`comment`, `created_at`, `post_id`, `user_id`, `likes`, `from`, `cid`) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param('sssssss', $plnr, $timenow, $postid, $userid, $ttt, $befrom, $cid_fr);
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
    $response = array('type' => 'success', 'message' => '评论成功');
} else {
    $response = array('type' => 'error', 'message' => '评论失败');
}
$conn->close();
dg_json_response($response);
