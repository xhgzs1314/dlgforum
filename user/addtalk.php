<?php
/**
 * 创建私信会话（N-01）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';

$sess = dg_user_session();
$me = (string)$sess['uid'];
// G-03：禁言期间不允许新建私信会话（与 send2.php 文案一致）
$muteErr = dg_mute_gate($conn, $me);
if ($muteErr) {
    http_response_code(403);
    echo json_encode($muteErr, JSON_UNESCAPED_UNICODE);
    exit;
}
$qqzid = isset($_GET['qqqzid']) ? trim((string)$_GET['qqqzid']) : '';
$sqzid = isset($_GET['sqzid']) ? trim((string)$_GET['sqzid']) : '';
if (!preg_match('/^[0-9A-Za-z_]{1,32}$/', $qqzid) || !preg_match('/^[0-9A-Za-z_]{1,32}$/', $sqzid)) {
    http_response_code(400);
    exit;
}
// 只能以当前登录用户身份发起
if ($qqzid !== $me) {
    http_response_code(403);
    exit;
}
if ($qqzid === $sqzid) {
    http_response_code(400);
    exit;
}
// 目标用户必须存在
$uStmt = $conn->prepare("SELECT id FROM user WHERE id = ? LIMIT 1");
$uStmt->bind_param('s', $sqzid);
$uStmt->execute();
$targetExists = $uStmt->get_result()->num_rows > 0;
$uStmt->close();
if (!$targetExists) {
    http_response_code(404);
    exit;
}
$tperson1 = $qqzid . '|' . $sqzid;
$tperson2 = $sqzid . '|' . $qqzid;
$stmt = $conn->prepare("SELECT id FROM messages WHERE tperson = ? OR tperson = ? LIMIT 1");
$stmt->bind_param('ss', $tperson1, $tperson2);
$stmt->execute();
$exists = $stmt->get_result()->num_rows > 0;
$stmt->close();
if ($exists) {
    http_response_code(400);
    exit;
}
$dir = dirname(__DIR__) . '/api/message';
if (!is_dir($dir)) {
    @mkdir($dir, 0755, true);
}
$fileHandle = $dir . '/' . $qqzid . 'alx' . $sqzid . '.txt';
$fileHandle2 = $qqzid . 'alx' . $sqzid . '.txt';
$receiver = '../api/message/' . $fileHandle2;
$homef = 'sx' . $qqzid . 'lko' . $sqzid;
if (!is_file($fileHandle)) {
    @fopen($fileHandle, 'w');
}
$ins = $conn->prepare("INSERT INTO messages (home, homelink, tperson) VALUES (?, ?, ?)");
$ins->bind_param('sss', $homef, $receiver, $tperson1);
$ok = $ins->execute();
$ins->close();
if ($ok) {
    dg_log('chat', 'private_conversation_created', array('uid' => $qqzid, 'peer' => $sqzid));
    http_response_code(250);
} else {
    http_response_code(400);
}
$conn->close();
