<?php
/**
 * 文章打赏穗币（N-01/N-03）
 * - 打赏人取会话用户，不信任前端 userid
 * - 事务化扣款 + 加款 + 写通知 + 更新打赏计数
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

function coin_get_post_author($conn, $postid)
{
    $stmt = $conn->prepare("SELECT fromer, phead FROM post WHERE id = ? LIMIT 1");
    $stmt->bind_param('s', $postid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row;
}
function coin_get_uname($conn, $uid)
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
$postid = isset($data['forwho']) ? (string)$data['forwho'] : '';
$givevalues = isset($data['value']) ? (int)$data['value'] : 0;
if ($givevalues <= 0 || $givevalues > 1000000) {
    dg_json_response(array('type' => 'error', 'message' => '打赏数额不合法'), 400);
}
$post = coin_get_post_author($conn, $postid);
if (!$post) {
    dg_json_response(array('type' => 'error', 'message' => '帖子不存在'), 404);
}
$forwho = (string)$post['fromer'];
if ($forwho === $userid) {
    dg_json_response(array('type' => 'error', 'message' => '不能给自己打赏'), 400);
}
$fromName = coin_get_uname($conn, $userid);
$toName = coin_get_uname($conn, $forwho);

$conn->begin_transaction();
try {
    $stmt = $conn->prepare("SELECT spkcin FROM user WHERE id = ? FOR UPDATE");
    $stmt->bind_param('s', $userid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row || (int)$row['spkcin'] < $givevalues) {
        $conn->rollback();
        $conn->close();
        dg_json_response(array('type' => 'error', 'message' => '穗币不足，无法打赏'), 400);
    }
    $stmt = $conn->prepare("UPDATE user SET spkcin = spkcin - ? WHERE id = ? AND spkcin >= ?");
    $stmt->bind_param('iss', $givevalues, $userid, $givevalues);
    $stmt->execute();
    if ($stmt->affected_rows < 1) {
        $stmt->close();
        $conn->rollback();
        $conn->close();
        dg_json_response(array('type' => 'error', 'message' => '打赏失败，请稍后再试'), 400);
    }
    $stmt->close();
    $up = $conn->prepare("UPDATE user SET spkcin = spkcin + ? WHERE id = ?");
    $up->bind_param('is', $givevalues, $forwho);
    $up->execute();
    $up->close();
    $pup = $conn->prepare("UPDATE post SET poot = poot + ? WHERE fromer = ?");
    $pup->bind_param('is', $givevalues, $forwho);
    $pup->execute();
    $pup->close();
    $timenow = date('Y-m-d H:i:s');
    $mail_id = 'coinc_' . $userid . $forwho . $givevalues . $timenow;
    $mail_title = '您的帖子' . $post['phead'] . '被' . $fromName . '打赏了' . $givevalues . '个穗币！';
    $mail_content = $timenow . '-' . $fromName . '打赏了你的帖子！';
    $mail = $conn->prepare("INSERT INTO `mail` (`id`, `title`, `content`, `user_for`) VALUES (?,?,?,?)");
    $mail->bind_param('ssss', $mail_id, $mail_title, $mail_content, $forwho);
    $mail->execute();
    $mail->close();
    $conn->commit();
    dg_log('content', 'post_reward', array('from' => $userid, 'to' => $forwho, 'post' => $postid, 'value' => $givevalues));
    $conn->close();
    echo json_encode(array('type' => 'success', 'message' => '打赏成功！'), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $conn->rollback();
    $conn->close();
    dg_log('content', 'post_reward_failed', array('error' => $e->getMessage()));
    echo json_encode(array('type' => 'error', 'message' => '打赏失败，请稍后再试'), JSON_UNESCAPED_UNICODE);
}
