<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
$kg = isset($_POST['kg']) ? (int)$_POST['kg'] : 0;
if ($kg < 0) $kg = 0;
if ($kg > 3600) $kg = 3600;
$bn = isset($_POST['bn']) ? (string)$_POST['bn'] : '';
$file_path = '../../api/config.json';
$jsonString = file_get_contents($file_path);
$configData = json_decode($jsonString, true);
if (!is_array($configData)) {
    $configData = array(0, '');
}
$oldKg = isset($configData[0]) ? (int)$configData[0] : 0;
$configData[0] = $kg * 1000;
$configData[1] = $bn;
$jsonString = json_encode($configData, JSON_UNESCAPED_UNICODE);
file_put_contents($file_path, $jsonString);
// G-03：聊天慢模式同步到服务端限流配置（site_setting），避免只在前端生效
$sconn = dg_perm_conn();
if ($sconn && empty($sconn->connect_error)) {
    dg_setting_set($sconn, 'slowmode_chat', (string)$kg);
    dg_audit('settings.slowmode', 'setting', 'slowmode_chat', array('slowmode_chat' => (int)round($oldKg / 1000)), array('slowmode_chat' => $kg));
}
echo "<script>alert('OK');location='../lts-pz.php';</script>";  