<?php
/**
 * 发表评论（N-01/N-03/N-05）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/unread.php';
require_once __DIR__ . '/../cofd/mention.php';

function comment_unique_id($conn)
{
    do {
        $id = '';
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        for ($i = 0; $i < 8; $i++) {
            $id .= $chars[random_int(0, strlen($chars) - 1)];
        }
        $stmt = $conn->prepare("SELECT 1 FROM comments WHERE cid = ? LIMIT 1");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
    } while ($exists);
    return $id;
}

function comment_post_author($conn, $postid)
{
    $stmt = $conn->prepare("SELECT fromer, phead, class FROM post WHERE id = ? LIMIT 1");
    $stmt->bind_param('s', $postid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row;
}

function comment_user_name($conn, $uid)
{
    $stmt = $conn->prepare("SELECT uname FROM user WHERE id = ? LIMIT 1");
    $stmt->bind_param('s', $uid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ? (string)$row['uname'] : '';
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
if ($plnr === '' || $postid === '') {
    dg_json_response(array('type' => 'error', 'message' => '评论内容不能为空'), 400);
}
if (mb_strlen($plnr) > 2000) {
    $plnr = mb_substr($plnr, 0, 2000);
}
$post = comment_post_author($conn, $postid);
if (!$post) {
    dg_json_response(array('type' => 'error', 'message' => '帖子不存在'), 404);
}
/* G-01：板块回复权限（reply 覆盖 → 回落 content.comment），noclass 不受板块约束 */
$postBoard = (string)($post['class'] ?? '');
if ($postBoard !== '' && $postBoard !== 'noclass') {
    if (!dg_perm_board($conn, $userid, $postBoard, 'reply', false)) {
        dg_log('perm', 'comment_denied', array('uid' => $userid, 'post_id' => $postid, 'board' => $postBoard));
        dg_json_response(array('type' => 'error', 'message' => '没有在该板块回复的权限'), 403);
    }
} elseif (!dg_perm_has($conn, $userid, 'content.comment', false)) {
    dg_log('perm', 'comment_denied_global', array('uid' => $userid, 'post_id' => $postid));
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
), 'comment', 'comment:create');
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
$timenow = date('Y-m-d H:i:s');
$ttt = '0';
$befrom = 'null';
$cid_fr = comment_unique_id($conn);
$stmt = $conn->prepare("INSERT INTO `comments` (`comment`, `created_at`, `post_id`, `user_id`, `likes`, `from`, `cid`, `parent_id`) VALUES (?,?,?,?,?,?,?,NULL)");
$stmt->bind_param('sssssss', $plnr, $timenow, $postid, $userid, $ttt, $befrom, $cid_fr);
if ($stmt->execute()) {
    $stmt->close();
    try {
        $authorName = comment_user_name($conn, $userid);
        $mail_id = $postid . $userid . $post['fromer'] . $timenow;
        $mail_title = '您的帖子' . $post['phead'] . '有新评论了-' . $timenow;
        $mail_content = $timenow . '-' . $authorName . '给予了你的帖子评论！快去回复吧！';
        $mail = $conn->prepare("INSERT INTO `mail` (`id`, `title`, `content`, `user_for`) VALUES (?,?,?,?)");
        $mail->bind_param('ssss', $mail_id, $mail_title, $mail_content, $post['fromer']);
        $mail->execute();
        $mail->close();
    } catch (Throwable $e) {
        dg_log('content', 'comment_mail_failed', array('error' => $e->getMessage()));
    }
    // H-01：给帖子作者与本帖历史评论者累加未读（排除评论者本人）
    try {
        $watchers = array($post['fromer']);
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
        $watchers = array_values(array_unique(array_diff($watchers, array($userid))));
        dg_unread_bump($conn, $watchers, 'post', $postid);
        // F-03：解析 @提及并写入 mention 表（is_read=0 即未读，徽章直接统计该表）
        dg_mentions_create($conn, $userid, 'comment', $postid, $cid_fr, $plnr);
    } catch (Throwable $e) {
        dg_log('unread', 'comment_unread_failed', array('error' => $e->getMessage()));
    }
    dg_log('content', 'comment_created', array('post_id' => $postid, 'uid' => $userid));
    dg_audit('comment.create', 'comment', $cid_fr, null, array('post_id' => $postid, 'uid' => $userid, 'parent_id' => null, 'excerpt' => mb_substr($plnr, 0, 120)));
    $response = array('type' => 'success', 'message' => '评论成功', 'cid' => $cid_fr, 'parent_id' => null);
} else {
    $response = array('type' => 'error', 'message' => '评论失败');
}
$conn->close();
dg_json_response($response);
