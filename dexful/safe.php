<?php
define('openss',false);
define('__ROOT__', $_SERVER['DOCUMENT_ROOT'] . '/');
function md5_allfile_put($directory, $jsonFile) {
    $md5Values = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $filePath = $file->getRealPath();
            $md5Values[$filePath] = md5_file($filePath);
        }
    }
    file_put_contents($jsonFile, json_encode($md5Values, JSON_PRETTY_PRINT));
}
if(!file_exists(__ROOT__.'setting.php')){
    die('程序当前版本可能为1.76-2.03,为了不必要的安全隐患，请前往官网下载最新版本更新后再使用本套程序。');
}
if(openss){
    if(is_dir(__ROOT__.'install')){
        require(__ROOT__.'safebe.php');
        exit;
    }
}
?>