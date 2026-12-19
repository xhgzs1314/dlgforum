<?php
/**
 * 解除禁言（G-03）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$uid = isset($_GET['uid']) ? trim((string)$_GET['uid']) : (isset($_POST['uid']) ? trim((string)$_POST['uid']) : '');
if ($uid === '') {
    echo "<script>alert('缺少用户');location='../automod.php';</script>";
    exit;
}
$status = dg_mute_status($conn, $uid);
dg_mute_clear($conn, $uid);
dg_audit('user.unmute', 'user', $uid, $status ? array('muted' => true, 'until' => $status['until'], 'reason' => $status['reason']) : null, array('muted' => false));
echo "<script>alert('OK：已解除禁言');location='../automod.php';</script>";
$conn->close();
