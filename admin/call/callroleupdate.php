<?php
/**
 * 更新角色（G-01）：名称 / 颜色 / 排序 / 默认标记
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.roles');

header("content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$name = trim((string)$_POST['name']);
$color = trim((string)$_POST['color']);
$position = isset($_POST['position']) ? (int)$_POST['position'] : 0;
$isDefault = isset($_POST['is_default']) && $_POST['is_default'] === '1' ? 1 : 0;

if ($id <= 0 || $name === '') {
    echo "<script>alert('参数不完整');location='../rolelist.php';</script>";
    exit;
}
if ($color !== '' && !preg_match('/^#[0-9a-fA-F]{3,8}$/', $color)) {
    echo "<script>alert('颜色需为 #开头的十六进制值');location='../rolelist.php';</script>";
    exit;
}
$chk = $conn->prepare("SELECT name, slug, color, position, is_default FROM role WHERE id = ? LIMIT 1");
$chk->bind_param('i', $id);
$chk->execute();
$oldRole = $chk->get_result()->fetch_assoc();
$chk->close();
if (!$oldRole) {
    echo "<script>alert('没有找到该角色');location='../rolelist.php';</script>";
    exit;
}

$stmt = $conn->prepare("UPDATE role SET name = ?, color = ?, position = ?, is_default = ? WHERE id = ?");
$stmt->bind_param('sssii', $name, $color, $position, $isDefault, $id);
if ($stmt->execute()) {
    dg_log('admin', 'role_updated', array('id' => $id, 'name' => $name, 'is_default' => $isDefault));
    dg_audit('role.update', 'role', (string)$id, $oldRole, array('name' => $name, 'slug' => $oldRole['slug'], 'color' => $color, 'position' => $position, 'is_default' => $isDefault));
    echo "<script>alert('OK');location='../rolelist.php';</script>";
} else {
    dg_log('admin', 'role_update_failed', array('id' => $id, 'error' => $stmt->error));
    echo "<script>alert('失败：" . dg_e($stmt->error) . "');location='../rolelist.php';</script>";
}
$stmt->close();
$conn->close();
