<?php
/**
 * 安装目录清理接口（需后台管理员登录 + POST）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
dg_require_admin();
define('__ROOT__', $_SERVER['DOCUMENT_ROOT'] . '/');
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(array('error' => '错误的访问方式'));
    exit;
}
function delete_dir($dirPath) {
    if (!is_dir($dirPath)) {
        return false;
    }
    $dirHandle = opendir($dirPath);
    if (!$dirHandle) {
        return false;
    }
    while (($item = readdir($dirHandle)) !== false) {
        if ($item === "." || $item === "..") {
            continue;
        }
        $itemPath = $dirPath . '/' . $item;
        if (is_file($itemPath)) {
            if (!unlink($itemPath)) {
                closedir($dirHandle);
                return false;
            }
        }
        elseif (is_dir($itemPath)) {
            if (!delete_dir($itemPath)) {
                closedir($dirHandle);
                return false;
            }
        }
    }
    closedir($dirHandle);
    if (!rmdir($dirPath)) {
        return false;
    }
    return true;
}
$dir = realpath(__DIR__ . '/../install');
if ($dir !== false && delete_dir($dir)) {
    dg_log('audit', 'install_dir_removed');
    echo json_encode(array('type' => 'succ'));
} else {
    echo json_encode(array('type' => 'fail'));
}
?>