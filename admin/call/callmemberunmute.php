<?php
/** L-03：成员管理页解除禁言 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.members');

header('content-type:text/html;charset=utf-8');
require('../../cofd/common.php');

$uid = trim((string)($_GET['user_id'] ?? $_POST['user_id'] ?? ''));
$back = "../members.php?search=" . rawurlencode($uid);
if ($uid === '') {
    echo "<script>alert('缺少用户');location='../members.php';</script>";
    exit;
}
$before = dg_mute_status($conn, $uid);
$admin = dg_admin_session();
$by = 'admin:' . (string)($admin['u'] ?? 'admin');
dg_mute_clear($conn, $uid);
dg_audit('user.unmute', 'user', $uid, $before, array('muted' => false), $by);
echo "<script>alert('已解除禁言');location='" . $back . "';</script>";
$conn->close();
