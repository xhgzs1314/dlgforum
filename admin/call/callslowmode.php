<?php
/**
 * 保存慢模式设置（G-03）
 * 同步更新 site_setting 与 api/config.json（聊天前端冷却）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$clamp = function ($v) {
    $n = (int)$v;
    if ($n < 0) $n = 0;
    if ($n > 3600) $n = 3600;
    return $n;
};
$chat = $clamp($_POST['slowmode_chat'] ?? 0);
$post = $clamp($_POST['slowmode_post'] ?? 0);
$comment = $clamp($_POST['slowmode_comment'] ?? 0);

$before = array(
    'slowmode_chat' => dg_rate_limit_seconds($conn, 'chat'),
    'slowmode_post' => dg_rate_limit_seconds($conn, 'post'),
    'slowmode_comment' => dg_rate_limit_seconds($conn, 'comment'),
);
$after = array('slowmode_chat' => $chat, 'slowmode_post' => $post, 'slowmode_comment' => $comment);
$ok = dg_setting_set($conn, 'slowmode_chat', (string)$chat)
    && dg_setting_set($conn, 'slowmode_post', (string)$post)
    && dg_setting_set($conn, 'slowmode_comment', (string)$comment);

// 聊天前端读取 api/config.json[0]（毫秒），保持与服务端慢模式一致
$cfgPath = __DIR__ . '/../../api/config.json';
$cfgRaw = @file_get_contents($cfgPath);
$cfg = json_decode((string)$cfgRaw, true);
if (!is_array($cfg)) {
    $cfg = array(0, '热爱生活！热爱生命！');
}
$cfg[0] = $chat * 1000;
if (!isset($cfg[1])) {
    $cfg[1] = '热爱生活！热爱生命！';
}
@file_put_contents($cfgPath, json_encode($cfg, JSON_UNESCAPED_UNICODE));

if ($ok) {
    dg_audit('settings.slowmode', 'setting', 'slowmode', $before, $after);
    echo "<script>alert('OK：慢模式已保存');location='../automod.php';</script>";
} else {
    echo "<script>alert('保存失败，请确认数据库已执行迁移');location='../automod.php';</script>";
}
$conn->close();
