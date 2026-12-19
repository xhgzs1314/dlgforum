<?php
/** L-03：成员管理页限时禁言（G-03 禁言门禁自动生效） */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.members');

header('content-type:text/html;charset=utf-8');
require('../../cofd/common.php');

$uid = trim((string)($_POST['user_id'] ?? ''));
$minutes = max(1, min(525600, (int)($_POST['minutes'] ?? 60)));
$reason = trim((string)($_POST['reason'] ?? ''));
$back = "../members.php?search=" . rawurlencode($uid);
if ($uid === '') {
    echo "<script>alert('缺少用户');location='../members.php';</script>";
    exit;
}
$chk = $conn->prepare("SELECT 1 FROM user WHERE id = ? LIMIT 1");
$chk->bind_param('s', $uid);
$chk->execute();
$exists = $chk->get_result()->num_rows > 0;
$chk->close();
if (!$exists) {
    echo "<script>alert('用户不存在');location='" . $back . "';</script>";
    exit;
}
$before = dg_mute_status($conn, $uid);
$admin = dg_admin_session();
$by = 'admin:' . (string)($admin['u'] ?? 'admin');
$ok = dg_mute_apply($conn, $uid, $minutes, $reason !== '' ? $reason : '管理员手动禁言', $by);
if ($ok) {
    dg_audit('user.mute', 'user', $uid, $before, array('minutes' => $minutes, 'reason' => $reason), $by);
    echo "<script>alert('已禁言 " . $minutes . " 分钟');location='" . $back . "';</script>";
} else {
    echo "<script>alert('禁言失败');location='" . $back . "';</script>";
}
$conn->close();
