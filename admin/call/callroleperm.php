<?php
/**
 * 保存角色权限矩阵（G-01）：重置该角色的 permission 行为勾选集合
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.roles');

header("content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$rid = isset($_POST['role_id']) ? (int)$_POST['role_id'] : 0;
if ($rid <= 0) {
    echo "<script>alert('缺少参数');location='../rolelist.php';</script>";
    exit;
}
$chk = $conn->prepare("SELECT name FROM role WHERE id = ? LIMIT 1");
$chk->bind_param('i', $rid);
$chk->execute();
$role = $chk->get_result()->fetch_assoc();
$chk->close();
if (!$role) {
    echo "<script>alert('没有找到该角色');location='../rolelist.php';</script>";
    exit;
}

$catalog = dg_perm_catalog();
$perms = isset($_POST['perms']) && is_array($_POST['perms']) ? $_POST['perms'] : array();
$valid = array();
foreach ($perms as $key) {
    $key = (string)$key;
    if (isset($catalog[$key])) {
        $valid[] = $key;
    }
}

$oldPerms = array();
$oldStmt = $conn->prepare("SELECT perm_key FROM permission WHERE role_id = ? AND allowed = 1");
$oldStmt->bind_param('i', $rid);
$oldStmt->execute();
$oldRes = $oldStmt->get_result();
while ($pr = $oldRes->fetch_assoc()) {
    $oldPerms[] = (string)$pr['perm_key'];
}
$oldStmt->close();
$del = $conn->prepare("DELETE FROM permission WHERE role_id = ?");
$del->bind_param('i', $rid);
$del->execute();
$del->close();
$ins = $conn->prepare("INSERT INTO permission (role_id, perm_key, allowed) VALUES (?, ?, 1)");
foreach ($valid as $key) {
    $ins->bind_param('is', $rid, $key);
    $ins->execute();
}
$ins->close();

dg_log('admin', 'roleperm_saved', array('role_id' => $rid, 'perms' => $valid));
dg_audit('role.permissions', 'role', (string)$rid, array('role' => $role['name'], 'perms' => $oldPerms), array('role' => $role['name'], 'perms' => $valid));
echo "<script>alert('OK：已保存 " . count($valid) . " 项授权');location='../roleperm.php?skey={$rid}';</script>";
$conn->close();
