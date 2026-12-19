<?php
/**
 * 新建自动审核规则（G-03）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$parsed = dg_automod_parse_input($_POST);
if (!$parsed['ok']) {
    echo "<script>alert('" . dg_e($parsed['error']) . "');location='../automod.php';</script>";
    exit;
}
$d = $parsed['data'];
$stmt = $conn->prepare("INSERT INTO automod_rule (name, type, pattern, scope, action, replacement, duration_minutes, enabled) VALUES (?,?,?,?,?,?,?,?)");
if (!$stmt) {
    echo "<script>alert('保存失败，请确认数据库已执行迁移');location='../automod.php';</script>";
    exit;
}
$stmt->bind_param('ssssssii', $d['name'], $d['type'], $d['pattern'], $d['scope'], $d['action'], $d['replacement'], $d['duration_minutes'], $d['enabled']);
if ($stmt->execute()) {
    $newId = $stmt->insert_id;
    $stmt->close();
    dg_audit('automod.rule.create', 'automod', (string)$newId, null, $d);
    echo "<script>alert('OK：规则已添加');location='../automod.php';</script>";
} else {
    $err = $stmt->error;
    $stmt->close();
    echo "<script>alert('保存失败：" . dg_e($err) . "');location='../automod.php';</script>";
}
$conn->close();
