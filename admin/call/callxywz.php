<?php
header("Content-type:text/html;charset=utf-8");
$kg = $_POST['kg'];
$bn = $_POST['bn'];
    $file = '../xuplwzxy/ccywm.php';
    include_once($file);
    $arrr = array($kg,$bn);
    $ar = array_replace($arr, $arrr);
    $n = "\n";
    $text = '<?php' . $n . '$arr=' . var_export($ar, true) . ';' . $n . '?>';
    if (false !== fopen($file, 'w')) {
        file_put_contents($file, $text);
        echo "<script>alert('修改成功');location='../wzxym.php';</script>";
    } else {
        echo "<script>alert('系统错误');location='../wzxym.php';</script>";
    }

