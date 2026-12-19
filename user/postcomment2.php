<?php
/**
 * 回复评论（N-01/N-03/N-05）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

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
$chk = $conn->prepare("SELECT 1 FROM post WHERE id = ? LIMIT 1");
$chk->bind_param('s', $postid);
$chk->execute();
$postExists = $chk->get_result()->num_rows > 0;
$chk->close();
if (!$postExists) {
    dg_json_response(array('type' => 'error', 'message' => '帖子不存在'), 404);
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
    dg_log('content', 'comment_reply_created', array('post_id' => $postid, 'uid' => $userid));
    $response = array('type' => 'success', 'message' => '评论成功');
} else {
    $response = array('type' => 'error', 'message' => '评论失败');
}
$conn->close();
dg_json_response($response);
