<?php
/**
 * 删除自动审核规则（G-03）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$id = isset($_GET['delkey']) ? (int)$_GET['delkey'] : 0;
if ($id <= 0) {
    echo "<script>alert('缺少参数');location='../automod.php';</script>";
    exit;
}
$chk = $conn->prepare("SELECT * FROM automod_rule WHERE id = ? LIMIT 1");
$chk->bind_param('i', $id);
$chk->execute();
$old = $chk->get_result()->fetch_assoc();
$chk->close();
if (!$old) {
    echo "<script>alert('规则不存在');location='../automod.php';</script>";
    exit;
}
$stmt = $conn->prepare("DELETE FROM automod_rule WHERE id = ?");
$stmt->bind_param('i', $id);
$ok = $stmt->execute();
$stmt->close();
if ($ok) {
    dg_audit('automod.rule.delete', 'automod', (string)$id, array(
        'name' => $old['name'], 'type' => $old['type'], 'pattern' => $old['pattern'],
        'scope' => $old['scope'], 'action' => $old['action'], 'enabled' => (int)$old['enabled'],
    ), null);
    echo "<script>alert('OK：规则已删除');location='../automod.php';</script>";
} else {
    echo "<script>alert('删除失败');location='../automod.php';</script>";
}
$conn->close();
