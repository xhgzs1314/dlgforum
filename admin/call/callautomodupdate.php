<?php
/**
 * 更新自动审核规则（G-03）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    echo "<script>alert('缺少参数');location='../automod.php';</script>";
    exit;
}
$parsed = dg_automod_parse_input($_POST);
if (!$parsed['ok']) {
    echo "<script>alert('" . dg_e($parsed['error']) . "');location='../automodedit.php?skey=" . $id . "';</script>";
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
$d = $parsed['data'];
$stmt = $conn->prepare("UPDATE automod_rule SET name=?, type=?, pattern=?, scope=?, action=?, replacement=?, duration_minutes=?, enabled=? WHERE id=?");
$stmt->bind_param('ssssssiii', $d['name'], $d['type'], $d['pattern'], $d['scope'], $d['action'], $d['replacement'], $d['duration_minutes'], $d['enabled'], $id);
if ($stmt->execute()) {
    $stmt->close();
    $before = array(
        'name' => $old['name'], 'type' => $old['type'], 'pattern' => $old['pattern'],
        'scope' => $old['scope'], 'action' => $old['action'], 'replacement' => $old['replacement'],
        'duration_minutes' => (int)$old['duration_minutes'], 'enabled' => (int)$old['enabled'],
    );
    dg_audit('automod.rule.update', 'automod', (string)$id, $before, $d);
    echo "<script>alert('OK：规则已更新');location='../automod.php';</script>";
} else {
    $err = $stmt->error;
    $stmt->close();
    echo "<script>alert('更新失败：" . dg_e($err) . "');location='../automodedit.php?skey=" . $id . "';</script>";
}
$conn->close();
