<?php
header("Content-type:text/html;charset=utf-8");
include("../../../cofd/common.php");
$dellkey=$_GET['delkey'];
if($dellkey=="")
{
}
else
{
    $sql = "DELETE FROM shopsplist WHERE ddh = '" . $dellkey . "'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('删除成功');location='./ddgl.php';</script>";
    } else {
    echo "<script>alert('没有找到！');location='./ddgl.php';</script>";
        
    }
}
?>