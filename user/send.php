<?php
/**
 * 公共聊天室发送消息（N-01/N-02/N-05/G-02/G-03）
 * 身份信息取服务端会话，不信任客户端提交的昵称/ID/头像。
 * 发言链路服务端强制：禁言 → 验证等级 → AutoMod → 慢模式。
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
    dg_json_response(array('type' => 'error', 'message' => '消息不能为空'), 400);
}
if (mb_strlen($message) > 500) {
    $message = mb_substr($message, 0, 500);
}

$mute = dg_mute_gate($conn, $uid);
if ($mute) {
    dg_json_response($mute, 403);
}
$verify = dg_verify_gate($conn, $uid);
if ($verify) {
    dg_json_response($verify, 403);
}
$automod = dg_automod_evaluate($conn, $uid, array(
    'message' => array('text' => $message, 'html' => false),
), 'chat', 'chat:lobby');
if ($automod['blocked']) {
    dg_json_response(array('type' => 'error', 'code' => 'automod_blocked', 'message' => $automod['message']), 403);
}
$message = (string)$automod['fields']['message'];
if ($message === '') {
    dg_json_response(array('type' => 'error', 'message' => '消息内容为空'), 400);
}
$slow = dg_slowmode_check($conn, 'chat', $uid);
if (!$slow['allowed']) {
    dg_json_response(array(
        'type' => 'error',
        'code' => 'slow_mode',
        'message' => $slow['message'],
        'retry_after' => $slow['retry_after'],
        'seconds' => $slow['seconds'],
    ), 429);
}

$stmt = $conn->prepare("SELECT uname, tximg FROM user WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $uid);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    $conn->close();
    dg_json_response(array('type' => 'error', 'message' => '用户不存在'), 403);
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
$conn->close();
dg_json_response(array('type' => 'success', 'message' => '发送成功'));
