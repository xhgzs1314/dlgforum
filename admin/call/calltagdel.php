<?php
/**
 * E-01：删除标签（连带解除 post_tag，不删除帖子）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.tags');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "<script>alert('参数不合法');location='../taglist.php';</script>";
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
$conn->begin_transaction();
$delLink = $conn->prepare("DELETE FROM post_tag WHERE tag_id = ?");
$delLink->bind_param('i', $id);
$delLink->execute();
$delLink->close();
$delTag = $conn->prepare("DELETE FROM tag WHERE id = ?");
$delTag->bind_param('i', $id);
$ok = $delTag->execute();
$delTag->close();
if ($ok) $conn->commit(); else $conn->rollback();
if ($ok) {
    dg_audit('tag.delete', 'tag', (string)$id, $before, null);
    echo "<script>alert('标签已删除');location='../taglist.php';</script>";
} else {
    echo "<script>alert('删除失败');location='../taglist.php';</script>";
}
$conn->close();
