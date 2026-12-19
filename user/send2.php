<?php
/**
 * 私信发送消息（N-01/N-07/G-02/G-03）
 * 不再信任 Cookie 中的任意文件路径；经白名单 + 会话归属校验。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/chat.php';

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    http_response_code(405);
    exit;
}
$sess = dg_require_user_api();
$uid = (string)$sess['uid'];
$message = isset($_POST['message']) ? trim((string)$_POST['message']) : '';
if ($message === '') {
    $conn->close();
    dg_json_response(array('type' => 'error', 'message' => '消息不能为空'), 400);
}
if (mb_strlen($message) > 500) {
    $message = mb_substr($message, 0, 500);
}
$mute = dg_mute_gate($conn, $uid);
if ($mute) {
    $conn->close();
    dg_json_response($mute, 403);
}
$verify = dg_verify_gate($conn, $uid);
if ($verify) {
    $conn->close();
    dg_json_response($verify, 403);
}
$automod = dg_automod_evaluate($conn, $uid, array(
    'message' => array('text' => $message, 'html' => false),
), 'dm', 'dm:send');
if ($automod['blocked']) {
    $conn->close();
    dg_json_response(array('type' => 'error', 'code' => 'automod_blocked', 'message' => $automod['message']), 403);
}
$message = (string)$automod['fields']['message'];
if ($message === '') {
    $conn->close();
    dg_json_response(array('type' => 'error', 'message' => '消息内容为空'), 400);
}
$cookieAddress = isset($_COOKIE['address']) ? $_COOKIE['address'] : '';
$chat_file = dg_private_chat_file($conn, $uid, $cookieAddress);
if ($chat_file === null) {
    $conn->close();
    http_response_code(403);
    exit;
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
file_put_contents($chat_file, json_encode($ary_msg, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
$conn->close();
dg_json_response(array('type' => 'success', 'message' => '发送成功'));
