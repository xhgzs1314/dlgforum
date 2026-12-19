<?php
/**
 * 创建角色（G-01）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.roles');

header("content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$name = trim((string)$_POST['name']);
$color = trim((string)$_POST['color']);
$position = isset($_POST['position']) ? (int)$_POST['position'] : 0;

if ($name === '') {
    echo "<script>alert('角色名称必填');location='../rolelist.php';</script>";
    exit;
}
if ($color !== '' && !preg_match('/^#[0-9a-fA-F]{3,8}$/', $color)) {
    echo "<script>alert('颜色需为 #开头的十六进制值，如 #5865F2');location='../rolelist.php';</script>";
    exit;
}

// slug：名称推导，失败则 role-<随机>
$slug = dg_slug_from_name($name);
if ($slug === '') {
    $slug = 'role-' . strtolower(bin2hex(random_bytes(3)));
}
// 保证唯一
$i = 0;
$baseSlug = $slug;
while (true) {
    $chk = $conn->prepare("SELECT 1 FROM role WHERE slug = ? LIMIT 1");
    $chk->bind_param('s', $slug);
    $chk->execute();
    $taken = $chk->get_result()->num_rows > 0;
    $chk->close();
    if (!$taken) {
        break;
    }
    $i++;
    $slug = $baseSlug . '-' . $i;
    if ($i > 50) {
        $slug = 'role-' . strtolower(bin2hex(random_bytes(4)));
        $baseSlug = $slug;
        $i = 0;
    }
}

$stmt = $conn->prepare("INSERT INTO role (name, slug, color, position, is_default) VALUES (?,?,?,?,0)");
$stmt->bind_param('sssi', $name, $slug, $color, $position);
if ($stmt->execute()) {
    $newRoleId = $stmt->insert_id;
    dg_log('admin', 'role_created', array('name' => $name, 'slug' => $slug));
    dg_audit('role.create', 'role', (string)$newRoleId, null, array('name' => $name, 'slug' => $slug, 'color' => $color, 'position' => $position));
    echo "<script>alert('OK');location='../rolelist.php';</script>";
} else {
    dg_log('admin', 'role_create_failed', array('error' => $stmt->error));
    echo "<script>alert('失败：" . dg_e($stmt->error) . "');location='../rolelist.php';</script>";
}
$stmt->close();
$conn->close();
