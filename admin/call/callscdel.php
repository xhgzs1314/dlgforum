<?php
header("Content-type:text/html;charset=utf-8");
include("../../cofd/common.php");
$dellkey=$_GET['delkey'];
if($dellkey=="")
{
}
else
{
    $sql = "DELETE FROM keybn WHERE keyz = '" . $dellkey . "'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('删除成功');location='../keylist.php';</script>";
    } else {
    echo "<script>alert('没有找到这个key！');location='../keylist.php';</script>";
        
    }
}
?>