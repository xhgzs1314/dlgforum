<?php
/**
 * 公共聊天室发送消息（N-01/N-02/N-05）
 * 身份信息取服务端会话，不信任客户端提交的昵称/ID/头像。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    http_response_code(405);
    exit;
}
$sess = dg_require_user_api();
$uid = (string)$sess['uid'];
$message = isset($_POST['message']) ? trim((string)$_POST['message']) : '';
if ($message === '') {
    exit;
}
if (mb_strlen($message) > 500) {
    $message = mb_substr($message, 0, 500);
}
$stmt = $conn->prepare("SELECT uname, tximg FROM user WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $uid);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
if (!$row) {
    http_response_code(403);
    exit;
}
$ary_msg = array(
    'name' => (string)$row['uname'],
    'msg' => $message,
    'id' => $uid,
    'png' => (string)$row['tximg'],
    'time' => date('Y-m-d H:i:s'),
);
$chat_file = __DIR__ . '/lts.txt';
file_put_contents($chat_file, json_encode($ary_msg, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
dg_log('chat', 'lobby_message_sent', array('uid' => $uid));
