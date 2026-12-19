<?php
/**
 * E-01：新建标签
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.tags');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
$slug = isset($_POST['slug']) ? trim((string)$_POST['slug']) : '';
$color = isset($_POST['color']) ? trim((string)$_POST['color']) : '';
if ($name === '' || mb_strlen($name) > 64 || !preg_match('/^[A-Za-z0-9_-]{1,64}$/', $slug)) {
    echo "<script>alert('名称或 slug 不合法');location='../taglist.php';</script>";
    exit;
}
if ($color !== '' && !preg_match('/^#[0-9A-Fa-f]{3}([0-9A-Fa-f]{3})?$/', $color)) {
    echo "<script>alert('颜色格式应为 #RRGGBB');location='../taglist.php';</script>";
    exit;
}
$stmt = $conn->prepare("INSERT INTO tag (name, slug, color) VALUES (?,?,?)");
if (!$stmt) {
    echo "<script>alert('保存失败，请确认数据库已执行迁移');location='../taglist.php';</script>";
    exit;
}
$stmt->bind_param('sss', $name, $slug, $color);
if ($stmt->execute()) {
    $newId = (int)$stmt->insert_id;
    $stmt->close();
    dg_audit('tag.create', 'tag', (string)$newId, null, array('name' => $name, 'slug' => $slug, 'color' => $color));
    echo "<script>alert('标签已添加');location='../taglist.php';</script>";
} else {
    $err = $stmt->error;
    $stmt->close();
    echo "<script>alert('保存失败：" . dg_e($err) . "');location='../taglist.php';</script>";
}
$conn->close();
