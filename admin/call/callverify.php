<?php
/**
 * 保存验证等级（G-02）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$raw = isset($_POST['verification_level']) ? trim((string)$_POST['verification_level']) : '';
if ($raw === '' || !preg_match('/^[0-4]$/', $raw)) {
    echo "<script>alert('验证等级必须是 0~4 之间的整数');location='../verify.php';</script>";
    exit;
}
$level = (int)$raw;
$old = dg_verify_level($conn);
if (!dg_setting_set($conn, 'verification_level', (string)$level)) {
    echo "<script>alert('保存失败，请确认数据库已执行迁移');location='../verify.php';</script>";
    exit;
}
dg_audit('settings.verify', 'setting', 'verification_level', array('verification_level' => $old), array('verification_level' => $level));
echo "<script>alert('OK：验证等级已更新为 " . $level . "');location='../verify.php';</script>";
$conn->close();
