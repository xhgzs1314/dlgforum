<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

require('../../../cofd/functions.php');
header("Content-type:text/html;charset=utf-8");
$title = $_POST['title'];
$zygg = $_POST['zygg'];
$copyright = $_POST['copyright'];
$title_e = encrypt($title, 'E',DG_PAY_KEY);
$zygg_e = encrypt($zygg, 'E',DG_PAY_KEY);
$copyright_e = encrypt($copyright, 'E',DG_PAY_KEY);
$file = 'ccywm.php';
include_once($file);
$arrr = array($title_e,$zygg_e,$copyright_e);
$ar = array_replace($arr, $arrr);
$n = "\n";
$text = '<?php' . $n . '$arr=' . var_export($ar, true) . ';' . $n . '?>';
if (false !== fopen($file, 'w')) {
    file_put_contents($file, $text);
    echo "<script>alert('修改成功');location='index.php';</script>";
} else {
    echo "<script>alert('系统错误');location='index.php';</script>";
}

