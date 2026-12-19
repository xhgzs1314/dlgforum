<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

define('ROOT_DIR', $_SERVER['DOCUMENT_ROOT'].'/');
$path = ROOT_DIR.'setting.php';
$settingsContent = file_get_contents($path);
$titles = $_POST['title'];
$admins = $_POST['admin'];
$calls = $_POST['call'];
$setting_dexs_array = <<<EOT
\$setting_dexs_array = array(  
    'title' => '$titles', //网站名(keyword)
    'admin' => '$admins', //管理员
    'call' => '$calls', //管理员联系方式
);
EOT;
$pattern = '/\$setting_dexs_array = array\(.*?\);/s';
$replacement = $setting_dexs_array;
$updatedSettingsContent = preg_replace($pattern, $replacement, $settingsContent);
file_put_contents($path, $updatedSettingsContent);
echo '<script>alert("修改成功");window.location.href="../../pzsetting.php?s=simple";</script>';