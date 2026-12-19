<?php
/**
 * 后台修改密码（G-06/G-07/N-05）
 * - 必须已登录后台（admin_guard）
 * - 只允许修改当前登录管理员自身密码
 * - 新密码策略校验 + password_hash 存储 + 清除 must_change_pw
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
require_once dirname(__DIR__, 2) . '/cofd/common.php';

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
$session = dg_admin_session();
if (!$session) {
    http_response_code(403);
    exit('Forbidden');
}
$newpass = isset($_POST['newpass']) ? (string)$_POST['newpass'] : '';
$policy = dg_password_policy_error($newpass);
if ($policy !== '') {
    dg_log('audit', 'admin_password_change_rejected', array('username' => $session['u'], 'reason' => $policy));
    dg_audit('admin.password_change_rejected', 'admin', (string)$session['u'], null, array('reason' => $policy), 'admin:' . $session['u']);
    http_response_code(400);
    echo $policy;
    exit;
}
$hash = dg_password_hash($newpass);
$username = (string)$session['u'];
$stmt = $conn->prepare("UPDATE users SET password = ?, must_change_pw = 0 WHERE username = ?");
$stmt->bind_param('ss', $hash, $username);
if ($stmt->execute()) {
    $stmt->close();
    dg_log('audit', 'admin_password_changed', array('username' => $username));
    dg_audit('admin.password_changed', 'admin', $username, array('must_change_pw' => 1), array('must_change_pw' => 0), 'admin:' . $username);
    dg_admin_logout();
    echo 'succs';
} else {
    $stmt->close();
    dg_log('audit', 'admin_password_change_failed', array('username' => $username));
    dg_audit('admin.password_change_failed', 'admin', $username, null, array('error' => $conn->error), 'admin:' . $username);
    http_response_code(500);
    echo '修改失败，请稍后重试';
}
$conn->close();
