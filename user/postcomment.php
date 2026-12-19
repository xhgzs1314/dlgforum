<?php
/**
 * 发表评论（N-01/N-03/N-05）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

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
    $stmt = $conn->prepare("SELECT fromer, phead FROM post WHERE id = ? LIMIT 1");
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
$timenow = date('Y-m-d H:i:s');
$ttt = '0';
$befrom = 'null';
$cid_fr = comment_unique_id($conn);
$stmt = $conn->prepare("INSERT INTO `comments` (`comment`, `created_at`, `post_id`, `user_id`, `likes`, `from`, `cid`) VALUES (?,?,?,?,?,?,?)");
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
    dg_log('content', 'comment_created', array('post_id' => $postid, 'uid' => $userid));
    $response = array('type' => 'success', 'message' => '评论成功');
} else {
    $response = array('type' => 'error', 'message' => '评论失败');
}
$conn->close();
dg_json_response($response);
