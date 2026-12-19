<?php
/** L-03：成员管理页封禁/踢出（不物理删除用户，保留内容；会话即时失效） */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.members');

header('content-type:text/html;charset=utf-8');
require('../../cofd/common.php');

$uid = trim((string)($_POST['user_id'] ?? ''));
$kind = ($_POST['kind'] ?? 'ban') === 'kick' ? 'kick' : 'ban';
$minutes = max(0, min(525600, (int)($_POST['minutes'] ?? 0)));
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
$admin = dg_admin_session();
$by = 'admin:' . (string)($admin['u'] ?? 'admin');
$row = dg_user_ban_apply($conn, $uid, $kind, $minutes, $reason, $by);
$label = $kind === 'kick' ? '踢出' : '封禁';
echo $row
    ? "<script>alert('已" . $label . ($minutes > 0 ? ' ' . $minutes . ' 分钟' : '（永久）') . "');location='" . $back . "';</script>"
    : "<script>alert('操作失败');location='" . $back . "';</script>";
$conn->close();
