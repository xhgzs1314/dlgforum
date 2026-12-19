<?php
/**
 * 商城内改名卡（N-01）
 * 仅允许已登录用户修改自己的昵称，全部参数化。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';

$sess = dg_user_session();
$userid = (string)$sess['uid'];
$nname = isset($_GET['newname']) ? trim((string)$_GET['newname']) : '';
if ($nname === '' || mb_strlen($nname) > 20) {
    http_response_code(400);
    exit;
}
$stmt = $conn->prepare("UPDATE user SET uname = ? WHERE id = ?");
$stmt->bind_param('ss', $nname, $userid);
if ($stmt->execute()) {
    $stmt->close();
    dg_log('content', 'user_rename', array('uid' => $userid));
    $conn->close();
    http_response_code(250);
} else {
    $stmt->close();
    $conn->close();
    http_response_code(400);
}
