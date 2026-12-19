<?php
/**
 * 删除角色（G-01）：默认角色不可删；同步清理 user_role / permission / board_overwrite
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.roles');

header("content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$id = isset($_GET['delkey']) ? (int)$_GET['delkey'] : 0;
if ($id <= 0) {
    die("删除的值不可为空");
}
$stmt = $conn->prepare("SELECT name, slug, is_default FROM role WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$role = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$role) {
    echo "<script>alert('没有找到！');location='../rolelist.php';</script>";
    exit;
}
if (!empty($role['is_default'])) {
    echo "<script>alert('默认角色不可删除，请先在编辑页取消默认标记');location='../rolelist.php';</script>";
    exit;
}

$ok = true;
$c1 = $conn->prepare("DELETE FROM user_role WHERE role_id = ?");
$c1->bind_param('i', $id);
$ok = $c1->execute() && $ok;
$c1->close();
$c2 = $conn->prepare("DELETE FROM permission WHERE role_id = ?");
$c2->bind_param('i', $id);
$ok = $c2->execute() && $ok;
$c2->close();
$c3 = $conn->prepare("DELETE FROM board_overwrite WHERE role_id = ?");
if ($c3) {
    $c3->bind_param('i', $id);
    $c3->execute();
    $c3->close();
}
$d = $conn->prepare("DELETE FROM role WHERE id = ?");
$d->bind_param('i', $id);
$ok = $d->execute() && $ok;
$d->close();

dg_log('admin', $ok ? 'role_deleted' : 'role_delete_failed', array('id' => $id, 'slug' => $role['slug']));
if ($ok) {
    dg_audit('role.delete', 'role', (string)$id, array('name' => $role['name'], 'slug' => $role['slug'], 'is_default' => (int)$role['is_default']), null);
}
echo "<script>alert('" . ($ok ? 'OK' : '部分清理失败') . "');location='../rolelist.php';</script>";
$conn->close();
