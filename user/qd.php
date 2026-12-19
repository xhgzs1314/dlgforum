<?php
/**
 * 每日签到（N-01）
 * 只允许当前登录用户为自己签到。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

header('Content-Type: application/json; charset=utf-8');
$sess = dg_require_user_api();
$userid = (string)$sess['uid'];
$today = date('Y-m-d');

$stmt = $conn->prepare("SELECT qddate, spkcin FROM user WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $userid);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    echo json_encode(['type' => 'error', 'message' => '未找到用户。'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit;
}
if ((string)$row['qddate'] === $today) {
    echo json_encode(['type' => 'error', 'message' => '今天已经签到过了。'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit;
}
$coins = (int)$row['spkcin'];
$newCoins = $coins + 100;
$up = $conn->prepare("UPDATE user SET spkcin = ?, qddate = ? WHERE id = ? AND qddate <> ?");
$up->bind_param('isss', $newCoins, $today, $userid, $today);
$ok = $up->execute();
$up->close();
if ($ok) {
    dg_log('content', 'user_checkin', array('uid' => $userid));
    echo json_encode(['type' => 'success', 'message' => '签到成功，已奖励100穗币。'], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['type' => 'error', 'message' => '签到失败，请稍后再试。'], JSON_UNESCAPED_UNICODE);
}
$conn->close();
