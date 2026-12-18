<?php
define('__ROOT__', $_SERVER['DOCUMENT_ROOT'] . '/');
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(array('error' => '错误的访问方式'));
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
$dir = __ROOT__.'install';
if (delete_dir($dir)) {
    echo json_encode(array('type' => 'succ'));
} else {
    echo json_encode(array('type' => 'fail'));
}
?>