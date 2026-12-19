<?php
/**
 * 私信发送消息（N-01/N-07）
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
    exit;
}
if (mb_strlen($message) > 500) {
    $message = mb_substr($message, 0, 500);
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
file_put_contents($chat_file, json_encode($ary_msg, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
