<?php
/**
 * 手动禁言 / 临时封禁（G-03/G-05），写入 user_mute 并记审计
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$uid = isset($_POST['uid']) ? trim((string)$_POST['uid']) : '';
$minutes = isset($_POST['minutes']) ? (int)$_POST['minutes'] : 60;
$reason = isset($_POST['reason']) ? trim((string)$_POST['reason']) : '';
if ($uid === '') {
    echo "<script>alert('请输入用户 ID');location='../automod.php';</script>";
    exit;
}
if ($minutes < 1) {
    $minutes = 60;
}
if ($minutes > 525600) {
    $minutes = 525600;
}
$chk = $conn->prepare("SELECT id, uname FROM user WHERE id = ? LIMIT 1");
$chk->bind_param('s', $uid);
$chk->execute();
$urow = $chk->get_result()->fetch_assoc();
$chk->close();
if (!$urow) {
    echo "<script>alert('用户不存在');location='../automod.php';</script>";
    exit;
}
$before = dg_mute_status($conn, $uid);
$admin = dg_admin_session();
$by = 'admin:' . (isset($admin['u']) ? (string)$admin['u'] : 'admin');
$ok = dg_mute_apply($conn, $uid, $minutes, $reason !== '' ? $reason : '管理员手动禁言', $by);
if ($ok) {
    dg_audit('user.mute', 'user', $uid, $before, array('minutes' => $minutes, 'reason' => $reason, 'username' => (string)$urow['uname']));
    echo "<script>alert('OK：已禁言 " . $minutes . " 分钟');location='../automod.php';</script>";
} else {
    echo "<script>alert('禁言失败');location='../automod.php';</script>";
}
$conn->close();
