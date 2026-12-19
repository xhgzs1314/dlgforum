<?php
/**
 * E-01：编辑标签
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.tags');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
$slug = isset($_POST['slug']) ? trim((string)$_POST['slug']) : '';
$color = isset($_POST['color']) ? trim((string)$_POST['color']) : '';
if ($id <= 0 || $name === '' || mb_strlen($name) > 64 || !preg_match('/^[A-Za-z0-9_-]{1,64}$/', $slug)) {
    echo "<script>alert('参数不合法');location='../taglist.php';</script>";
    exit;
}
if ($color !== '' && !preg_match('/^#[0-9A-Fa-f]{3}([0-9A-Fa-f]{3})?$/', $color)) {
    echo "<script>alert('颜色格式应为 #RRGGBB');location='../taglist.php';</script>";
    exit;
}
$sel = $conn->prepare("SELECT id, name, slug, color FROM tag WHERE id = ? LIMIT 1");
$sel->bind_param('i', $id);
$sel->execute();
$before = $sel->get_result()->fetch_assoc();
$sel->close();
if (!$before) {
    echo "<script>alert('标签不存在');location='../taglist.php';</script>";
    exit;
}
$up = $conn->prepare("UPDATE tag SET name = ?, slug = ?, color = ? WHERE id = ?");
$up->bind_param('sssi', $name, $slug, $color, $id);
if ($up->execute()) {
    $up->close();
    dg_audit('tag.update', 'tag', (string)$id, $before, array('name' => $name, 'slug' => $slug, 'color' => $color));
    echo "<script>alert('标签已保存');location='../taglist.php';</script>";
} else {
    $err = $up->error;
    $up->close();
    echo "<script>alert('保存失败：" . dg_e($err) . "');location='../taglist.php';</script>";
}
$conn->close();
