<?php
/** L-03：成员管理页解除封禁/踢出 */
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
$admin = dg_admin_session();
$by = 'admin:' . (string)($admin['u'] ?? 'admin');
dg_user_ban_clear($conn, $uid, $by);
echo "<script>alert('已解除封禁');location='" . $back . "';</script>";
$conn->close();
