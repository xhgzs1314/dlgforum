<?php
header("Content-type:text/html;charset=utf-8");
include("../../../cofd/common.php");
$dellkey=$_GET['delkey'];
$dellkeym=$_GET['delkeym'];
if($dellkey=="")
{
}
else
{
    $sql = "DELETE FROM shop WHERE spkm = '" . $dellkey . "'";
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('OK'); location='./fsshopd.php?delkey=$dellkeym';</script>";
    } else {
    echo "<script>alert('失败！'); location='./fsshopd.php?delkey=$dellkeym';</script>";
    }
}
?>